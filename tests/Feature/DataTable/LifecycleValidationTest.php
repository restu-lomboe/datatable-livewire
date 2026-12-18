<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Illuminate\Support\Facades\Cache;

function lifecycleParams(array $overrides = []): array
{
    return array_merge([
        'model' => Post::class,
        'columns' => [
            'id' => 'ID',
            'title' => 'Title',
            'status' => 'Status',
        ],
        'searchable' => ['title'],
    ], $overrides);
}

it('validates mount arguments', function () {
    expect(fn () => (new DataTable)->mount())
        ->toThrow(InvalidArgumentException::class, 'Either model or apiConfig must be provided');

    expect(fn () => (new DataTable)->mount(model: 'MissingModelClass'))
        ->toThrow(InvalidArgumentException::class, 'Model class [MissingModelClass] does not exist.');

    expect(fn () => (new DataTable)->mount(model: stdClass::class))
        ->toThrow(InvalidArgumentException::class, 'must be an Eloquent Model');

    expect(fn () => (new DataTable)->mount(model: Post::class, scope: 'missingScope'))
        ->toThrow(InvalidArgumentException::class, 'Scope [missingScope] does not exist');

    expect(fn () => (new DataTable)->mount(model: Post::class, responsiveMode: 'grid'))
        ->toThrow(InvalidArgumentException::class, 'The responsive mode must be either "scroll" or "cards".');
});

it('applies responsive mode, theme, debounce and feature configuration', function () {
    config()->set('livewire-datatable.responsive.mode', 'cards');
    config()->set('livewire-datatable.search_debounce', 500);
    config()->set('livewire-datatable.theme.wrapper', 'custom-wrapper');
    config()->set('livewire-datatable.export.features.custom_export', false);

    $component = lwTest(DataTable::class, lifecycleParams([
        'theme' => ['table' => 'custom-table'],
    ]));

    expect($component->get('responsiveMode'))->toBe('cards')
        ->and($component->instance()->searchDebounce())->toBe(500)
        ->and($component->instance()->getClass('wrapper'))->toBe('lwd-wrapper custom-wrapper')
        ->and($component->instance()->getClass('table'))->toBe('lwd-table custom-table')
        ->and($component->instance()->getClass('missing'))->toBe('lwd-missing')
        ->and($component->get('features')['custom_export'])->toBeFalse();

    config()->set('livewire-datatable.responsive.mode', 'scroll');
    config()->set('livewire-datatable.search_debounce', 0);

    expect(lwTest(DataTable::class, lifecycleParams(['responsiveMode' => 'cards']))->get('responsiveMode'))->toBe('cards')
        ->and(lwTest(DataTable::class, lifecycleParams())->instance()->searchDebounce())->toBe(0);
});

it('normalizes per page values and page options', function () {
    $component = lwTest(DataTable::class, lifecycleParams(['perPage' => ' 25 ']));
    expect($component->get('perPage'))->toBe(25)
        ->and($component->get('pageOptions'))->toContain(25);

    expect(lwTest(DataTable::class, lifecycleParams(['perPage' => 'all']))->get('perPage'))->toBe('all')
        ->and(lwTest(DataTable::class, lifecycleParams(['perPage' => -1]))->get('perPage'))->toBe('all')
        ->and(lwTest(DataTable::class, lifecycleParams(['perPage' => '-1']))->get('perPage'))->toBe('all');

    // Invalid per page falls back to configured default.
    config()->set('livewire-datatable.per_page', 25);
    expect(lwTest(DataTable::class, lifecycleParams(['perPage' => 'bad']))->get('perPage'))->toBe(25);

    // 'all' default when invalid per page is passed.
    config()->set('livewire-datatable.per_page', 'all');
    expect(lwTest(DataTable::class, lifecycleParams(['perPage' => 'bad']))->get('perPage'))->toBe('all');

    // Invalid configured default finally falls back to 10.
    config()->set('livewire-datatable.per_page', 'invalid');
    config()->set('livewire-datatable.per_page_options', []);
    $fallback = lwTest(DataTable::class, lifecycleParams(['perPage' => null]));

    expect($fallback->get('perPage'))->toBe(10)
        ->and($fallback->get('pageOptions'))->toBe([10, 25, 50, 100]);

    // A per page value not in config options is prepended.
    config()->set('livewire-datatable.per_page', 10);
    config()->set('livewire-datatable.per_page_options', [10, 25]);
    expect(lwTest(DataTable::class, lifecycleParams(['perPage' => 7]))->get('pageOptions'))->toBe([7, 10, 25]);

    config()->set('livewire-datatable.per_page_options', [10, 25]);
    expect(lwTest(DataTable::class, lifecycleParams(['perPage' => 'all']))->get('pageOptions'))->toBe([10, 25, 'all']);
});

