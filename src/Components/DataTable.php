<?php

namespace Developerawam\LivewireDatatable\Components;

use Developerawam\LivewireDatatable\DataSources\ApiDataSource;
use Developerawam\LivewireDatatable\DataSources\ModelDataSource;
use Developerawam\LivewireDatatable\Traits\WithExport;
use Developerawam\LivewireDatatable\Traits\WithFormatters;
use Developerawam\LivewireDatatable\Traits\WithRowSelection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Lazy]
class DataTable extends Component
{
    use WithExport, WithFormatters, WithPagination, WithRowSelection;

    #[Locked]
    public $model;

    #[Locked]
    public $apiConfig;

    #[Locked]
    public $columns = [];

    #[Locked]
    public $searchable = [];

    #[Locked]
    public $sortable = [];

    #[Locked]
    public $unsortable = [];

    public $search = '';

    public $perPage;

    public $sortField = 'created_at';

    public $sortDirection = 'desc';

    #[Locked]
    public $defaultSortField = 'created_at';

    #[Locked]
    public $defaultSortDirection = 'desc';

    public $pageOptions;

    public $theme = [];

    #[Locked]
    public $customColumns = [];

    #[Locked]
    public $formatters = [];

    #[Locked]
    public $formatterOptions = [];

    #[Locked]
    public $scope;

    #[Locked]
    public $scopeParams = [];

    public $totals;

    public $page = 1;

    public $enableExport;

    public $exportTypes = [];

    #[Locked]
    public $features = [];

    #[Locked]
    public string $responsiveMode = 'scroll';

    public $showCustomExport = false;

    public $customExportColumns = [];

    public $customExportType = 'excel';

    public $customExportPaperSize = 'a4';

    public $customExportOrientation = 'portrait';

    protected $dataSource;

    public $filter = false;

    public $showFiterButton = false;

    public $filterDataSearch = false;

    public $filterBy = [];

    public $filterOptionSearch = [];

    public $filterDateRanges = [];

    public $query = [];

    public $disabledAddFilterButton = false;

    public $showDateFilter = false;

    public $dateFilterColumn = '';

    public $dateFilterStart = '';

    public $dateFilterEnd = '';

    public $dateFilterEnabled = false;

    public $excludeColumns = [];

    #[Locked]
    public $exportRowConditions = [];

    #[Locked]
    public $exportRowStyles = [];

    protected function ensureDataSourceInitialized(): void
    {
        if (! $this->dataSource) {
            $this->initializeDataSource();
        }
    }

    public function hydrate(): void
    {
        $this->validateLockedState();
    }

    public function boot(): void
    {
        // Defense-in-depth: re-validate locked props on every request (hydrate already covers post-mount, boot covers edge cases)
        if ($this->model) {
            $this->validateLockedState();
        }
    }

    protected function validateLockedState(): void
    {
        if ($this->model) {
            if (! class_exists($this->model)) {
                throw new \InvalidArgumentException("Model class [{$this->model}] does not exist.");
            }
            if (! is_subclass_of($this->model, Model::class)) {
                throw new \InvalidArgumentException("Model [{$this->model}] must be an Eloquent Model.");
            }
            if ($this->scope && ! method_exists($this->model, 'scope'.Str::studly($this->scope))) {
                throw new \InvalidArgumentException("Scope [{$this->scope}] does not exist on model [{$this->model}].");
            }
        }
    }

    protected function getFilterSessionKey(): string
    {
        $base = $this->model ?? ($this->apiConfig['url'] ?? 'datatable');

        return 'livewire-datatable:filter:'.md5($base.'|'.json_encode($this->columns).'|'.($this->scope ?? ''));
    }

    protected function getSearchSessionKey(): string
    {
        return $this->getFilterSessionKey().':search';
    }

    protected function storeFilterSession(): void
    {
        if (! config('livewire-datatable.session.enabled', true) || ! $this->isFeatureEnabled('advanced_filter')) {
            return;
        }

        try {
            session()->put($this->getFilterSessionKey(), [
                'filterBy' => $this->filterBy,
                'query' => $this->query,
                'filterDateRanges' => $this->filterDateRanges,
                'filterDataSearch' => $this->filterDataSearch,
                'filter' => $this->filter,
                'disabledAddFilterButton' => $this->disabledAddFilterButton,
            ]);
        } catch (\Throwable $e) {
            // ignore session not available (e.g. API)
        }
    }

    protected function storeSearchSession(): void
    {
        if (! config('livewire-datatable.session.enabled', true)) {
            return;
        }

        try {
            session()->put($this->getSearchSessionKey(), $this->search);
        } catch (\Throwable $e) {
        }
    }

    protected function restoreFilterSession(): void
    {
        if (! config('livewire-datatable.session.enabled', true)) {
            return;
        }

        try {
            $data = session()->get($this->getFilterSessionKey());
            if (is_array($data) && $this->isFeatureEnabled('advanced_filter')) {
                $this->filterBy = $data['filterBy'] ?? $this->filterBy;
                $this->query = $data['query'] ?? $this->query;
                $this->filterDateRanges = is_array($data['filterDateRanges'] ?? null)
                    ? $data['filterDateRanges']
                    : $this->filterDateRanges;
                $this->filterDataSearch = $data['filterDataSearch'] ?? $this->filterDataSearch;
                // Do not auto-open panel on restore; keep it closed but filter stays active
                $this->disabledAddFilterButton = $data['disabledAddFilterButton'] ?? $this->disabledAddFilterButton;

                // Re-evaluate disabled state against current columns
                if (count($this->filterByColumn) == count($this->query)) {
                    $this->disabledAddFilterButton = true;
                }
            }

            $search = session()->get($this->getSearchSessionKey());
            if (is_string($search) && $this->search === '') {
                $this->search = $search;
            } elseif ($this->search !== '' && $this->search !== $search) {
                // Mount search provided — persist it for session (table-specific search)
                $this->storeSearchSession();
            }
        } catch (\Throwable $e) {
        }
    }

    protected function clearFilterSession(): void
    {
        try {
            session()->forget($this->getFilterSessionKey());
            session()->forget($this->getSearchSessionKey());
        } catch (\Throwable $e) {
        }
    }

