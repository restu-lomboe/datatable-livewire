<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Category;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\User;
use Developerawam\LivewireDatatable\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

function createUser(array $attributes = []): User
{
    $token = Str::random(10);

    return User::create(array_merge([
        'name' => 'User '.$token,
        'email' => $token.'@example.test',
        'password' => bcrypt('password'),
        'status' => 'active',
        'is_active' => true,
        'balance' => 0,
    ], $attributes));
}

function createCategory(array $attributes = []): Category
{
    return Category::create(array_merge([
        'name' => 'Category '.Str::random(6),
    ], $attributes));
}

function createPost(User $user, array $attributes = []): Post
{
    return Post::create(array_merge([
        'user_id' => $user->id,
        'title' => 'Post '.Str::random(6),
        'body' => 'Body text',
        'status' => 'draft',
        'views' => 0,
        'price' => 0,
        'is_featured' => false,
    ], $attributes));
}

function lwTest(string $component, array $params = []): Testable
{
    Livewire::withoutLazyLoading();

    return Livewire::test($component, $params);
}

function formatterTable(array $formatters, array $formatterOptions = [], array $columns = []): DataTable
{
    $table = new DataTable;
    $table->model = Post::class;
    $table->columns = $columns ?: ['id' => 'ID', 'title' => 'Title'];
    $table->formatters = $formatters;
    $table->formatterOptions = $formatterOptions;
    $table->rowKey = 'id';

    return $table;
}
