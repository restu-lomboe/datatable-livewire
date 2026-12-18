---
name: livewire-datatable
description: "Use for any task involving developerawam/livewire-datatable — Laravel Livewire 4 server-side DataTable component for Eloquent models or APIs. Trigger when user mentions livewire-datatable, DataTable, server-side search/sort/pagination, advanced dynamic filters, date range filter, relation-backed filter selects, checkbox row selection, custom export, Excel/PDF export, export row highlighting, native lwd-* CSS/theme overrides, schema cache, or responsive card rows. Covers installation, config, component props, formatters (date/currency/link/checkbox/strip etc.), filters, HasDataTableFilters model traits, selection events, exports, API data source, styling, and testing."
license: MIT
metadata:
  author: developerawam
---

# Livewire DataTable Development

Server-side Livewire 4 datatable for Laravel 12/13. Native framework-independent CSS (`lwd-*`), Eloquent/API sources, search, sorting, pagination, advanced/date filters, row selection, and Excel/PDF exports.

## Installation & Setup

```bash
composer require developerawam/livewire-datatable
```

Import the native stylesheet once in `resources/css/app.css`, then rebuild assets:

```css
@import "../../vendor/developerawam/livewire-datatable/resources/css/livewire-datatable.css";
```

```bash
npm run build
php artisan vendor:publish --tag=livewire-datatable-config # optional
php artisan vendor:publish --tag=livewire-datatable-views  # optional
```

Config `config/livewire-datatable.php` / env defaults:
- `per_page_options` `[10, 25, 50, 100, 'all']`, `per_page` `DATATABLE_PER_PAGE` (10)
- `default_pagination` `paginate` or `simplePaginate`; `default_sort_direction` `asc`; `search_debounce` 300
- `advanced_filter` true; `date_filter.enabled` true; `responsive.mode` `scroll` or `cards`
- `session.enabled` `DATATABLE_SESSION` true; `schema_cache_ttl` `DATATABLE_SCHEMA_CACHE_TTL` 3600; `max_all_records` `DATATABLE_MAX_ALL` 5000
- `export`: `enabled` true, `types` `['excel', 'pdf']`, `orientation` portrait, `paper_size` a4, `features.custom_export` true, `exclude_columns` `[]`, `exclude_patterns` `['*_id']`, `row_conditions`/`row_styles` `[]`, `chunk_size` 1000, `pdf_chunk_size` 2000, `max_pdf_rows` `DATATABLE_PDF_MAX_ROWS` 5000
- `selection`: `row_key` (`DATATABLE_ROW_KEY`), `event` `datatable-selection-changed`, `payload` `keys`|`rows`|`both`, `columns` `[]`, `max_rows` 100, `max_keys` 5000, `dispatch` `change`|`manual`, `clear_on_query_change` true
- `theme`: class overrides appended after native `lwd-*` classes; defaults are empty. `getClass('table')` returns `lwd-table <custom>`.

Clear schema cache after migrations: `DataTable::clearSchemaCache('users')` or `php artisan cache:forget livewire-datatable:schema:users:columns` (column type keys are `livewire-datatable:schema:{table}:type:{column}`).

## Component Props

| Parameter | Type | Notes |
|-----------|------|-------|
| `model` | string | Eloquent model class; required unless `apiConfig` is provided |
| `apiConfig` | array | API data source config; alternative to `model` |
| `columns` | array | `column => label`; use dot notation for relations (`department.name`) |
| `searchable` | array | Columns included in global search |
| `unsortable` | array | Columns excluded from sorting |
| `customColumns` | array | `column => Blade view`; view receives `$item` and `$value` |
| `formatters` | array | Simple string or complex `['type' => ..., 'options' => ...]`; supports chains |
| `formatterOptions` | array | Per-column options for chained formatters |
| `scope` / `scopeParams` | string / array | Local Eloquent scope name and ordered args |
| `defaultSortField` / `defaultSortDirection` | string | Initial sort; supports relation dot notation |
| `search` | string | Initial global search (mount only, session-persisted) |
| `perPage` | int\|'all' | Initial rows per page; custom values are added to the selector |
| `rowKey` | string | Stable row identifier for selection; defaults to model key or `id` |
| `theme` | array | Per-component class overrides appended to native classes |
| `excludeColumns` | array | Export-only exact excludes (dot notation; merged with config/defaults) |
| `exportRowConditions` / `exportRowStyles` | array | Export-only conditional row highlighting |
| `features` | array | Per-table toggles: `advanced_filter`, `date_range`, `custom_export` |
| `responsive-mode` | string | `scroll` (default) or `cards`; cards apply below 640px |