    public function mount($model = null, $apiConfig = null, $scope = null, $columns = [], $scopeParams = [], $searchable = [], $unsortable = [], $theme = [], $customColumns = [], $formatters = [], $formatterOptions = [], $defaultSortField = 'created_at', $defaultSortDirection = 'desc', $excludeColumns = [], $search = '', $rowKey = null, $exportRowConditions = null, $exportRowStyles = null, $perPage = null, array $features = [], ?string $responsiveMode = null): void
    {
        if (! $model && ! $apiConfig) {
            throw new \InvalidArgumentException('Either model or apiConfig must be provided');
        }

        $responsiveMode = $responsiveMode ?? config('livewire-datatable.responsive.mode', 'scroll');

        if (! is_string($responsiveMode) || ! in_array($responsiveMode, ['scroll', 'cards'], true)) {
            throw new \InvalidArgumentException('The responsive mode must be either "scroll" or "cards".');
        }

        $this->responsiveMode = $responsiveMode;

        if ($model) {
            if (! class_exists($model)) {
                throw new \InvalidArgumentException("Model class [{$model}] does not exist.");
            }
            if (! is_subclass_of($model, Model::class)) {
                throw new \InvalidArgumentException("Model [{$model}] must be an Eloquent Model.");
            }
            if ($scope && ! method_exists($model, 'scope'.Str::studly($scope))) {
                throw new \InvalidArgumentException("Scope [{$scope}] does not exist on model [{$model}].");
            }
        }

        $this->model = $model;
        $this->apiConfig = $apiConfig;
        $this->scope = $scope;
        $this->scopeParams = $scopeParams;
        $this->columns = $columns;
        $this->searchable = $searchable;
        $this->unsortable = $unsortable;
        $this->customColumns = $customColumns;
        $this->formatters = $formatters;
        $this->formatterOptions = $formatterOptions;
        $this->defaultSortField = $defaultSortField;
        $this->defaultSortDirection = $defaultSortDirection;
        $this->excludeColumns = $excludeColumns;
        $this->exportRowConditions = (array) ($exportRowConditions ?? config('livewire-datatable.export.row_conditions', []));
        $this->exportRowStyles = (array) ($exportRowStyles ?? config('livewire-datatable.export.row_styles', []));
        $this->search = $search;
        $this->sortField = $defaultSortField;
        $this->sortDirection = $defaultSortDirection;
        $this->resolveRowKey($rowKey);
        // By default, all columns are sortable except those in unsortable array
        $this->sortable = array_values(array_diff(array_keys($columns), $unsortable));

        if ($checkboxColumn = $this->getCheckboxColumnKey()) {
            $this->sortable = array_values(array_diff($this->sortable, [$checkboxColumn]));
            $this->searchable = array_values(array_diff($this->searchable, [$checkboxColumn]));
        }

        // Initialize pagination options from config
        $this->pageOptions = array_values((array) config('livewire-datatable.per_page_options', [10, 25, 50, 100]));

        if ($this->pageOptions === []) {
            $this->pageOptions = [10, 25, 50, 100];
        }

        $defaultPerPage = config('livewire-datatable.per_page') ?? ($this->pageOptions[0] ?? 10);
        $this->perPage = $this->normalizePerPage($perPage ?? $defaultPerPage, $defaultPerPage);
        $this->pageOptions = $this->includePerPageOption($this->pageOptions, $this->perPage);

        $this->theme = array_merge(config('livewire-datatable.theme', []), $theme);

        // Initialize export settings from config
        $this->enableExport = config('livewire-datatable.export.enabled', true);
        $this->exportTypes = config('livewire-datatable.export.types', ['excel', 'pdf']);
        $this->features = array_merge(
            [
                'custom_export' => true,
                'date_range' => (bool) config('livewire-datatable.date_filter.enabled', true),
                'advanced_filter' => (bool) config('livewire-datatable.advanced_filter', true),
            ],
            (array) config('livewire-datatable.export.features', []),
            $features,
        );

        $this->showFiterButton = $this->isFeatureEnabled('advanced_filter');

        // Initialize the appropriate data source
        $this->initializeDataSource();

        // Restore session-persisted filter/search (so close does not reset)
        $this->restoreFilterSession();
    }

    /**
     * Normalize a per-page value to a positive integer or the "all" sentinel.
     */
    protected function normalizePerPage(mixed $perPage, mixed $default = 10): int|string
    {
        if (is_string($perPage)) {
            $perPage = trim($perPage);
        }

        if ($perPage === 'all' || $perPage === -1 || $perPage === '-1') {
            return 'all';
        }

        if (is_numeric($perPage) && (int) $perPage > 0) {
            return (int) $perPage;
        }

        if (is_string($default)) {
            $default = trim($default);
        }

        if ($default === 'all' || $default === -1 || $default === '-1') {
            return 'all';
        }

        if (is_numeric($default) && (int) $default > 0) {
            return (int) $default;
        }

        return 10;
    }

    /**
     * Ensure the active per-page value is available in the selector.
     *
     * @param  array<int, int|string>  $options
     * @return array<int, int|string>
     */
    protected function includePerPageOption(array $options, int|string $perPage): array
    {
        foreach ($options as $option) {
            if (is_scalar($option) && (string) $option === (string) $perPage) {
                return $options;
            }
        }

        if ($perPage === 'all') {
            $options[] = 'all';

            return $options;
        }

        array_unshift($options, $perPage);

        return $options;
    }

    public function getClass(string $element): string
    {
        return trim('lwd-'.$element.' '.($this->theme[$element] ?? ''));
    }

    #[Computed]
    public function searchDebounce(): int
    {
        return (int) config('livewire-datatable.search_debounce', 300);
    }

    /**
     * Cached column listing to avoid repeated information_schema queries.
     */
    protected function cachedColumnListing(string $table): array
    {
        $ttl = (int) config('livewire-datatable.schema_cache_ttl', 3600);

        // Use in-memory static cache per request + persistent cache for cross-request
        static $memory = [];

        if (isset($memory[$table])) {
            return $memory[$table];
        }

        $key = "livewire-datatable:schema:{$table}:columns";

        if ($ttl <= 0) {
            $columns = Schema::getColumnListing($table);

            return $memory[$table] = $columns;
        }

        try {
            $columns = Cache::remember($key, $ttl, fn () => Schema::getColumnListing($table));
        } catch (\Throwable $e) {
            $columns = Schema::getColumnListing($table);
        }

        return $memory[$table] = $columns;
    }

    protected function cachedColumnType(string $table, string $column): string
    {
        $ttl = (int) config('livewire-datatable.schema_cache_ttl', 3600);
        $key = "livewire-datatable:schema:{$table}:type:{$column}";

        if ($ttl <= 0) {
            return Schema::getColumnType($table, $column);
        }

        try {
            return Cache::remember($key, $ttl, fn () => Schema::getColumnType($table, $column));
        } catch (\Throwable $e) {
            return Schema::getColumnType($table, $column);
        }
    }

