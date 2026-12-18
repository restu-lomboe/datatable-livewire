<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\EagerPost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\FilterablePost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\LabelsOnlyPost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\SelectsOnlyPost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\TraitPost;

function seedFilterPosts(): array
{
    $parent = createCategory(['name' => 'Tech']);
    $child = createCategory(['name' => 'Laptops', 'parent_id' => $parent->id]);

    $amy = createUser(['name' => 'Amy', 'birth_date' => '1990-05-10']);
    $bob = createUser(['name' => 'Bob', 'birth_date' => '1995-09-20']);
    $zoe = createUser(['name' => 'Zoe', 'birth_date' => null]);

    $alpha = createPost($amy, [
        'title' => 'Alpha Guide',
        'status' => 'published',
        'views' => 100,
        'price' => 10.50,
        'published_at' => '2026-08-01 09:00:00',
        'category_id' => $child->id,
    ]);

    $beta = createPost($bob, [
        'title' => 'Beta Guide',
        'status' => 'draft',
        'views' => 200,
        'price' => 20.00,
        'published_at' => '2026-09-15 10:00:00',
        'category_id' => $child->id,
    ]);

    $gamma = createPost($zoe, [
        'title' => 'Gamma Story',
        'status' => 'published',
        'views' => 50,
        'price' => 30.00,
        'published_at' => null,
    ]);

    return compact('parent', 'child', 'amy', 'bob', 'zoe', 'alpha', 'beta', 'gamma');
}

function filterParams(array $overrides = []): array
{
    return array_merge([
        'model' => Post::class,
        'columns' => [
            'id' => 'ID',
            'title' => 'Title',
            'status' => 'Status',
            'published_at' => 'Published At',
            'user.name' => 'Author',
        ],
        'searchable' => ['title', 'user.name', 'category.parent.name'],
    ], $overrides);
}

it('opens and closes the advanced filter panel', function () {
    $component = lwTest(DataTable::class, filterParams());

    expect($component->get('filter'))->toBeFalse()
        ->and($component->get('showFiterButton'))->toBeTrue();

    $component->call('showFilter')
        ->assertSet('filter', true)
        ->assertSet('filterBy', [''])
        ->assertSet('query', ['']);

    $component->call('showFilter')
        ->assertSet('filterBy', ['']);

    $component->call('closeFilter')
        ->assertSet('filter', false);
});

it('adds and deletes filter rows and tracks the disabled add button', function () {
    $component = lwTest(DataTable::class, filterParams());

    $component->call('addFilter')
        ->assertSet('filterBy', [''])
        ->assertSet('disabledAddFilterButton', false);

    $component->call('showFilter')
        ->call('addFilter')
        ->assertCount('filterBy', 2)
        ->assertSet('disabledAddFilterButton', false);

    $component->call('deleteFilter', 0)
        ->assertCount('filterBy', 1)
        ->assertSet('disabledAddFilterButton', false);

    // Deleting an unknown index is safe.
    $component->call('deleteFilter', 99)
        ->assertCount('filterBy', 1);

    $instance = $component->instance();
    $columnCount = count($instance->filterByColumn);

    for ($i = count($instance->filterBy); $i < $columnCount; $i++) {
        $component->call('addFilter');
    }

    expect($component->get('disabledAddFilterButton'))->toBeTrue();

    $component->call('deleteFilter', 0)
        ->assertSet('disabledAddFilterButton', false);
});

it('builds filterable columns including relations and applies filter metadata', function () {
    FilterablePost::resetFilterMeta();
    FilterablePost::$filterLabels = ['title' => 'Custom Title', 'user.name' => 'Writer'];
    FilterablePost::$filterSelects = [
        'user_id' => [
            'relation' => 'user',
            'option_label' => 'name',
            'search_columns' => ['name', 'email'],
            'multiple' => true,
            'label' => 'Author Select',
        ],
    ];
    FilterablePost::$excludedColumns = ['body'];

    $component = lwTest(DataTable::class, [
        'model' => FilterablePost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title', 'user_id' => 'Author'],
    ]);

    $columns = $component->instance()->filterByColumn;

    expect($columns)
        ->toHaveKey('title', 'Custom Title')
        ->toHaveKey('user_id', 'Author Select')
        ->toHaveKey('status', 'Status')
        ->not->toHaveKey('body')
        ->not->toHaveKey('id')
        ->not->toHaveKey('created_at')
        ->not->toHaveKey('updated_at');

    FilterablePost::resetFilterMeta();
});

