<?php

namespace Developerawam\LivewireDatatable\Tests\Fixtures\Models;

use Developerawam\LivewireDatatable\Traits\HasDataTableFilters;

class TraitPost extends Post
{
    use HasDataTableFilters;

    protected $table = 'posts';
}