    public static function clearSchemaCache(?string $table = null): void
    {
        if ($table) {
            Cache::forget("livewire-datatable:schema:{$table}:columns");

            // Column types are wildcard; clear via pattern is driver-dependent, so just forget listing
            return;
        }

        // Best-effort: clear all datatable schema keys if cache supports tags/pattern
        try {
            if (method_exists(Cache::getStore(), 'flush')) {
                // Do not flush entire cache; only forget known tables from models is safer
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    protected function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $value);
    }

    protected function isDateColumn(string $column): bool
    {
        if (! $this->model) {
            return false;
        }

        try {
            $model = new $this->model;

            if (str_contains($column, '.')) {
                $parts = explode('.', $column);
                $field = array_pop($parts);
                $current = $model;

                foreach ($parts as $rel) {
                    if (! method_exists($current, $rel)) {
                        return false;
                    }
                    $relInstance = $current->{$rel}();
                    $current = $relInstance->getRelated();
                }

                $table = $current->getTable();
                $type = $this->cachedColumnType($table, $field);
            } else {
                $table = $model->getTable();
                $type = $this->cachedColumnType($table, $column);
            }

            return in_array($type, ['date', 'datetime', 'timestamp', 'datetimetz'], true);
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function tryParseDate(string $value): ?string
    {
        $value = trim($value);
        if (strlen($value) < 6) {
            return null;
        }
        // Must look like a date (contains separator or month name), not pure number
        if (! preg_match('/[\/\-\s]/', $value) && ! preg_match('/[a-zA-Z]/', $value)) {
            return null;
        }
        if (preg_match('/^\d+$/', $value)) {
            return null;
        }

        try {
            $dt = Carbon::parse($value);
            // If input contains a 4-digit year, parsed year must match
            if (preg_match('/\b(19|20)\d{2}\b/', $value, $m)) {
                if ((string) $dt->year !== $m[0]) {
                    return null;
                }
            }

            return $dt->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Determine if a column key should be excluded from export.
     * Checks: default exact, config exclude_columns (exact), mount excludeColumns (exact), and exclude_patterns (Str::is wildcard).
     * Only affects export — never hides columns from table display.
     */
    protected function isExcludedFromExport(string $column): bool
    {
        if ($this->isCheckboxFormatter($column)) {
            return true;
        }

        $defaultExact = ['id', 'updated_at', 'deleted_at', 'password', 'remember_token'];
        if (in_array($column, $defaultExact, true)) {
            return true;
        }

        $configExact = config('livewire-datatable.export.exclude_columns', []);
        if (in_array($column, $configExact, true)) {
            return true;
        }

        if (in_array($column, $this->excludeColumns ?? [], true)) {
            return true;
        }

        $patterns = config('livewire-datatable.export.exclude_patterns', ['*_id']);
        foreach ($patterns as $pattern) {
            if (Str::is($pattern, $column)) {
                return true;
            }
        }

        return false;
    }

    public function sortBy(string $field): void
    {
        $this->ensureDataSourceInitialized();

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->ensureDataSourceInitialized();
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->storeSearchSession();
        $this->clearSelectionOnQueryChange();
    }

    public function updatingPerPage(): void
    {
        $this->ensureDataSourceInitialized();
        $this->resetPage();
    }

    public function updatingPage($page): void
    {
        $this->page = $page;
    }

    #[On('reset-table')]
    public function resetTable(): void
    {
        $this->resetPage();
    }

    public function showCustomExportPanel(): void
    {
        $this->ensureFeatureEnabled('custom_export');

        $this->customExportColumns = array_keys($this->exportColumns);
        $this->customExportType = 'excel';
        $this->customExportPaperSize = config('livewire-datatable.export.paper_size', 'a4');
        $this->customExportOrientation = config('livewire-datatable.export.orientation', 'portrait');
        $this->showCustomExport = true;
    }

    public function closeCustomExport(): void
    {
        $this->showCustomExport = false;
        $this->customExportColumns = [];
    }

    public function toggleCustomExportColumn(string $column): void
    {
        $this->ensureFeatureEnabled('custom_export');

        if (in_array($column, $this->customExportColumns)) {
            $this->customExportColumns = array_values(array_filter($this->customExportColumns, fn ($c) => $c !== $column));
        } else {
            $this->customExportColumns[] = $column;
        }
    }

    public function selectAllExportColumns(): void
    {
        $this->ensureFeatureEnabled('custom_export');

        $this->customExportColumns = array_keys($this->exportColumns);
    }

    public function deselectAllExportColumns(): void
    {
        $this->ensureFeatureEnabled('custom_export');

        $this->customExportColumns = [];
    }

    public function customExport()
    {
        $this->ensureFeatureEnabled('custom_export');

        $this->validate([
            'customExportColumns' => 'required|array|min:1',
            'customExportType' => 'required|in:excel,pdf',
        ]);

        $columns = collect($this->exportColumns)
            ->filter(fn ($label, $key) => in_array($key, $this->customExportColumns))
            ->toArray();

        $type = $this->customExportType;
        $paperSize = $this->customExportPaperSize;
        $orientation = $this->customExportOrientation;

        $this->closeCustomExport();

        return $this->export($type, $columns, $paperSize, $orientation);
    }

    public function isFeatureEnabled(string $feature): bool
    {
        return (bool) ($this->features[$feature] ?? false);
    }

    protected function ensureFeatureEnabled(string $feature): void
    {
        if (! $this->isFeatureEnabled($feature)) {
            throw new \LogicException("The [{$feature}] feature is disabled for this datatable.");
        }
    }

    #[Computed]
    protected function exportColumns(): array
    {
        if (! $this->model) {
            return [];
        }

        $model = new $this->model;
        $table = $model->getTable();

        $columns = collect($this->cachedColumnListing($table))
            ->reject(fn ($c) => $this->isExcludedFromExport($c))
            ->mapWithKeys(fn ($c) => [$c => Str::headline($c)])
            ->toArray();

        foreach (array_keys($model->getEagerLoads()) as $relationPath) {
            $relationColumns = $this->getRelationExportColumns($model, $relationPath);

            foreach ($relationColumns as $key => $label) {
                $columns[$key] = $label;
            }
        }

        return $columns;
    }

    protected function getRelationExportColumns($model, string $relationPath): array
    {
        $parts = explode('.', $relationPath);
        $relationName = array_shift($parts);

        if (! method_exists($model, $relationName)) {
            return [];
        }

        $relation = $model->{$relationName}();
        $relatedModel = $relation->getRelated();
        $relatedTable = $relatedModel->getTable();

        $columns = collect($this->cachedColumnListing($relatedTable))
            ->reject(fn ($c) => $this->isExcludedFromExport($c));

        $result = [];

        foreach ($columns as $col) {
            $key = "{$relationPath}.{$col}";
            if ($this->isExcludedFromExport($key)) {
                continue;
            }
            $label = Str::headline(str_replace('.', ' ', "{$relationPath} {$col}"));
            $result[$key] = $label;
        }

        if (! empty($parts)) {
            $nestedPath = implode('.', $parts);
            $nestedFields = $this->getRelationExportColumns($relatedModel, $nestedPath);

            foreach ($nestedFields as $nestedKey => $nestedLabel) {
                $result["{$relationName}.{$nestedKey}"] = $nestedLabel;
            }
        }

        return $result;
    }

    #[Computed]
    protected function filterByColumn(): array
    {
        $model = new $this->model;
        $table = $model->getTable();

        // MAIN TABLE COLUMNS
        $columns = collect($this->cachedColumnListing($table))
            ->reject(fn ($c) => in_array($c, ['id', 'created_at', 'updated_at']))
            ->mapWithKeys(fn ($c) => [$c => Str::headline($c)])
            ->toArray();

        // GET RELATIONS FROM `$with`
        foreach (array_keys($model->getEagerLoads()) as $relationPath) {

            $relationColumns = $this->getRelationColumns($model, $relationPath);

            foreach ($relationColumns as $key => $label) {
                $columns[$key] = $label;
            }
        }

        $excludedFilterColumns = method_exists($model, 'getDataTableFilterExcludedColumns')
            ? $model->getDataTableFilterExcludedColumns()
            : [];

        if (! is_array($excludedFilterColumns)) {
            throw new \UnexpectedValueException('DataTable excluded filter columns must be returned as an array.');
        }

        foreach ($excludedFilterColumns as $excludedColumn) {
            if (! is_string($excludedColumn) || $excludedColumn === '') {
                throw new \UnexpectedValueException('Each excluded DataTable filter column must be a non-empty string.');
            }
        }

        $columns = array_diff_key($columns, array_fill_keys($excludedFilterColumns, true));

        $filterLabels = method_exists($model, 'getDataTableFilterLabels')
            ? $model->getDataTableFilterLabels()
            : [];

        if (! is_array($filterLabels)) {
            throw new \UnexpectedValueException('DataTable filter labels must be returned as an array.');
        }

        $filterSelects = method_exists($model, 'getDataTableFilterSelects')
            ? $model->getDataTableFilterSelects()
            : [];

        if (! is_array($filterSelects)) {
            throw new \UnexpectedValueException('DataTable filter selects must be returned as an array.');
        }

        foreach ($columns as $key => $label) {
            if (array_key_exists($key, $filterLabels)) {
                if (! is_string($filterLabels[$key])) {
                    throw new \UnexpectedValueException("DataTable filter label for [{$key}] must be a string.");
                }

                $columns[$key] = $filterLabels[$key];
            }

            if (! array_key_exists($key, $filterSelects)) {
                continue;
            }

            $select = $this->getFilterSelectDefinition($key, $model);

            if ($select !== null && isset($select['label'])) {
                $columns[$key] = $select['label'];
            }
        }

        return $columns;
    }

    /**
     * @return array{
     *     relation: BelongsTo,
     *     option_label: string,
     *     search_columns: array<int, string>,
     *     multiple: bool,
     *     limit: int,
     *     scope: string|null,
     *     scope_params: array<int, mixed>,
     *     label: string|null
     * }|null
     */
    protected function getFilterSelectDefinition(string $column, ?Model $model = null): ?array
    {
        if (! $this->model) {
            return null;
        }

        $model ??= new $this->model;

        if (! method_exists($model, 'getDataTableFilterSelects')) {
            return null;
        }

        $definitions = $model->getDataTableFilterSelects();

        if (! is_array($definitions)) {
            throw new \UnexpectedValueException('DataTable filter selects must be returned as an array.');
        }

        if (! array_key_exists($column, $definitions)) {
            return null;
        }

        $definition = $definitions[$column];

        if (! is_array($definition)) {
            throw new \UnexpectedValueException("DataTable filter select for [{$column}] must be an array.");
        }

        if (! in_array($column, $this->cachedColumnListing($model->getTable()), true)) {
            throw new \UnexpectedValueException("DataTable filter select column [{$column}] does not exist on [{$model->getTable()}].");
        }

        $relationName = $definition['relation'] ?? null;
        $optionLabel = $definition['option_label'] ?? null;

        if (! is_string($relationName) || ! method_exists($model, $relationName)) {
            throw new \UnexpectedValueException("DataTable filter select for [{$column}] requires a valid relation.");
        }

        $relation = $model->{$relationName}();

        if (! $relation instanceof BelongsTo || $relation->getForeignKeyName() !== $column) {
            throw new \UnexpectedValueException("DataTable filter select for [{$column}] must use its matching BelongsTo foreign key.");
        }

        if (! is_string($optionLabel) || $optionLabel === '') {
            throw new \UnexpectedValueException("DataTable filter select for [{$column}] requires an option_label column.");
        }

        $relatedModel = $relation->getRelated();
        $relatedColumns = $this->cachedColumnListing($relatedModel->getTable());

        if (! in_array($optionLabel, $relatedColumns, true)) {
            throw new \UnexpectedValueException("DataTable filter option label [{$optionLabel}] does not exist on [{$relatedModel->getTable()}].");
        }

        $searchColumns = $definition['search_columns'] ?? [$optionLabel];

        if (! is_array($searchColumns) || $searchColumns === []) {
            throw new \UnexpectedValueException("DataTable filter search_columns for [{$column}] must be a non-empty array.");
        }

        foreach ($searchColumns as $searchColumn) {
            if (! is_string($searchColumn) || ! in_array($searchColumn, $relatedColumns, true)) {
                throw new \UnexpectedValueException("DataTable filter search column for [{$column}] is invalid.");
            }
        }

        $multiple = $definition['multiple'] ?? false;

        if (! is_bool($multiple)) {
            throw new \UnexpectedValueException("DataTable filter multiple setting for [{$column}] must be a boolean.");
        }

        $limit = $definition['limit'] ?? 10;

        if (! is_int($limit) || $limit < 1) {
            throw new \UnexpectedValueException("DataTable filter option limit for [{$column}] must be a positive integer.");
        }

        $scope = $definition['scope'] ?? null;

        if ($scope !== null && (! is_string($scope) || $scope === '' || ! method_exists($model, 'scope'.Str::studly($scope)))) {
            throw new \UnexpectedValueException('DataTable filter scope for ['.$column.'] must name a local scope on ['.get_class($model).'].');
        }

        $scopeParams = $definition['scope_params'] ?? [];

        if (! is_array($scopeParams) || ! array_is_list($scopeParams)) {
            throw new \UnexpectedValueException("DataTable filter scope_params for [{$column}] must be a numerically indexed array.");
        }

        if ($scope === null && $scopeParams !== []) {
            throw new \UnexpectedValueException("DataTable filter scope_params for [{$column}] require a scope.");
        }

        $label = $definition['label'] ?? null;

        if ($label !== null && ! is_string($label)) {
            throw new \UnexpectedValueException("DataTable filter label for [{$column}] must be a string.");
        }

        return [
            'relation' => $relation,
            'option_label' => $optionLabel,
            'search_columns' => array_values(array_unique($searchColumns)),
            'multiple' => $multiple,
            'limit' => $limit,
            'scope' => $scope,
            'scope_params' => $scopeParams,
            'label' => $label,
        ];
    }

    public function isFilterSelect(int $index): bool
    {
        if (! $this->isFeatureEnabled('advanced_filter')) {
            return false;
        }

        $column = $this->filterBy[$index] ?? null;

        return is_string($column) && $this->getFilterSelectDefinition($column) !== null;
    }

    public function isDateFilterColumn(int $index): bool
    {
        $column = $this->filterBy[$index] ?? null;

        return is_string($column) && $this->isDateColumn($column);
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public function getFilterSelectOptions(int $index): array
    {
        if (! $this->isFeatureEnabled('advanced_filter')) {
            return [];
        }

        $column = $this->filterBy[$index] ?? null;

        if (! is_string($column)) {
            return [];
        }

        $definition = $this->getFilterSelectDefinition($column);

        if ($definition === null) {
            return [];
        }

        $relation = $definition['relation'];
        $relatedModel = $relation->getRelated();
        $valueColumn = $relation->getOwnerKeyName();
        $labelColumn = $definition['option_label'];
        $selectedValues = $this->parseFilterValues((string) ($this->query[$index] ?? ''));
        $search = $this->filterOptionSearch[$index] ?? '';
        $search = is_string($search) ? trim($search) : '';

        $selectedOptionsQuery = $relatedModel->newQuery()
            ->whereIn($valueColumn, $selectedValues);
        $selectedOptionsQuery = $this->applyFilterSelectScope($selectedOptionsQuery, $column, $definition);
        $selectedOptions = $selectedOptionsQuery
            ->orderBy($labelColumn)
            ->get([$valueColumn, $labelColumn]);

        $searchOptionsQuery = $relatedModel->newQuery()
            ->where(function (Builder $query) use ($definition, $search): void {
                foreach ($definition['search_columns'] as $searchColumn) {
                    $query->orWhere($searchColumn, 'LIKE', '%'.$this->escapeLike($search).'%');
                }
            });
        $searchOptionsQuery = $this->applyFilterSelectScope($searchOptionsQuery, $column, $definition);
        $searchOptions = $searchOptionsQuery
            ->orderBy($labelColumn)
            ->limit($definition['limit'])
            ->get([$valueColumn, $labelColumn]);

        return $selectedOptions
            ->merge($searchOptions)
            ->unique(fn (Model $option): string => (string) $option->getAttribute($valueColumn))
            ->map(fn (Model $option): array => [
                'value' => (string) $option->getAttribute($valueColumn),
                'label' => (string) $option->getAttribute($labelColumn),
            ])
            ->values()
            ->all();
    }

    /**
     * Restrict relation options to foreign keys found by the select's configured base-model scope.
     *
     * @param  array{
     *     relation: BelongsTo,
     *     option_label: string,
     *     search_columns: array<int, string>,
     *     multiple: bool,
     *     limit: int,
     *     scope: string|null,
     *     scope_params: array<int, mixed>,
     *     label: string|null
     * }  $definition
     */
    protected function applyFilterSelectScope(Builder $optionsQuery, string $column, array $definition): Builder
    {
        if ($definition['scope'] === null) {
            return $optionsQuery;
        }

        $model = new $this->model;
        $qualifiedColumn = $model->qualifyColumn($column);
        $availableForeignKeys = $model->newQuery()
            ->{$definition['scope']}(...$definition['scope_params'])
            ->whereNotNull($qualifiedColumn)
            ->select($qualifiedColumn)
            ->distinct();

        return $optionsQuery->whereIn(
            $definition['relation']->getOwnerKeyName(),
            $availableForeignKeys,
        );
    }

    public function isFilterSelectOptionSelected(int $index, string $value): bool
    {
        return in_array($value, $this->parseFilterValues((string) ($this->query[$index] ?? '')), true);
    }

    public function toggleFilterSelectOption(int $index, string $value): void
    {
        $this->ensureFeatureEnabled('advanced_filter');

        $column = $this->filterBy[$index] ?? null;

        if (! is_string($column)) {
            return;
        }

        $definition = $this->getFilterSelectDefinition($column);

        if ($definition === null) {
            return;
        }

        $values = $this->parseFilterValues((string) ($this->query[$index] ?? ''));

        if (in_array($value, $values, true)) {
            $values = array_values(array_diff($values, [$value]));
        } else {
            $relation = $definition['relation'];
            $optionQuery = $relation->getRelated()->newQuery()
                ->where($relation->getOwnerKeyName(), $value);
            $optionQuery = $this->applyFilterSelectScope($optionQuery, $column, $definition);
            $exists = $optionQuery->exists();

            if (! $exists) {
                $this->addError("query.{$index}", 'The selected option is invalid.');

                return;
            }

            $values = $definition['multiple'] ? [...$values, $value] : [$value];
        }

        $this->query[$index] = implode(', ', array_values(array_unique($values)));
        $this->filterOptionSearch[$index] = '';
        $this->resetValidation("query.{$index}");
        $this->storeFilterSession();
    }

    /**
     * @param  array<int, string>  $values
     */
    protected function areFilterSelectValuesValid(string $column, array $values): bool
    {
        $definition = $this->getFilterSelectDefinition($column);

        if ($definition === null) {
            return true;
        }

        if (! $definition['multiple'] && count($values) > 1) {
            return false;
        }

        $relation = $definition['relation'];
        $optionQuery = $relation->getRelated()->newQuery()
            ->whereIn($relation->getOwnerKeyName(), $values);
        $optionQuery = $this->applyFilterSelectScope($optionQuery, $column, $definition);

        return $optionQuery
            ->distinct()
            ->count($relation->getOwnerKeyName()) === count($values);
    }

    protected function getRelationColumns($model, string $relationPath): array
    {
        $parts = explode('.', $relationPath);
        $relationName = array_shift($parts);

        if (! method_exists($model, $relationName)) {
            return [];
        }

        $relation = $model->{$relationName}();
        $relatedModel = $relation->getRelated();
        $relatedTable = $relatedModel->getTable();

        // Get columns for this table
        $columns = collect($this->cachedColumnListing($relatedTable))
            ->reject(fn ($c) => in_array($c, ['id', 'password', 'email_verified_at', 'remember_token', 'created_at', 'updated_at']));

        $result = [];

        // Level 1 fields (e.g. user.name, user.email)
        foreach ($columns as $col) {
            $key = "{$relationPath}.{$col}";
            $label = Str::headline(str_replace('.', ' ', "{$relationPath} {$col}"));
            $result[$key] = $label;
        }

        // If nested → recurse
        if (! empty($parts)) {
            $nestedPath = implode('.', $parts);
            $nestedFields = $this->getRelationColumns($relatedModel, $nestedPath);

            foreach ($nestedFields as $nestedKey => $nestedLabel) {
                $result["{$relationName}.{$nestedKey}"] = $nestedLabel;
            }
        }

        return $result;
    }

    public function showFilter(): void
    {
        $this->ensureFeatureEnabled('advanced_filter');

        $this->filter = true;

        // check if filterBy not empty
        if (count($this->filterBy) == 0) {
            $this->filterBy[] = '';
            $this->query[] = '';
        }

        $this->storeFilterSession();
    }

    public function closeFilter(): void
    {
        $this->filter = false;
        // Keep filterDataSearch active — filter persists as session (fix: close should not reset)
        $this->storeFilterSession();
        $this->resetPage();
    }

    public function updatedFilterBy(mixed $value, int|string|null $key = null): void
    {
        if ($key === null || ! ctype_digit((string) $key)) {
            return;
        }

        $index = (int) $key;
        $this->query[$index] = '';
        $this->filterDateRanges[$index] = ['start' => '', 'end' => ''];
        $this->resetValidation([
            "filterBy.{$index}",
            "query.{$index}",
            "filterDateRanges.{$index}.start",
            "filterDateRanges.{$index}.end",
        ]);
        $this->storeFilterSession();
    }

    public function filterData(): void
    {
        $this->ensureFeatureEnabled('advanced_filter');

        $this->resetValidation();

        $validColumns = array_keys($this->filterByColumn);
        $hasValid = false;

        foreach ($this->filterBy as $i => $col) {
            $col = trim((string) $col);
            $isDateColumn = in_array($col, $validColumns, true) && $this->isDateColumn($col);
            $values = $isDateColumn
                ? []
                : $this->parseFilterValues((string) ($this->query[$i] ?? ''));

            // Ignore completely empty rows (added by addFilter but not filled)
            if ($col === '' && $values === []) {
                continue;
            }

            if ($col === '' && $values !== []) {
                $this->addError("filterBy.$i", 'Choose must be selected.');
            } else {
                if (! in_array($col, $validColumns, true)) {
                    $this->addError("filterBy.$i", 'Choose must be selected.');
                } elseif ($isDateColumn) {
                    if ($this->validateAdvancedDateRange($i)) {
                        $hasValid = true;
                    }
                } elseif ($values === []) {
                    $this->addError("query.$i", 'Search value is required.');
                } elseif (! $this->areFilterSelectValuesValid($col, $values)) {
                    $this->addError("query.$i", 'One or more selected options are invalid.');
                } else {
                    $hasValid = true;
                }
            }
        }

        if ($this->getErrorBag()->any()) {
            return;
        }

        if (! $hasValid) {
            $this->addError('filterBy.0', 'Choose must be selected.');

            return;
        }

        $this->normalizeFilterValues();
        $this->filterDataSearch = true;
        $this->sortField = $this->defaultSortField;
        $this->sortDirection = $this->defaultSortDirection;
        $this->resetPage();
        $this->clearSelectionOnQueryChange();
        $this->storeFilterSession();
    }

    /**
     * @return array{start: mixed, end: mixed}
     */
    protected function getAdvancedDateRange(int $index): array
    {
        $range = $this->filterDateRanges[$index] ?? [];

        if (! is_array($range)) {
            return ['start' => null, 'end' => null];
        }

        $start = $range['start'] ?? '';
        $end = $range['end'] ?? '';

        return [
            'start' => is_string($start) ? trim($start) : $start,
            'end' => is_string($end) ? trim($end) : $end,
        ];
    }

    protected function validateAdvancedDateRange(int $index): bool
    {
        $errors = $this->getAdvancedDateRangeErrors($index, true);

        foreach ($errors as $key => $message) {
            $this->addError($key, $message);
        }

        return $errors === [];
    }

    /**
     * @return array<string, string>
     */
    protected function getAdvancedDateRangeErrors(int $index, bool $requireValue): array
    {
        $range = $this->getAdvancedDateRange($index);
        $errors = [];

        foreach (['start', 'end'] as $boundary) {
            $value = $range[$boundary];

            if ($value !== '' && (! is_string($value) || ! $this->isValidDateInput($value))) {
                $errors["filterDateRanges.{$index}.{$boundary}"] = 'Enter a valid date.';
            }
        }

        if ($errors !== []) {
            return $errors;
        }

        if ($range['start'] === '' && $range['end'] === '') {
            if ($requireValue) {
                $errors["filterDateRanges.{$index}.start"] = 'Select a date or enter at least one date boundary.';
            }

            return $errors;
        }

        if ($range['start'] !== '' && $range['end'] !== '' && $range['end'] < $range['start']) {
            $errors["filterDateRanges.{$index}.end"] = 'The end date must be on or after the start date.';
        }

        return $errors;
    }

    protected function isValidDateInput(string $value): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value) !== 1) {
            return false;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $value));

        return checkdate($month, $day, $year);
    }

    public function addFilter(): void
    {
        $this->ensureFeatureEnabled('advanced_filter');

        // check if filterByColumn count == filterBy count
        // button should be disabled

        $this->filterBy[] = '';
        $this->query[] = '';
        $this->filterDateRanges[count($this->filterBy) - 1] = ['start' => '', 'end' => ''];

        if (count($this->filterByColumn) == count($this->query)) {
            $this->disabledAddFilterButton = true;
        }

        $this->storeFilterSession();
    }

    public function resetFilter(): void
    {
        // reset filterBy and query
        // just add one filterBy for default
        // reset disabledAddFilterButton

        $this->resetPage();
        $this->filterBy = [''];
        $this->query = [''];
        $this->filterOptionSearch = [];
        $this->filterDateRanges = [];
        $this->disabledAddFilterButton = false;
        $this->filterDataSearch = false;
        $this->clearSelectionOnQueryChange();
        $this->clearFilterSession();
    }

    public function deleteFilter(int $index): void
    {
        $this->ensureFeatureEnabled('advanced_filter');

        if (count($this->filterByColumn) == count($this->query)) {
            $this->disabledAddFilterButton = false;
        }

        if (isset($this->filterBy[$index])) {
            unset($this->filterBy[$index]);
        }

        if (isset($this->query[$index])) {
            unset($this->query[$index]);
        }

        if (isset($this->filterOptionSearch[$index])) {
            unset($this->filterOptionSearch[$index]);
        }

        if (isset($this->filterDateRanges[$index])) {
            unset($this->filterDateRanges[$index]);
        }

        // Re-index array to avoid gaps
        $this->filterBy = array_values($this->filterBy);
        $this->query = array_values($this->query);
        $this->filterOptionSearch = array_values($this->filterOptionSearch);
        $this->filterDateRanges = array_values($this->filterDateRanges);

        if ($this->filterDataSearch && $this->isFeatureEnabled('advanced_filter')) {
            $this->resetPage();
            $this->clearSelectionOnQueryChange();
        }

        $this->storeFilterSession();
    }

    /**
     * Split a comma-separated filter input into unique, trimmed terms.
     *
     * @return array<int, string>
     */
    protected function parseFilterValues(string $value): array
    {
        if (trim($value) === '') {
            return [];
        }

        return collect(explode(',', $value))
            ->map(fn (string $term): string => trim($term))
            ->filter(fn (string $term): bool => $term !== '')
            ->unique()
            ->values()
            ->all();
    }

    protected function normalizeFilterValues(): void
    {
        foreach ($this->filterBy as $i => $column) {
            $this->filterBy[$i] = trim((string) $column);
            $this->query[$i] = implode(', ', $this->parseFilterValues((string) ($this->query[$i] ?? '')));
        }
    }

    /**
     * Apply one advanced filter row. Values inside a row are OR-ed; rows are AND-ed.
     *
     * @param  array<int, string>  $values
     */
    protected function applyAdvancedFilter(Builder $query, string $column, array $values): void
    {
        if ($values === []) {
            return;
        }

        if ($this->getFilterSelectDefinition($column) !== null) {
            $query->whereIn($column, $values);

            return;
        }

        $field = $column;
        $relationPath = null;

        if (str_contains($column, '.')) {
            $parts = explode('.', $column);
            $field = array_pop($parts);
            $relationPath = implode('.', $parts);
        }

        $isDateColumn = $this->isDateColumn($column);

        $apply = function (Builder $target) use ($field, $values, $isDateColumn): void {
            $target->where(function (Builder $group) use ($field, $values, $isDateColumn): void {
                foreach (array_values($values) as $index => $value) {
                    $method = $index === 0 ? 'where' : 'orWhere';

                    $group->{$method}(function (Builder $condition) use ($field, $value, $isDateColumn): void {
                        if ($isDateColumn) {
                            $this->applyDateSearchCondition($condition, $field, $value);
                        } else {
                            $condition->where($field, 'LIKE', '%'.$this->escapeLike($value).'%');
                        }
                    });
                }
            });
        };

        if ($relationPath) {
            $query->whereHas($relationPath, $apply);
        } else {
            $apply($query);
        }
    }

    protected function applyAdvancedDateRangeFilter(Builder $query, string $column, mixed $start, mixed $end): void
    {
        $field = $column;
        $relationPath = null;

        if (str_contains($column, '.')) {
            $parts = explode('.', $column);
            $field = array_pop($parts);
            $relationPath = implode('.', $parts);
        }

        $apply = function (Builder $target) use ($field, $start, $end): void {
            if (is_string($start) && $start !== '') {
                $target->whereDate($field, '>=', $start);
            }

            if (is_string($end) && $end !== '') {
                $target->whereDate($field, '<=', $end);
            }
        };

        if ($relationPath !== null) {
            $query->whereHas($relationPath, $apply);
        } else {
            $apply($query);
        }
    }

    protected function applyDateSearchCondition(Builder $query, string $field, string $value): void
    {
        $value = trim($value);

        // Support "Aug 2026" / "August 2026" -> filter by month + year
        if (preg_match('/^[a-zA-Z]+\s+(19|20)\d{2}$/', $value) || preg_match('/^(19|20)\d{2}[\-\/]\d{1,2}$/', $value)) {
            try {
                $date = Carbon::parse($value);
                $query->whereMonth($field, $date->month)->whereYear($field, $date->year);

                return;
            } catch (\Throwable $e) {
                // Fall back to a normal date or LIKE filter.
            }
        }

        $parsed = $this->tryParseDate($value);

        if ($parsed) {
            $query->whereDate($field, $parsed);

            return;
        }

        $query->where($field, 'LIKE', '%'.$this->escapeLike($value).'%');
    }

    #[Computed]
    protected function dateFilterableColumns(): array
    {
        if (! $this->model) {
            return [];
        }

        $columns = [];
        $model = new $this->model;
        $table = $model->getTable();

        foreach ($this->cachedColumnListing($table) as $column) {
            $type = $this->cachedColumnType($table, $column);
            if (in_array($type, ['date', 'datetime', 'timestamp'])) {
                $columns[$column] = Str::headline($column);
            }
        }

        foreach (array_keys($model->getEagerLoads()) as $relationPath) {
            $relationColumns = $this->getDateFilterRelationColumns($model, $relationPath);
            foreach ($relationColumns as $key => $label) {
                $columns[$key] = $label;
            }
        }

        return $columns;
    }

    protected function isDateFilterableColumn(mixed $column): bool
    {
        return is_string($column) && array_key_exists($column, $this->dateFilterableColumns);
    }

    protected function getDateFilterRelationColumns($model, string $relationPath): array
    {
        $parts = explode('.', $relationPath);
        $relationName = array_shift($parts);

        if (! method_exists($model, $relationName)) {
            return [];
        }

        $relation = $model->{$relationName}();
        $relatedModel = $relation->getRelated();
        $relatedTable = $relatedModel->getTable();

        $columns = collect($this->cachedColumnListing($relatedTable))
            ->filter(fn ($col) => in_array($this->cachedColumnType($relatedTable, $col), ['date', 'datetime', 'timestamp']));

        $result = [];
        foreach ($columns as $col) {
            $key = "{$relationPath}.{$col}";
            $label = Str::headline(str_replace('.', ' ', "{$relationPath} {$col}"));
            $result[$key] = $label;
        }

        if (! empty($parts)) {
            $nestedPath = implode('.', $parts);
            $nestedFields = $this->getDateFilterRelationColumns($relatedModel, $nestedPath);
            foreach ($nestedFields as $nestedKey => $nestedLabel) {
                $result["{$relationName}.{$nestedKey}"] = $nestedLabel;
            }
        }

        return $result;
    }

    public function showDateFilterPanel(): void
    {
        $this->ensureFeatureEnabled('date_range');

        $this->showDateFilter = true;
    }

    public function closeDateFilterPanel(): void
    {
        $this->showDateFilter = false;
    }

    public function updatedDateFilterEnd($value): void
    {
        if ($this->dateFilterStart && $value && $value < $this->dateFilterStart) {
            $this->addError('dateFilterEnd', 'End date must be greater than or equal to start date.');
        } elseif ($this->dateFilterStart && $value) {
            $this->resetValidation('dateFilterEnd');
        }
    }

    public function updatedDateFilterStart(): void
    {
        if ($this->dateFilterEnd && $this->dateFilterStart && $this->dateFilterEnd < $this->dateFilterStart) {
            $this->addError('dateFilterEnd', 'End date must be greater than or equal to start date.');
        } elseif ($this->getErrorBag()->has('dateFilterEnd')) {
            $this->resetValidation('dateFilterEnd');
        }
    }

    public function applyDateFilter(): void
    {
        $this->ensureFeatureEnabled('date_range');

        $this->validate([
            'dateFilterColumn' => [
                'required',
                'string',
                function ($attribute, $value, $fail): void {
                    if (! $this->isDateFilterableColumn($value)) {
                        $fail('The selected date filter column is invalid.');
                    }
                },
            ],
            'dateFilterStart' => 'nullable|date',
            'dateFilterEnd' => ['nullable', 'date', function ($attribute, $value, $fail) {
                if ($this->dateFilterStart && $value && $value < $this->dateFilterStart) {
                    $fail('End date must be greater than or equal to start date.');
                }
            }],
        ]);

        if (! $this->dateFilterStart && ! $this->dateFilterEnd) {
            return;
        }

        $this->dateFilterEnabled = true;
        $this->showDateFilter = false;
        $this->resetPage();
        $this->clearSelectionOnQueryChange();
    }

    public function resetDateFilter(): void
    {
        $this->dateFilterEnabled = false;
        $this->dateFilterColumn = '';
        $this->dateFilterStart = '';
        $this->dateFilterEnd = '';
        $this->resetValidation(['dateFilterStart', 'dateFilterEnd']);
        $this->resetPage();
        $this->clearSelectionOnQueryChange();
    }

    protected function applyDateRangeQuery($query, string $column): void
    {
        // Use whereDate to keep behavior consistent for date/datetime/timestamp,
        // but handle time boundaries correctly for datetime columns
        if ($this->dateFilterStart && $this->dateFilterEnd) {
            $query->whereDate($column, '>=', $this->dateFilterStart)
                ->whereDate($column, '<=', $this->dateFilterEnd);
        } elseif ($this->dateFilterStart) {
            $query->whereDate($column, '>=', $this->dateFilterStart);
        } elseif ($this->dateFilterEnd) {
            $query->whereDate($column, '<=', $this->dateFilterEnd);
        }
    }

    protected function initializeDataSource(): void
    {
        if ($this->model) {
            $this->dataSource = new ModelDataSource($this->model, $this->scope, $this->scopeParams, $this->searchable, $this->sortable, $this->perPage, $this->defaultSortField, $this->defaultSortDirection);
        } else {
            $this->dataSource = new ApiDataSource($this->apiConfig);
        }
    }

    /**
     * Build the scoped base query without search/filter/sort constraints.
     * Used for selection payloads so row hydration cannot escape the model scope.
     */
    public function buildScopedQuery(): Builder
    {
        if (! $this->model) {
            throw new \InvalidArgumentException('A model is required to build a scoped query.');
        }

        $query = $this->model::query();

        // Apply scope if exists
        if (! empty($this->scopeParams)) {
            $query = $query->{$this->scope}(...$this->scopeParams);
        } elseif ($this->scope) {
            $query = $query->{$this->scope}();
        }

        return $query;
    }

    /**
     * Build base filtered query — single source of truth for listing & export.
     * Used by getQuery() and WithExport::export() to avoid duplication.
     */
    public function buildFilteredQuery(): Builder
    {
        $query = $this->buildScopedQuery();

        // Apply advanced filters (if active)
        if ($this->filterDataSearch && $this->isFeatureEnabled('advanced_filter')) {
            foreach ($this->filterBy as $i => $column) {
                $column = trim((string) $column);
                $this->filterBy[$i] = $column;

                if ($column === '') {
                    continue;
                }

                if ($this->isDateColumn($column)) {
                    $dateErrors = $this->getAdvancedDateRangeErrors((int) $i, false);

                    if ($dateErrors !== []) {
                        continue;
                    }

                    $range = $this->getAdvancedDateRange((int) $i);

                    if ($range['start'] === '' && $range['end'] === '') {
                        continue;
                    }

                    $this->applyAdvancedDateRangeFilter($query, $column, $range['start'], $range['end']);

                    continue;
                }

                $values = $this->parseFilterValues((string) ($this->query[$i] ?? ''));
                $this->query[$i] = implode(', ', $values);

                if ($values === []) {
                    continue;
                }

                $this->applyAdvancedFilter($query, $column, $values);
            }
        }

        // Apply global search even when advanced filter is active — combinable (session search)
        if (! empty($this->search)) {
            $search = $this->escapeLike(trim((string) $this->search));
            $query->where(function ($q) use ($search) {
                foreach ($this->searchable as $field) {
                    if (str_contains($field, '.')) {
                        $parts = explode('.', $field);
                        $relationField = array_pop($parts);
                        $relations = $parts;
                        $q->orWhereHas($relations[0], function ($subQ) use ($relations, $relationField, $search) {
                            if (count($relations) > 1) {
                                $subQ->whereHas(implode('.', array_slice($relations, 1)), fn ($sq) => $sq->where($relationField, 'like', '%'.$search.'%'));
                            } else {
                                $subQ->where($relationField, 'like', '%'.$search.'%');
                            }
                        });
                    } else {
                        $q->orWhere($field, 'like', '%'.$search.'%');
                    }
                }
            });
        }

        // Apply date filter
        if ($this->dateFilterEnabled && $this->isFeatureEnabled('date_range')) {
            $column = $this->dateFilterColumn;

            if (! $this->isDateFilterableColumn($column)) {
                throw ValidationException::withMessages([
                    'dateFilterColumn' => 'The selected date filter column is invalid.',
                ]);
            }

            if (str_contains($column, '.')) {
                $parts = explode('.', $column);
                $field = array_pop($parts);
                $relationPath = implode('.', $parts);
                $query->whereHas($relationPath, fn ($q) => $this->applyDateRangeQuery($q, $field));
            } else {
                $this->applyDateRangeQuery($query, $column);
            }
        }

        // Apply sorting
        $this->ensureDataSourceInitialized();

        if (! empty($this->sortField) && in_array($this->sortField, $this->sortable)) {
            $query = $this->dataSource->applySortToQuery($query, $this->sortField, $this->sortDirection);
        } elseif ($this->defaultSortField) {
            $query = $this->dataSource->applySortToQuery($query, $this->defaultSortField, $this->defaultSortDirection);
        }

        return $query;
    }

    #[Computed]
    protected function getQuery()
    {
        $useManualQuery = ($this->filterDataSearch && $this->isFeatureEnabled('advanced_filter'))
            || ($this->dateFilterEnabled && $this->isFeatureEnabled('date_range'));

        if ($useManualQuery) {
            $query = $this->buildFilteredQuery();

            $perPage = $this->perPage;
            if ($perPage === 'all' || $perPage === -1 || $perPage === '-1') {
                $total = $query->count();
                $maxAll = (int) config('livewire-datatable.max_all_records', 5000);
                if ($maxAll > 0 && $total > $maxAll) {
                    $total = $maxAll;
                }
                $result = $query->paginate($total, ['*'], 'page', 1);
            } else {
                $result = $query->paginate($perPage, ['*'], 'page', $this->page);
            }
        } else {
            $this->ensureDataSourceInitialized();
            $this->search = trim((string) $this->search);
            $result = $this->dataSource->getData([
                'search' => $this->search,
                'sort_field' => $this->sortField,
                'sort_direction' => $this->sortDirection,
                'per_page' => $this->perPage,
                'page' => $this->page,
            ]);
        }

        // For simple pagination, store the total in the component
        if (config('livewire-datatable.default_pagination') === 'simplePaginate') {
            $this->totals = $result->total ?? $result->total();
        }

        return $result;
    }

    public function placeholder()
    {
        return view('livewire-datatable::placeholders.templates.native.datatable');
    }

    public function render()
    {
        return view('livewire-datatable::templates.native.datatable');
    }
}