it('includes nested relation columns and ignores missing relation methods', function () {
    $component = lwTest(DataTable::class, [
        'model' => EagerPost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ]);

    $columns = $component->instance()->filterByColumn;

    expect($columns)
        ->toHaveKey('category.name')
        ->toHaveKey('category.parent.name')
        ->toHaveKey('user.name')
        ->not->toHaveKey('user.id')
        ->not->toHaveKey('user.created_at');
});

it('uses default filter trait methods when present', function () {
    $trait = lwTest(DataTable::class, ['model' => TraitPost::class, 'columns' => ['id' => 'ID']]);
    expect($trait->instance()->filterByColumn)->toHaveKey('title');

    $labels = lwTest(DataTable::class, ['model' => LabelsOnlyPost::class, 'columns' => ['id' => 'ID']]);
    expect($labels->instance()->filterByColumn)->toHaveKey('title');

    $selects = lwTest(DataTable::class, ['model' => SelectsOnlyPost::class, 'columns' => ['id' => 'ID']]);
    expect($selects->instance()->filterByColumn)->toHaveKey('title');
});

it('validates filter metadata from the model', function () {
    FilterablePost::resetFilterMeta();
    FilterablePost::$excludedColumns = 'body';
    $component = lwTest(DataTable::class, ['model' => FilterablePost::class, 'columns' => ['id' => 'ID']]);
    expect(fn () => $component->instance()->filterByColumn)
        ->toThrow(UnexpectedValueException::class, 'DataTable excluded filter columns must be returned as an array.');

    FilterablePost::resetFilterMeta();
    FilterablePost::$excludedColumns = [''];
    $component = lwTest(DataTable::class, ['model' => FilterablePost::class, 'columns' => ['id' => 'ID']]);
    expect(fn () => $component->instance()->filterByColumn)
        ->toThrow(UnexpectedValueException::class, 'Each excluded DataTable filter column must be a non-empty string.');

    FilterablePost::resetFilterMeta();
    FilterablePost::$filterLabels = 'bad';
    $component = lwTest(DataTable::class, ['model' => FilterablePost::class, 'columns' => ['id' => 'ID']]);
    expect(fn () => $component->instance()->filterByColumn)
        ->toThrow(UnexpectedValueException::class, 'DataTable filter labels must be returned as an array.');

    FilterablePost::resetFilterMeta();
    FilterablePost::$filterLabels = ['title' => 123];
    $component = lwTest(DataTable::class, ['model' => FilterablePost::class, 'columns' => ['id' => 'ID']]);
    expect(fn () => $component->instance()->filterByColumn)
        ->toThrow(UnexpectedValueException::class, 'DataTable filter label for [title] must be a string.');

    FilterablePost::resetFilterMeta();
    FilterablePost::$filterSelects = 'bad';
    $component = lwTest(DataTable::class, ['model' => FilterablePost::class, 'columns' => ['id' => 'ID']]);
    expect(fn () => $component->instance()->filterByColumn)
        ->toThrow(UnexpectedValueException::class, 'DataTable filter selects must be returned as an array.');

    FilterablePost::resetFilterMeta();
});

it('filters rows using or values inside a row and and across rows', function () {
    seedFilterPosts();

    $component = lwTest(DataTable::class, filterParams())
        ->call('showFilter')
        ->set('filterBy', ['title'])
        ->set('query', ['Alpha, Gamma'])
        ->call('filterData')
        ->assertSet('filterDataSearch', true)
        ->assertSee('Alpha Guide')
        ->assertSee('Gamma Story')
        ->assertDontSee('Beta Guide');

    $component->set('filterBy', ['title', 'status'])
        ->set('query', ['Guide', 'published'])
        ->call('filterData')
        ->assertSee('Alpha Guide')
        ->assertDontSee('Beta Guide')
        ->assertDontSee('Gamma Story');

    $component->set('filterBy', ['', 'title'])
        ->set('query', ['', 'Beta'])
        ->call('filterData')
        ->assertSee('Beta Guide')
        ->assertDontSee('Alpha Guide');
});

it('filters relation and nested relation columns', function () {
    seedFilterPosts();

    $component = lwTest(DataTable::class, filterParams([
        'model' => EagerPost::class,
    ]))
        ->call('showFilter')
        ->set('filterBy', ['user.name'])
        ->set('query', ['Amy'])
        ->call('filterData')
        ->assertSee('Alpha Guide')
        ->assertDontSee('Beta Guide');

    $component->set('filterBy', ['category.parent.name'])
        ->set('query', ['Tech'])
        ->call('filterData')
        ->assertSee('Alpha Guide')
        ->assertSee('Beta Guide')
        ->assertDontSee('Gamma Story');
});

