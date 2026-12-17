<?php

namespace Developerawam\LivewireDatatable\Traits;

trait HasDataTableFilters
{
    /**
     * Return custom labels keyed by column name or relation path.
     *
     * @return array<string, string>
     */
    public function getDataTableFilterLabels(): array
    {
        return [];
    }

    /**
     * Return relation-backed select definitions keyed by the model foreign key.
     *
     * @return array<string, array{
     *     relation: string,
     *     option_label: string,
     *     search_columns?: array<int, string>,
     *     multiple?: bool,
     *     label?: string,
     *     limit?: int,
     *     scope?: string,
     *     scope_params?: array<int, mixed>
     * }>
     */
    public function getDataTableFilterSelects(): array
    {
        return [];
    }

    /**
     * Return columns excluded from the advanced filter selector.
     *
     * @return array<int, string>
     */
    public function getDataTableFilterExcludedColumns(): array
    {
        return [];
    }
}
