<?php

namespace Developerawam\LivewireDatatable\Tests\Fixtures\Models;

class EagerPost extends Post
{
    protected $table = 'posts';

    protected $with = ['category.parent', 'user'];
}