it('combines global search with advanced filters', function () {
    seedFilterPosts();

    lwTest(DataTable::class, filterParams())
        ->set('search', 'Guide')
        ->call('showFilter')
        ->set('filterBy', ['status'])
        ->set('query', ['draft'])
        ->call('filterData')
        ->assertSee('Beta Guide')
        ->assertDontSee('Alpha Guide');
});

it('validates advanced filter rows', function () {
    seedFilterPosts();

    $component = lwTest(DataTable::class, filterParams())
        ->call('showFilter')
        ->set('filterBy', ['title'])
        ->set('query', [''])
        ->call('filterData')
        ->assertHasErrors(['query.0']);

    $component->set('filterBy', [''])
        ->set('query', ['value'])
        ->call('filterData')
        ->assertHasErrors(['filterBy.0']);

    $component->set('filterBy', ['missing_column'])
        ->set('query', ['value'])
        ->call('filterData')
        ->assertHasErrors(['filterBy.0']);

    $component->set('filterBy', [''])
        ->set('query', [''])
        ->call('filterData')
        ->assertHasErrors(['filterBy.0']);
});

it('normalizes filter values and resets sorting and pagination after applying', function () {
    seedFilterPosts();

    $component = lwTest(DataTable::class, filterParams([
        'perPage' => 5,
        'defaultSortField' => 'id',
        'defaultSortDirection' => 'asc',
    ]));

    $component->call('sortBy', 'title')
        ->set('page', 0);
    $component->set('page', 2);

    $component->call('showFilter')
        ->set('filterBy', [' title ', ' status '])
        ->set('query', [' Gamma , Alpha , Gamma ', ' published '])
        ->call('filterData')
        ->assertSet('filterBy', ['title', 'status'])
        ->assertSet('query', ['Gamma, Alpha', 'published'])
        ->assertSet('sortField', 'id')
        ->assertSet('sortDirection', 'asc')
        ->assertSet('page', 1)
        ->assertSet('selected', [])
        ->assertSee('Gamma Story')
        ->assertSee('Alpha Guide')
        ->assertDontSee('Beta Guide');
});

it('filters date columns with ranges and validates the range', function () {
    seedFilterPosts();

    $component = lwTest(DataTable::class, filterParams())
        ->call('showFilter')
        ->set('filterBy', ['published_at'])
        ->set('filterDateRanges', [0 => ['start' => '2026-08-01', 'end' => '2026-08-31']])
        ->call('filterData')
        ->assertHasNoErrors()
        ->assertSee('Alpha Guide')
        ->assertDontSee('Beta Guide')
        ->assertDontSee('Gamma Story');

    $component->set('filterDateRanges', [0 => ['start' => '', 'end' => '']])
        ->call('filterData')
        ->assertHasErrors(['filterDateRanges.0.start']);

    $component->set('filterDateRanges', [0 => ['start' => '2026-02-30', 'end' => '']])
        ->call('filterData')
        ->assertHasErrors(['filterDateRanges.0.start']);

    $component->set('filterDateRanges', [0 => ['start' => '2026-09-01', 'end' => '2026-08-01']])
        ->call('filterData')
        ->assertHasErrors(['filterDateRanges.0.end']);

    $component->set('filterDateRanges', [0 => ['start' => '2026-08-01', 'end' => '']])
        ->call('filterData')
        ->assertHasNoErrors()
        ->assertSee('Alpha Guide')
        ->assertSee('Beta Guide')
        ->assertDontSee('Gamma Story');

    $component->set('filterDateRanges', [0 => ['start' => '', 'end' => '2026-09-01']])
        ->call('filterData')
        ->assertHasNoErrors()
        ->assertSee('Alpha Guide')
        ->assertDontSee('Beta Guide');

    $component->set('filterDateRanges', [0 => ['start' => 12345, 'end' => 999]])
        ->call('filterData')
        ->assertHasErrors(['filterDateRanges.0.start', 'filterDateRanges.0.end']);
});

