<?php

namespace Developerawam\LivewireDatatable\Tests\Fixtures\Models;

use Developerawam\LivewireDatatable\Traits\HasDataTableFilterLabels;

class LabelsOnlyPost extends Post
{
    use HasDataTableFilterLabels;

    protected $table = 'posts';
}