## Basic Usage

```php
// Livewire component render()
return view('livewire.users-table', [
    'model' => User::class,
    'columns' => [
        'id' => 'ID',
        'name' => 'Name',
        'email' => 'Email',
        'department.name' => 'Department',
        'created_at' => 'Joined',
        'actions' => 'Actions',
    ],
    'searchable' => ['name', 'email', 'department.name'],
    'unsortable' => ['actions'],
    'customColumns' => ['actions' => 'components.table.user-actions'],
    'scope' => 'active',
    'defaultSortField' => 'created_at',
    'defaultSortDirection' => 'desc',
]);
```

```blade
<livewire:livewire-datatable
    :model="$model"
    :columns="$columns"
    :searchable="$searchable"
    :unsortable="$unsortable"
    :custom-columns="$customColumns"
    :formatters="['created_at' => 'datetime']"
    :per-page="25" />
```

- Relations in columns/search/filter/export rely on eager-loaded relations (`protected $with = ['department'];`).
- Custom cell templates can dispatch events; refresh the table by dispatching `reset-table` (handled by `resetTable()`).
- Disable features per table with `:features="['advanced_filter' => false, 'date_range' => false, 'custom_export' => false]"`.

## Formatters

```php
'formatters' => [
    'created_at' => 'datetime',
    'balance' => 'currency',
    'description' => ['type' => 'words', 'options' => ['words' => 10, 'end' => '...']],
    'label' => 'replace("_", " ") and capitalize("words")',
    'website' => ['type' => 'link', 'options' => ['route' => 'users.show', 'params' => ['id'], 'target' => '_blank']],
    'summary' => 'strip', // strip / html / plain
    'select' => 'checkbox', // enables row selection
],
```

- Available: `date`, `datetime`, `time`, `number`, `currency`, `boolean`, `uppercase`, `lowercase`, `capitalize`, `replace`, `limit`, `words`, `markdown`, `money`, `link`, `strip`/`html`/`plain`, `checkbox`.
- Chains combine left-to-right with `and`, `|`, or `->`; inline args work for `replace` and `capitalize` (`mode: first|words`).
- `link` supports `route` + `params` (numeric or associative `['user' => 'id']`), static `url`, `{column}` placeholders in `url`, `text`, `text_formatter`/`text_formats`, `target` (`_self`/`_blank`), `class`, `title`. Only relative or `http`/`https` URLs render as links; unsafe schemes render escaped plain text. Exports keep the original value.
- Null/empty values render as `-`; output is escaped unless formatter is `link` or `markdown`. Exports convert HTML values to plain text.

## Advanced Filtering

Enable globally with `'advanced_filter' => true` or per table via `features`. Session persistence is on by default (`DATATABLE_SESSION`); closing the panel (`closeFilter`) hides it without resetting the active filter. Global search and advanced filters combine with AND.

- Multiple comma-separated values in one row are OR; separate rows are AND.
- Date/datetime/timestamp columns automatically use From/To date inputs in advanced filter rows; at least one boundary is required and end must be >= start.
- Panel markup: `livewire-datatable::partials.advanced-filter` (published override at `resources/views/vendor/livewire-datatable/partials/advanced-filter.blade.php`).