it('filters date columns on relations and handles non-array date ranges', function () {
    seedFilterPosts();

    $component = lwTest(DataTable::class, [
        'model' => EagerPost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ])->call('showFilter')
        ->set('filterBy', ['user.birth_date'])
        ->set('filterDateRanges', [0 => ['start' => '1992-01-01', 'end' => '1999-12-31']])
        ->call('filterData')
        ->assertHasNoErrors()
        ->assertSee('Beta Guide')
        ->assertDontSee('Alpha Guide')
        ->assertDontSee('Gamma Story');

    $instance = lwTest(DataTable::class, filterParams())->instance();
    $instance->filterBy = ['published_at'];
    $instance->filterDateRanges = [0 => 'not-an-array'];
    $instance->filterDataSearch = true;

    expect($instance->buildFilteredQuery()->count())->toBe(3);

    $instance->filterDateRanges = [0 => ['start' => '', 'end' => '']];
    expect($instance->buildFilteredQuery()->count())->toBe(3);
});

it('skips invalid or empty advanced date filters inside buildFilteredQuery', function () {
    seedFilterPosts();

    $instance = lwTest(DataTable::class, filterParams())->instance();
    $instance->filterDataSearch = true;
    $instance->filterBy = ['published_at'];
    $instance->filterDateRanges = [0 => ['start' => 'not-a-date', 'end' => '']];

    expect($instance->buildFilteredQuery()->count())->toBe(3);

    $instance->filterBy = ['', 'title'];
    $instance->query = ['', ''];
    expect($instance->buildFilteredQuery()->count())->toBe(3);

    $instance->filterBy = ['published_at'];
    $instance->filterDateRanges = [0 => ['start' => '2026-08-01', 'end' => '2026-08-31']];
    expect($instance->buildFilteredQuery()->pluck('title')->all())->toBe(['Alpha Guide']);
});

it('validates filter select values and applies where in filtering', function () {
    $amy = createUser(['name' => 'Amy']);
    $bob = createUser(['name' => 'Bob']);
    createPost($amy, ['title' => 'Amy Post']);
    createPost($bob, ['title' => 'Bob Post']);

    FilterablePost::resetFilterMeta();
    FilterablePost::$filterSelects = [
        'user_id' => [
            'relation' => 'user',
            'option_label' => 'name',
            'search_columns' => ['name'],
            'multiple' => true,
        ],
    ];

    $component = lwTest(DataTable::class, [
        'model' => FilterablePost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ])->call('showFilter')
        ->set('filterBy', ['user_id'])
        ->set('query', [$amy->id.','.$bob->id])
        ->call('filterData')
        ->assertHasNoErrors()
        ->assertSee('Amy Post')
        ->assertSee('Bob Post');

    $component->set('query', [$amy->id.', 99999'])
        ->call('filterData')
        ->assertHasErrors(['query.0']);

    FilterablePost::$filterSelects['user_id']['multiple'] = false;
    $component->set('query', [$amy->id.','.$bob->id])
        ->call('filterData')
        ->assertHasErrors(['query.0']);

    FilterablePost::resetFilterMeta();
});

it('resets filters and clears validation state', function () {
    seedFilterPosts();

    $component = lwTest(DataTable::class, filterParams())
        ->call('showFilter')
        ->set('filterBy', ['title'])
        ->set('query', ['Alpha'])
        ->call('filterData')
        ->assertSet('filterDataSearch', true)
        ->assertSee('Alpha Guide');

    $component->call('resetFilter')
        ->assertSet('filterBy', [''])
        ->assertSet('query', [''])
        ->assertSet('filterOptionSearch', [])
        ->assertSet('filterDateRanges', [])
        ->assertSet('disabledAddFilterButton', false)
        ->assertSet('filterDataSearch', false)
        ->assertSet('page', 1)
        ->assertSee('Beta Guide');
});

it('handles updatedFilterBy hooks', function () {
    $component = lwTest(DataTable::class, filterParams());
    $instance = $component->instance();

    $instance->filterBy = ['title'];
    $instance->query = ['old'];
    $instance->filterDateRanges = [0 => ['start' => '2026-01-01', 'end' => '2026-01-02']];

    $instance->updatedFilterBy('title', null);
    expect($instance->query[0])->toBe('old');

    $instance->updatedFilterBy('title', 'invalid');
    expect($instance->query[0])->toBe('old');

    $instance->updatedFilterBy('title', '0');
    expect($instance->query[0])->toBe('')
        ->and($instance->filterDateRanges[0])->toBe(['start' => '', 'end' => '']);

    $component->set('filterBy.0', 'status')
        ->assertSet('query.0', '');
});

