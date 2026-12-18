<?php

namespace Developerawam\LivewireDatatable\Tests\Fixtures\Models;

class FilterablePost extends Post
{
    protected $table = 'posts';

    /** @var mixed */
    public static $filterLabels = [];

    /** @var mixed */
    public static $filterSelects = [];

    /** @var mixed */
    public static $excludedColumns = [];

    public static function resetFilterMeta(): void
    {
        static::$filterLabels = [];
        static::$filterSelects = [];
        static::$excludedColumns = [];
    }

    public function getDataTableFilterLabels()
    {
        return static::$filterLabels;
    }

    public function getDataTableFilterSelects()
    {
        return static::$filterSelects;
    }

    public function getDataTableFilterExcludedColumns()
    {
        return static::$excludedColumns;
    }
}