it('re-validates locked state on boot and hydrate', function () {
    $table = new DataTable;
    $table->model = null;
    $table->boot();

    $invalidClass = new DataTable;
    $invalidClass->model = 'MissingModelClass';
    expect(fn () => $invalidClass->boot())->toThrow(InvalidArgumentException::class, 'does not exist');

    $notModel = new DataTable;
    $notModel->model = stdClass::class;
    expect(fn () => $notModel->hydrate())->toThrow(InvalidArgumentException::class, 'must be an Eloquent Model');

    $invalidScope = new DataTable;
    $invalidScope->model = Post::class;
    $invalidScope->scope = 'missingScope';
    expect(fn () => $invalidScope->hydrate())->toThrow(InvalidArgumentException::class, 'Scope [missingScope] does not exist');

    $valid = new DataTable;
    $valid->model = Post::class;
    $valid->scope = 'published';
    $valid->hydrate();
    $valid->boot();

    expect(true)->toBeTrue();
});

it('handles search, per page, page and sort lifecycle hooks', function () {
    $user = createUser();
    createPost($user, ['title' => 'Alpha']);
    createPost($user, ['title' => 'Beta']);

    $component = lwTest(DataTable::class, lifecycleParams(['perPage' => 1]))
        ->set('page', 2);
    expect($component->get('page'))->toBe(2);

    $component->set('perPage', 25);
    expect($component->get('page'))->toBe(1);

    $component->set('page', 2);
    $component->call('resetTable');
    expect($component->get('page'))->toBe(1);

    $component->call('sortBy', 'title')
        ->assertSet('sortField', 'title')
        ->assertSet('sortDirection', 'asc');
    $component->call('sortBy', 'title')
        ->assertSet('sortDirection', 'desc');
    $component->call('sortBy', 'status')
        ->assertSet('sortField', 'status')
        ->assertSet('sortDirection', 'asc');

    $component->set('page', 2)
        ->set('search', 'Alpha');
    expect($component->get('page'))->toBe(1);

    $component->set('page', 2);
    $component->instance()->updatingSearch();
    expect($component->get('page'))->toBe(1);

    $component->set('page', 2);
    $component->instance()->updatingPerPage();
    expect($component->get('page'))->toBe(1);

    $component->instance()->updatingPage(5);
    expect($component->get('page'))->toBe(5);
});

it('stores search session on search updates when enabled', function () {
    $columns = lifecycleParams()['columns'];
    $searchKey = 'livewire-datatable:filter:'.md5(Post::class.'|'.json_encode($columns).'|').':search';

    lwTest(DataTable::class, lifecycleParams())->set('search', 'Remember me');

    expect(session()->get($searchKey))->toBe('Remember me');
});

it('builds filter session keys for models, api configs and fallbacks', function () {
    $table = new DataTable;
    $table->columns = ['id' => 'ID'];
    $method = new ReflectionMethod($table, 'getFilterSessionKey');

    $table->model = Post::class;
    expect($method->invoke($table))->toBe('livewire-datatable:filter:'.md5(Post::class.'|'.json_encode(['id' => 'ID']).'|'));

    $table->model = null;
    $table->apiConfig = ['url' => 'https://api.test/users'];
    expect($method->invoke($table))->toBe('livewire-datatable:filter:'.md5('https://api.test/users|'.json_encode(['id' => 'ID']).'|'));

    $table->apiConfig = null;
    expect($method->invoke($table))->toBe('livewire-datatable:filter:'.md5('datatable|'.json_encode(['id' => 'ID']).'|'));

    // Scope is part of the key.
    $table->model = Post::class;
    $table->scope = 'published';
    expect($method->invoke($table))->toContain(':filter:');
});

