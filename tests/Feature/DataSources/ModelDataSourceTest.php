<?php

use Developerawam\LivewireDatatable\DataSources\ModelDataSource;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\EagerPost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\User;
use Illuminate\Pagination\Paginator;

it('paginates model records with default pagination', function () {
    $user = createUser();
    foreach (range(1, 12) as $i) {
        createPost($user, ['title' => sprintf('Post %02d', $i)]);
    }

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['id', 'title'], 5, 'id', 'asc');

    $page = $dataSource->getData(['page' => 2]);

    expect($page->total())->toBe(12)
        ->and($page->perPage())->toBe(5)
        ->and($page->currentPage())->toBe(2)
        ->and($page->items())->toHaveCount(5);
});

it('applies the default sort field when no sort field is given', function () {
    $user = createUser();
    createPost($user, ['title' => 'B post']);
    createPost($user, ['title' => 'A post']);
    createPost($user, ['title' => 'C post']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['id', 'title'], 10, 'title', 'asc');

    $titles = collect($dataSource->getData([])->items())->pluck('title')->all();

    expect($titles)->toBe(['A post', 'B post', 'C post']);
});

it('lets an explicit sort override the default sort', function () {
    $user = createUser();
    createPost($user, ['title' => 'A post']);
    createPost($user, ['title' => 'B post']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['id', 'title'], 10, 'title', 'asc');

    $titles = collect($dataSource->getData([
        'sort_field' => 'title',
        'sort_direction' => 'desc',
    ])->items())->pluck('title')->all();

    expect($titles)->toBe(['B post', 'A post']);
});

it('falls back to the default sort when the requested field is not sortable', function () {
    $user = createUser();
    createPost($user, ['title' => 'B post']);
    createPost($user, ['title' => 'A post']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['title'], 10, 'title', 'asc');

    $titles = collect($dataSource->getData([
        'sort_field' => 'body',
        'sort_direction' => 'desc',
    ])->items())->pluck('title')->all();

    expect($titles)->toBe(['A post', 'B post']);
});

it('sorts relation columns with belongs-to joins and supports relation default sorts', function () {
    $zoe = createUser(['name' => 'Zoe']);
    $amy = createUser(['name' => 'Amy']);
    createPost($zoe, ['title' => 'From Zoe']);
    createPost($amy, ['title' => 'From Amy']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['id', 'user.name'], 10, 'user.name', 'asc');

    $titles = collect($dataSource->getData(['sort_field' => 'user.name', 'sort_direction' => 'asc'])->items())
        ->pluck('title')
        ->all();

    expect($titles)->toBe(['From Amy', 'From Zoe']);
});

it('avoids duplicate joins when the same relation sort is applied twice', function () {
    $user = createUser(['name' => 'Amy']);
    createPost($user, ['title' => 'One']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['user.name'], 10);
    $query = Post::query();
    $dataSource->applySortToQuery($query, 'user.name', 'asc');
    $dataSource->applySortToQuery($query, 'user.name', 'desc');

    expect($query->getQuery()->joins)->toHaveCount(1)
        ->and($query->getQuery()->distinct)->toBeTrue();
});

it('sorts has-many relation columns using the relation join', function () {
    $user = createUser(['name' => 'Amy']);
    createPost($user, ['title' => 'A']);
    createPost($user, ['title' => 'B']);

    $dataSource = new ModelDataSource(User::class, null, [], [], ['posts.title'], 10, 'posts.title', 'asc');

    $users = $dataSource->getData(['sort_field' => 'posts.title', 'sort_direction' => 'asc']);

    expect($users->first()->name)->toBe('Amy');
    expect($users->total())->toBeGreaterThan(0);
});

it('falls back to a plain order by when a relation method does not exist', function () {
    $user = createUser();
    createPost($user, ['title' => 'One']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['missing.column'], 10);

    $query = Post::query();
    $dataSource->applySortToQuery($query, 'missing.column', 'asc');

    expect($query->toSql())->toContain('order by "missing"."column" asc');
});

it('sorts the no column by the model primary key', function () {
    $user = createUser();
    $first = createPost($user, ['title' => 'First']);
    $second = createPost($user, ['title' => 'Second']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['no'], 10, 'no', 'desc');

    $ids = collect($dataSource->getData(['sort_field' => 'no', 'sort_direction' => 'desc'])->items())
        ->pluck('id')
        ->all();

    expect($ids)->toBe([$second->id, $first->id]);
});

