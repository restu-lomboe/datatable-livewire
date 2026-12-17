<?php

namespace Developerawam\LivewireDatatable\Traits;

trait HasDataTableFilterSelects
{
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
}