it('caches schema lookups with ttl handling and clearing', function () {
    $table = new DataTable;
    $table->model = Post::class;

    $listing = new ReflectionMethod($table, 'cachedColumnListing');
    $type = new ReflectionMethod($table, 'cachedColumnType');

    config()->set('livewire-datatable.schema_cache_ttl', 0);
    expect($listing->invoke($table, 'posts'))->toContain('title')
        ->and($type->invoke($table, 'posts', 'title'))->toBe('varchar');

    config()->set('livewire-datatable.schema_cache_ttl', 60);
    expect($type->invoke($table, 'posts', 'status'))->toBe('varchar');

    DataTable::clearSchemaCache('posts');
    DataTable::clearSchemaCache();

    expect(true)->toBeTrue();
});

it('falls back to schema queries when cache fails', function () {
    $table = new DataTable;
    $table->model = Post::class;

    config()->set('livewire-datatable.schema_cache_ttl', 60);
    Cache::shouldReceive('remember')->andThrow(new RuntimeException('cache unavailable'));

    $type = new ReflectionMethod($table, 'cachedColumnType');

    expect($type->invoke($table, 'posts', 'title'))->toBe('varchar');
});

it('parses and applies date search conditions', function () {
    $user = createUser();
    createPost($user, ['title' => 'August', 'published_at' => '2026-08-15 09:00:00']);
    createPost($user, ['title' => 'July', 'published_at' => '2026-07-10 09:00:00']);

    $table = lwTest(DataTable::class, lifecycleParams())->instance();

    $tryParse = new ReflectionMethod($table, 'tryParseDate');
    expect($tryParse->invoke($table, '2026-08-01'))->toBe('2026-08-01')
        ->and($tryParse->invoke($table, '01/02/2026'))->toBe('2026-01-02')
        ->and($tryParse->invoke($table, 'Aug 2026'))->toBe('2026-08-01')
        ->and($tryParse->invoke($table, 'abc'))->toBeNull()
        ->and($tryParse->invoke($table, '2026'))->toBeNull()
        ->and($tryParse->invoke($table, 'abcdef'))->toBeNull()
        ->and($tryParse->invoke($table, '2026-13-99'))->toBeNull();

    $apply = new ReflectionMethod($table, 'applyDateSearchCondition');

    $monthQuery = Post::query();
    $apply->invoke($table, $monthQuery, 'published_at', 'Aug 2026');
    expect($monthQuery->pluck('title')->all())->toBe(['August']);

    $numericMonthQuery = Post::query();
    $apply->invoke($table, $numericMonthQuery, 'published_at', '2026-07');
    expect($numericMonthQuery->pluck('title')->all())->toBe(['July']);

    $exactQuery = Post::query();
    $apply->invoke($table, $exactQuery, 'published_at', '2026-08-15');
    expect($exactQuery->pluck('title')->all())->toBe(['August']);

    $likeQuery = Post::query();
    $apply->invoke($table, $likeQuery, 'published_at', '2026');
    expect($likeQuery->count())->toBe(2);
});

it('handles advanced filter all records with cap', function () {
    $user = createUser();
    foreach (range(1, 3) as $i) {
        createPost($user, ['title' => 'Post '.$i, 'status' => 'published']);
    }

    config()->set('livewire-datatable.max_all_records', 2);

    $component = lwTest(DataTable::class, lifecycleParams([
        'perPage' => 'all',
    ]))->call('showFilter')
        ->set('filterBy', ['status'])
        ->set('query', ['published'])
        ->call('filterData');

    expect($component->get('page'))->toBe(1)
        ->and($component->html())->toContain('Post 1')
        ->and($component->html())->toContain('Post 2')
        ->and($component->html())->not->toContain('Post 3');
});

it('returns paginator total fallback for manual query with invalid total', function () {
    $user = createUser();
    createPost($user, ['title' => 'One']);
    createPost($user, ['title' => 'Two']);

    config()->set('livewire-datatable.max_all_records', 0);
    config()->set('livewire-datatable.default_pagination', 'simplePaginate');

    $component = lwTest(DataTable::class, lifecycleParams(['perPage' => 'all']))
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'created_at')
        ->set('dateFilterStart', '2000-01-01')
        ->call('applyDateFilter');

    expect($component->get('totals'))->toBe(2);
});