it('handles the all per page option with and without a safety cap', function () {
    $user = createUser();
    foreach (range(1, 4) as $i) {
        createPost($user, ['title' => 'Post '.$i]);
    }

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['id'], 10);

    $all = $dataSource->getData(['per_page' => 'all']);
    expect($all->total())->toBe(4)
        ->and($all->count())->toBe(4);

    config()->set('livewire-datatable.max_all_records', 2);
    $capped = $dataSource->getData(['per_page' => -1]);
    expect($capped->total())->toBe(4)
        ->and($capped->count())->toBe(2);
});

it('supports simple pagination for normal and all per page queries', function () {
    $user = createUser();
    foreach (range(1, 6) as $i) {
        createPost($user, ['title' => sprintf('Post %02d', $i)]);
    }

    config()->set('livewire-datatable.default_pagination', 'simplePaginate');

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['id'], 2, 'id', 'asc');

    $simple = $dataSource->getData(['page' => 2]);
    expect($simple)->toBeInstanceOf(Paginator::class)
        ->and($simple->total)->toBe(6)
        ->and($simple->items())->toHaveCount(2);

    $all = $dataSource->getData(['per_page' => 'all']);
    expect($all)->toBeInstanceOf(Paginator::class)
        ->and($all->total)->toBe(6)
        ->and($all->items())->toHaveCount(6);
});

it('applies model scopes with and without scope parameters', function () {
    $user = createUser();
    createPost($user, ['title' => 'Published', 'status' => 'published', 'published_at' => now()]);
    createPost($user, ['title' => 'Draft', 'status' => 'draft', 'published_at' => null]);

    $published = new ModelDataSource(Post::class, 'published', [], [], ['id'], 10);
    expect($published->getData()->pluck('title')->all())->toBe(['Published']);

    $withStatus = new ModelDataSource(Post::class, 'withStatus', ['draft'], [], ['id'], 10);
    expect($withStatus->getData()->pluck('title')->all())->toBe(['Draft']);
});

it('searches regular, relation, and nested relation columns while escaping wildcards', function () {
    $parent = createCategory(['name' => 'Parent Category']);
    $child = createCategory(['name' => 'Child 100%', 'parent_id' => $parent->id]);
    $amy = createUser(['name' => 'Amy']);
    $zoe = createUser(['name' => 'Zoe']);
    createPost($amy, ['title' => 'Alpha_One', 'category_id' => $child->id]);
    createPost($zoe, ['title' => 'Beta', 'category_id' => $child->id]);

    $byTitle = new ModelDataSource(Post::class, null, [], ['title'], ['id'], 10);
    expect($byTitle->getData(['search' => 'Alpha'])->pluck('title')->all())->toBe(['Alpha_One']);
    expect($byTitle->getData(['search' => 'Nope'])->pluck('title')->all())->toBe([]);

    $byRelation = new ModelDataSource(Post::class, null, [], ['user.name'], ['id'], 10);
    expect($byRelation->getData(['search' => 'Amy'])->pluck('title')->all())->toBe(['Alpha_One']);

    $byNested = new ModelDataSource(EagerPost::class, null, [], ['category.parent.name'], ['id'], 10);
    expect($byNested->getData(['search' => 'Parent'])->pluck('title')->all())->toBe(['Alpha_One', 'Beta']);
});

it('ignores search when no searchable columns are configured', function () {
    $user = createUser();
    createPost($user, ['title' => 'One']);

    $dataSource = new ModelDataSource(Post::class, null, [], [], ['id'], 10);
    $result = $dataSource->getData(['search' => 'anything']);

    expect($result->total())->toBe(1);
});

it('provides standalone search and sort helpers', function () {
    $user = createUser(['name' => 'Amy']);
    createPost($user, ['title' => 'Zebra']);
    createPost($user, ['title' => 'Alpha']);

    $searchable = new ModelDataSource(Post::class, null, [], ['title'], ['title'], 10);
    expect($searchable->search('Zeb')->pluck('title')->all())->toBe(['Zebra']);

    $sorted = $searchable->sort('title', 'asc');
    expect($sorted->pluck('title')->all())->toBe(['Alpha', 'Zebra']);

    $scoped = new ModelDataSource(Post::class, 'published', [], ['title'], ['title'], 10);
    expect($scoped->search('Alpha')->pluck('title')->all())->toBe([]);
    expect($scoped->sort('title', 'asc')->pluck('title')->all())->toBe([]);
});

it('can be created with the static make factory', function () {
    $dataSource = ModelDataSource::make(Post::class, 'published', ['title'], ['title'], 25, 'title', 'desc');

    expect($dataSource)->toBeInstanceOf(ModelDataSource::class);
});