Use `HasDataTableFilters` on a model for labels, relation-backed selects, and excluded filter columns:

```php
use Developerawam\LivewireDatatable\Traits\HasDataTableFilters;

class Order extends Model
{
    use HasDataTableFilters;

    protected $with = ['user'];

    public function getDataTableFilterLabels(): array
    {
        return ['user_id' => 'User', 'internal_code' => 'Code'];
    }

    public function getDataTableFilterExcludedColumns(): array
    {
        return ['internal_code'];
    }

    public function getDataTableFilterSelects(): array
    {
        return [
            'user_id' => [
                'relation' => 'user',          // must be BelongsTo matching foreign key
                'option_label' => 'name',      // column on related model
                'search_columns' => ['name', 'email'],
                'multiple' => true,
                'limit' => 15,
                'scope' => 'nameOrder',        // optional local scope on base model
                'scope_params' => [],
            ],
        ];
    }
}
```

- Select definitions must target a `BelongsTo` relation whose foreign key matches the filter column; options are validated against the related model before filtering and use exact key matching. `scope` limits options to foreign keys present in that base-model scope.
- Legacy traits `HasDataTableFilterLabels` and `HasDataTableFilterSelects` remain available, but new integrations should use `HasDataTableFilters`.

## Date Range Filter

Separate modal filter for auto-detected `date`, `datetime`, `timestamp`, and `datetimetz` columns (main table + relations).

- Config: `'date_filter' => ['enabled' => true]`; per table: `:features="['date_range' => false]"`. Independent from `advanced_filter`.
- End date must be >= start date; applying resets pagination and clears selection per config. Active exports respect the filter; filename gets `-date-filtered`.
- Markup: `livewire-datatable::partials.date-range-filter` (published override at `resources/views/vendor/livewire-datatable/partials/date-range-filter.blade.php`).

## Row Selection

Add a column and checkbox formatter (formatter only renders the input; state lives on the component):

```php
'columns' => ['select' => 'Select', 'name' => 'Name', 'email' => 'Email'],
'formatters' => ['select' => 'checkbox'],
```

Listen to the default `datatable-selection-changed` event in a parent component:

```php
use Livewire\Attributes\On;

#[On('datatable-selection-changed')]
public function handleSelection(array $selection): void
{
    // keys, allMatching, except, count, truncated, table, rowKey, context, optional rows
}
```

- Payload defaults to `keys`; set `selection.payload` to `rows` or `both` and optional `selection.columns` to include capped displayed values. In all-matching mode `rows` is empty by design; use `context` (search/filter/date) in the parent.
- Header checkbox selects the current page; banner offers **Select all N matching** (model sources only) plus **Clear**. Unchecked rows in all-matching mode are sent as `except` keys instead of enumerating all keys.
- `selection.dispatch` `manual` requires clicking Apply selection (`notifySelection()`); `change` dispatches on each change. Query changes clear selection unless `clear_on_query_change` is false.
- API sources are keys-only for the current page and cannot select all matching.

## Exporting Data

Excel and PDF exports respect active search, advanced filters, and date range filters.

