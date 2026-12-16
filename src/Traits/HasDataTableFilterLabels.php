<?php

namespace Developerawam\LivewireDatatable\Traits;

trait HasDataTableFilterLabels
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
}
