<?php

namespace Developerawam\LivewireDatatable\Traits;

use Barryvdh\DomPDF\Facade\Pdf;
use Developerawam\LivewireDatatable\Exports\DataTableExport;
use Developerawam\LivewireDatatable\Exports\DataTableQueryExport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

trait WithExport
{
    public function bootWithExport(): void
    {
        $this->enableExport = config('livewire-datatable.export.enabled', true);
        $this->exportTypes = config('livewire-datatable.export.types', ['excel', 'pdf']);
    }

    public function export(string $type, ?array $selectedColumns = null, ?string $paperSize = null, ?string $orientation = null)
    {
        $this->resetValidation('pdfExport');
        $this->ensureDataSourceInitialized();

        $columns = $selectedColumns ?? $this->columns;

        // Apply export excludes (only for export — table display unaffected)
        // Merge: defaultExact + config exclude_columns + config exclude_patterns (*_id) + mount excludeColumns
        if (method_exists($this, 'isExcludedFromExport')) {
            $columns = collect($columns)
                ->reject(fn ($label, $key) => $this->isExcludedFromExport($key))
                ->toArray();
        }

        // Build filename
        $filename = Str::slug(class_basename($this->model ?? 'DataTable'));
        if ($this->filterDataSearch && $this->isFeatureEnabled('advanced_filter')) {
            $filename .= '-filtered';
        }
        if ($this->dateFilterEnabled && $this->isFeatureEnabled('date_range')) {
            $filename .= '-date-filtered';
        }
        if (! empty($this->search)) {
            $filename .= '-search-'.Str::slug($this->search);
        }
        if ($selectedColumns) {
            $filename .= '-custom';
        }
        $filename .= '-'.now()->format('Y-m-d-H-i-s');

        // Model source: use unified filtered query (memory-safe via cursor/query)
        if ($this->model) {
            /** @var Builder $query */
            $query = $this->buildFilteredQuery();

            return match ($type) {
                'excel' => $this->exportToExcelQuery($query, $filename, $columns),
                'pdf' => $this->exportToPdfQuery($query, $filename, $columns, $paperSize, $orientation),
                default => throw new \InvalidArgumentException("Export type '{$type}' not supported"),
            };
        }

        // API source: request only enough rows to detect an oversized PDF export.
        $params = [
            'search' => $this->search,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
            'per_page' => 'all',
        ];

        if ($type === 'pdf') {
            $params['per_page'] = $this->pdfRowLimit() + 1;
        }

        $paginator = $this->dataSource->getData($params);
        $data = $paginator->items();

        if ($type === 'pdf') {
            $total = method_exists($paginator, 'total')
                ? $paginator->total()
                : ($paginator->total ?? count($data));

            $this->ensurePdfRowLimit(max((int) $total, count($data)));
        }

        return match ($type) {
            'excel' => $this->exportToExcel(collect($data), $filename, $columns),
            'pdf' => $this->exportToPdf(collect($data), $filename, $columns, $paperSize, $orientation),
            default => throw new \InvalidArgumentException("Export type '{$type}' not supported"),
        };
    }

    protected function exportToExcel(Collection $data, string $filename, array $columns)
    {
        return Excel::download(
            new DataTableExport(
                $data,
                $columns,
                $this->formatters,
                $this->formatterOptions,
                $this->exportRowConditions ?? [],
                $this->exportRowStyles ?? []
            ),
            $filename.'.xlsx'
        );
    }

    protected function exportToExcelQuery(Builder $query, string $filename, array $columns)
    {
        // Large export tuning: allow 100k+ rows via chunk (configurable)
        $chunkSize = (int) config('livewire-datatable.export.chunk_size', 1000);
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        @ini_set('max_execution_time', '600');

        // Ensure stable ordering for chunked cursor (already in buildFilteredQuery)
        return Excel::download(
            new DataTableQueryExport(
                $query,
                $columns,
                $this->formatters,
                $this->formatterOptions,
                $chunkSize,
                $this->exportRowConditions ?? [],
                $this->exportRowStyles ?? []
            ),
            $filename.'.xlsx'
        );
    }

    protected function exportToPdf(Collection $data, string $filename, array $columns, ?string $paperSize = null, ?string $orientation = null)
    {
        $html = view('livewire-datatable::exports.pdf', [
            'data' => $data,
            'columns' => $columns,
            'formatters' => $this->formatters,
            'formatterOptions' => $this->formatterOptions,
            'rowConditions' => $this->exportRowConditions ?? [],
            'rowStyles' => $this->exportRowStyles ?? [],
        ])->render();

        return response()->streamDownload(function () use ($html, $paperSize, $orientation) {
            $pdf = Pdf::loadHtml($html);
            $pdf->setPaper(
                $paperSize ?? config('livewire-datatable.export.paper_size', 'a4'),
                $orientation ?? config('livewire-datatable.export.orientation', 'portrait')
            );
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'isFontSubsettingEnabled' => true,
                'defaultFont' => 'serif',
                'dpi' => 96,
            ]);
            echo $pdf->output();
        }, $filename.'.pdf');
    }

    protected function exportToPdfQuery(Builder $query, string $filename, array $columns, ?string $paperSize = null, ?string $orientation = null)
    {
        // DomPDF needs the complete document in memory, so reject oversized results first.
        $this->ensurePdfRowLimit((int) $query->count());

        $pdfChunkSize = (int) config('livewire-datatable.export.pdf_chunk_size', 2000);
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        @ini_set('max_execution_time', '600');

        $data = $query->lazy($pdfChunkSize);

        $html = view('livewire-datatable::exports.pdf', [
            'data' => $data,
            'columns' => $columns,
            'formatters' => $this->formatters,
            'formatterOptions' => $this->formatterOptions,
            'rowConditions' => $this->exportRowConditions ?? [],
            'rowStyles' => $this->exportRowStyles ?? [],
        ])->render();

        return response()->streamDownload(function () use ($html, $paperSize, $orientation) {
            $pdf = Pdf::loadHtml($html);
            $pdf->setPaper(
                $paperSize ?? config('livewire-datatable.export.paper_size', 'a4'),
                $orientation ?? config('livewire-datatable.export.orientation', 'portrait')
            );
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'isFontSubsettingEnabled' => true,
                'defaultFont' => 'serif',
                'dpi' => 96,
            ]);
            echo $pdf->output();
        }, $filename.'.pdf');
    }

    protected function pdfRowLimit(): int
    {
        return max(1, (int) config('livewire-datatable.export.max_pdf_rows', 5000));
    }

    protected function ensurePdfRowLimit(int $rowCount): void
    {
        $maxRows = $this->pdfRowLimit();

        if ($rowCount > $maxRows) {
            throw ValidationException::withMessages([
                'pdfExport' => 'PDF export is limited to '.number_format($maxRows).' rows. Apply filters to reduce the results.',
            ]);
        }
    }
}