it('persists and restores filter and search sessions', function () {
    seedFilterPosts();

    $columns = filterParams()['columns'];
    $baseKey = 'livewire-datatable:filter:'.md5(Post::class.'|'.json_encode($columns).'|');

    $component = lwTest(DataTable::class, filterParams())
        ->call('showFilter')
        ->set('filterBy', ['title'])
        ->set('query', ['Alpha'])
        ->set('search', 'Guide')
        ->call('filterData');

    expect(session()->get($baseKey))->toBeArray()
        ->and(session()->get($baseKey.':search'))->toBe('Guide');

    $restored = lwTest(DataTable::class, filterParams())
        ->assertSet('filterBy', ['title'])
        ->assertSet('query', ['Alpha'])
        ->assertSet('filterDataSearch', true)
        ->assertSet('search', 'Guide')
        ->assertSee('Alpha Guide')
        ->assertDontSee('Beta Guide');

    expect($restored->get('filter'))->toBeFalse();

    // Non-array date ranges in the session are ignored, and full rows disable add.
    session()->put($baseKey, [
        'filterBy' => ['a', 'b'],
        'query' => ['1', '2'],
        'filterDateRanges' => 'bad',
        'filterDataSearch' => false,
        'disabledAddFilterButton' => false,
    ]);

    lwTest(DataTable::class, filterParams())
        ->assertSet('filterBy', ['a', 'b'])
        ->assertSet('query', ['1', '2'])
        ->assertSet('filterDateRanges', []);

    // A non-empty mount search that differs from the session stores itself.
    session()->forget($baseKey.':search');
    lwTest(DataTable::class, filterParams(['search' => 'Mounted']))
        ->assertSet('search', 'Mounted');
    expect(session()->get($baseKey.':search'))->toBe('Mounted');
});

it('ignores filter sessions when session persistence is disabled', function () {
    $columns = filterParams()['columns'];
    $baseKey = 'livewire-datatable:filter:'.md5(Post::class.'|'.json_encode($columns).'|');

    session()->put($baseKey, [
        'filterBy' => ['title'],
        'query' => ['Alpha'],
        'filterDataSearch' => true,
    ]);
    session()->put($baseKey.':search', 'Remembered');

    config()->set('livewire-datatable.session.enabled', false);

    $component = lwTest(DataTable::class, filterParams())
        ->assertSet('filterBy', [])
        ->assertSet('query', [])
        ->assertSet('search', '');

    $component->call('showFilter')
        ->set('filterBy', ['title'])
        ->set('query', ['Alpha'])
        ->set('search', 'New')
        ->call('filterData');

    expect(session()->get($baseKey)['filterBy'])->toBe(['title']);
});

it('clears session data when resetting filters', function () {
    $columns = filterParams()['columns'];
    $baseKey = 'livewire-datatable:filter:'.md5(Post::class.'|'.json_encode($columns).'|');

    session()->put($baseKey, ['filterBy' => ['title'], 'query' => ['x']]);
    session()->put($baseKey.':search', 'x');

    lwTest(DataTable::class, filterParams())->call('resetFilter');

    expect(session()->has($baseKey))->toBeFalse()
        ->and(session()->has($baseKey.':search'))->toBeFalse();
});

it('disables advanced filter actions when the feature is turned off', function () {
    config()->set('livewire-datatable.advanced_filter', false);

    $component = lwTest(DataTable::class, filterParams());

    expect($component->get('showFiterButton'))->toBeFalse()
        ->and($component->get('features')['advanced_filter'])->toBeFalse()
        ->and($component->instance()->isFilterSelect(0))->toBeFalse()
        ->and($component->instance()->getFilterSelectOptions(0))->toBe([]);

    $instance = $component->instance();

    expect(fn () => $instance->showFilter())->toThrow(LogicException::class, 'The [advanced_filter] feature is disabled for this datatable.')
        ->and(fn () => $instance->addFilter())->toThrow(LogicException::class)
        ->and(fn () => $instance->filterData())->toThrow(LogicException::class)
        ->and(fn () => $instance->deleteFilter(0))->toThrow(LogicException::class)
        ->and(fn () => $instance->toggleFilterSelectOption(0, '1'))->toThrow(LogicException::class);
});

it('allows feature overrides through mount parameters', function () {
    $component = lwTest(DataTable::class, filterParams([
        'features' => ['advanced_filter' => false, 'date_range' => false, 'custom_export' => false],
    ]));

    expect($component->get('features'))->toMatchArray([
        'advanced_filter' => false,
        'date_range' => false,
        'custom_export' => false,
    ]);
});