- Custom export modal: column selection grouped by table/relations, Select/Deselect All, Excel/PDF type, PDF paper size (`A4`, `Letter`, `Legal`) and orientation (`Portrait`, `Landscape`). Toggle with `export.features.custom_export` or per-table `features.custom_export`.
- Public action: `export(string $type, ?array $selectedColumns = null, ?string $paperSize = null, ?string $orientation = null)`; modal actions include `showCustomExportPanel()`, `toggleCustomExportColumn()`, `selectAllExportColumns()`, `deselectAllExportColumns()`, `customExport()`, `closeCustomExport()`.
- PDF exports are capped at `export.max_pdf_rows` (5,000 by default; `DATATABLE_PDF_MAX_ROWS`). Oversized PDF attempts raise validation error on `pdfExport`; filter results or change the limit.
- Exclude rules apply to export only: always-excluded exact keys `id`, `updated_at`, `deleted_at`, `password`, `remember_token`; plus `export.exclude_columns` + mount `excludeColumns` (exact, dot notation); plus `export.exclude_patterns` (default `['*_id']`, `Str::is()` wildcards). Checkbox columns are excluded; action columns are excluded automatically.
- Row highlighting uses raw row values before formatters and applies to Excel/PDF only. Conditions support named groups or a flat `['match' => 'any'|'all', 'rules' => [...]]`; first matching group wins. Operators: `=`, `!=`, `>`, `>=`, `<`, `<=`, `contains`, `not_contains`, `starts_with`, `ends_with`, `in`, `not_in`, `between`, `not_between`, `empty`, `not_empty`, `null`, `not_null`. Styles accept hex backgrounds like `['danger' => ['background' => '#FFC7CE']]` or flat `['background' => '#FFC7CE']`.
- Custom export modal markup: `livewire-datatable::partials.custom-export`.

## API Data Source

```php
'apiConfig' => [
    'url' => url('/api/todos'),
    'method' => 'GET',
    'headers' => ['Accept' => 'application/json'],
    'query_params' => ['status' => 'active'],
    'response_key' => 'data', // optional nested response path
    'data_key' => 'data',
    'total_key' => 'total',
    'search_param' => 'search',
    'sort_param' => 'sort',
    'sort_direction_param' => 'direction',
    'per_page_param' => 'per_page',
    'page_param' => 'page',
    'current_page_param' => 'current_page',
],
```

Expected response contains `data`, `total`, `per_page`, `current_page` (plus optional pagination metadata). Non-successful responses throw `RuntimeException`. API sources do not support model-level `scope`, advanced-filter column introspection, or select-all-matching; formatters and exports still work.

## Native CSS & Theming

- One native Blade layout, semantic `lwd-*` classes, light/dark palettes, responsive layout; no Tailwind/Bootstrap required. Dark mode activates under a `.dark` ancestor.
- Import `resources/css/livewire-datatable.css`; override CSS variables on `.lwd-wrapper` (`--lwd-accent`, `--lwd-border`, `--lwd-background`, `--lwd-foreground`, `--lwd-muted`, `--lwd-muted-background`, `--lwd-accent-foreground`, `--lwd-danger`).
- `theme` overrides append framework/custom classes; per-column keys like `td_id`, `td_status` work. Every element exposes `data-class="..."` for debugging; rendered class is `lwd-{key}` + configured value.
- Responsive mode `cards` turns rows into labeled cards below 640px; set globally with `responsive.mode` or per table with `responsive-mode="cards"`.

## Testing

Package dev/test setup uses Pest 4 (`composer test`, `composer test-coverage` with >=80% minimum). Since `DataTable` is `#[Lazy]`, use `Livewire::withoutLazyLoading()` before `Livewire::test(...)` so tests render the real component instead of the placeholder.

## Best Practices

- Eager load relations used in columns, search, filters, and exports (`protected $with = [...]`) so relation paths resolve and queries stay efficient.
- Always import the native stylesheet and rebuild Vite assets; don't add Tailwind/Bootstrap template config or `DATATABLE_TEMPLATE` in v3.
- Publish config before customizing; keep only intentional `theme` class overrides because defaults are native/empty.
- Prefer `HasDataTableFilters` for new filter integrations; validate all select definitions (BelongsTo FK match, option_label, search_columns, limit, scope, scope_params).
- Leave `DATATABLE_SCHEMA_CACHE_TTL=3600` in production and set `0` in local development; clear schema cache after migrations that change columns.
- For large exports, use Excel (`chunk_size`) or filter PDF results below `max_pdf_rows`; never rely on unbounded PDF exports.
- Never use unsafe link schemes; only relative/`http`/`https` URLs are rendered as links.
- Clear config/view caches after publishing config or views: `php artisan optimize:clear`.
