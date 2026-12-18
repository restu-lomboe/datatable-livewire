<?php

namespace Developerawam\LivewireDatatable\Tests\Fixtures\Models;

use Developerawam\LivewireDatatable\Traits\HasDataTableFilterSelects;

class SelectsOnlyPost extends Post
{
    use HasDataTableFilterSelects;

    protected $table = 'posts';
}
