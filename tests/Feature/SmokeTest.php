<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\User;

it('renders a datatable for a model', function () {
    $user = User::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.test',
        'password' => bcrypt('secret'),
    ]);

    Post::create([
        'user_id' => $user->id,
        'title' => 'Hello World',
        'body' => 'Body text',
    ]);

    lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
        'searchable' => ['title'],
    ])
        ->assertStatus(200)
        ->assertSee('Title')
        ->assertSee('Hello World');
});
