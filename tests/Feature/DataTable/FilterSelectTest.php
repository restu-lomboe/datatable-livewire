<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\FilterablePost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;

beforeEach(function () {
    FilterablePost::resetFilterMeta();
});

afterEach(function () {
    FilterablePost::resetFilterMeta();
});

function selectParams(array $overrides = []): array
{
    return array_merge([
        'model' => FilterablePost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title', 'user_id' => 'Author'],
    ], $overrides);
}

function selectDefinition(array $overrides = []): array
{
    return array_merge([
        'relation' => 'user',
        'option_label' => 'name',
        'search_columns' => ['name', 'email'],
        'multiple' => true,
        'limit' => 2,
    ], $overrides);
}

function selectInstance(mixed $definition, array $overrides = []): DataTable
{
    FilterablePost::$filterSelects = ['user_id' => $definition];

    $instance = lwTest(DataTable::class, selectParams($overrides))->instance();
    $instance->filterBy = ['user_id'];

    return $instance;
}

it('recognizes valid filter select definitions and applies labels', function () {
    FilterablePost::$filterSelects = [
        'user_id' => [
            'relation' => 'user',
            'option_label' => 'name',
            'label' => 'Author',
        ],
    ];

    $component = lwTest(DataTable::class, selectParams());
    $instance = $component->instance();

    expect($instance->isFilterSelect(0))->toBeFalse();

    $instance->filterBy = ['user_id'];
    expect($instance->isFilterSelect(0))->toBeTrue();

    FilterablePost::$filterLabels = ['title' => 'Post Title'];
    expect($instance->filterByColumn)
        ->toHaveKey('user_id', 'Author')
        ->toHaveKey('title', 'Post Title');
});

it('validates filter select definitions', function (mixed $definition, string $message) {
    $instance = selectInstance($definition);

    expect(fn () => $instance->isFilterSelect(0))->toThrow(UnexpectedValueException::class, $message);
})->with([
    'non-array definition' => ['bad', 'DataTable filter select for [user_id] must be an array.'],
    'missing relation' => [['relation' => 'missing', 'option_label' => 'name'], 'DataTable filter select for [user_id] requires a valid relation.'],
    'relation not belongs to' => [['relation' => 'relatedPosts', 'option_label' => 'title'], 'DataTable filter select for [user_id] must use its matching BelongsTo foreign key.'],
    'foreign key mismatch' => [['relation' => 'category', 'option_label' => 'name'], 'DataTable filter select for [user_id] must use its matching BelongsTo foreign key.'],
    'missing option label' => [['relation' => 'user', 'option_label' => ''], 'DataTable filter select for [user_id] requires an option_label column.'],
    'unknown option label' => [['relation' => 'user', 'option_label' => 'nope'], 'DataTable filter option label [nope] does not exist on [users].'],
    'search columns not array' => [['relation' => 'user', 'option_label' => 'name', 'search_columns' => 'name'], 'DataTable filter search_columns for [user_id] must be a non-empty array.'],
    'search columns empty' => [['relation' => 'user', 'option_label' => 'name', 'search_columns' => []], 'DataTable filter search_columns for [user_id] must be a non-empty array.'],
    'search column unknown' => [['relation' => 'user', 'option_label' => 'name', 'search_columns' => ['nope']], 'DataTable filter search column for [user_id] is invalid.'],
    'search column non-string' => [['relation' => 'user', 'option_label' => 'name', 'search_columns' => [123]], 'DataTable filter search column for [user_id] is invalid.'],
    'multiple not bool' => [['relation' => 'user', 'option_label' => 'name', 'multiple' => 'yes'], 'DataTable filter multiple setting for [user_id] must be a boolean.'],
    'limit not integer' => [['relation' => 'user', 'option_label' => 'name', 'limit' => '2'], 'DataTable filter option limit for [user_id] must be a positive integer.'],
    'limit too small' => [['relation' => 'user', 'option_label' => 'name', 'limit' => 0], 'DataTable filter option limit for [user_id] must be a positive integer.'],
    'scope missing method' => [['relation' => 'user', 'option_label' => 'name', 'scope' => 'missingScope'], 'DataTable filter scope for [user_id] must name a local scope on [Developerawam\LivewireDatatable\Tests\Fixtures\Models\FilterablePost].'],
    'scope empty' => [['relation' => 'user', 'option_label' => 'name', 'scope' => ''], 'DataTable filter scope for [user_id] must name a local scope on [Developerawam\LivewireDatatable\Tests\Fixtures\Models\FilterablePost].'],
    'scope non-string' => [['relation' => 'user', 'option_label' => 'name', 'scope' => 123], 'DataTable filter scope for [user_id] must name a local scope on [Developerawam\LivewireDatatable\Tests\Fixtures\Models\FilterablePost].'],
    'scope params not array' => [['relation' => 'user', 'option_label' => 'name', 'scope' => 'published', 'scope_params' => 'bad'], 'DataTable filter scope_params for [user_id] must be a numerically indexed array.'],
    'scope params associative' => [['relation' => 'user', 'option_label' => 'name', 'scope' => 'published', 'scope_params' => ['a' => 1]], 'DataTable filter scope_params for [user_id] must be a numerically indexed array.'],
    'scope params without scope' => [['relation' => 'user', 'option_label' => 'name', 'scope_params' => ['draft']], 'DataTable filter scope_params for [user_id] require a scope.'],
    'label non-string' => [['relation' => 'user', 'option_label' => 'name', 'label' => 123], 'DataTable filter label for [user_id] must be a string.'],
]);

it('requires the select column to exist on the base table', function () {
    FilterablePost::$filterSelects = [
        'missing_column' => selectDefinition(),
    ];

    $instance = lwTest(DataTable::class, selectParams())->instance();
    $instance->filterBy = ['missing_column'];

    expect(fn () => $instance->isFilterSelect(0))
        ->toThrow(UnexpectedValueException::class, 'DataTable filter select column [missing_column] does not exist on [posts].');
});

it('returns null select definitions when unsupported', function () {
    $instance = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['id' => 'ID'],
    ])->instance();
    $instance->filterBy = ['user_id'];

    expect($instance->isFilterSelect(0))->toBeFalse();

    $api = new DataTable;
    $api->model = null;
    $api->features = ['advanced_filter' => true];
    $api->filterBy = ['user_id'];

    expect($api->isFilterSelect(0))->toBeFalse();
});

it('returns options limited by search, selected values, and search columns', function () {
    $amy = createUser(['name' => 'Amy', 'email' => 'amy@example.test']);
    $bob = createUser(['name' => 'Bob', 'email' => 'bob@example.test']);
    $charlie = createUser(['name' => 'Charlie', 'email' => 'charlie@example.test']);
    $dave = createUser(['name' => 'Dave', 'email' => 'dave@example.test']);

    FilterablePost::$filterSelects = ['user_id' => selectDefinition()];

    $component = lwTest(DataTable::class, selectParams())
        ->call('showFilter')
        ->set('filterBy.0', 'user_id');

    $options = $component->instance()->getFilterSelectOptions(0);
    expect(collect($options)->pluck('label')->all())->toBe(['Amy', 'Bob'])
        ->and($options[0])->toBe(['value' => (string) $amy->id, 'label' => 'Amy']);

    $component->set('filterOptionSearch.0', 'dave');
    expect(collect($component->instance()->getFilterSelectOptions(0))->pluck('label')->all())->toBe(['Dave']);

    $component->set('filterOptionSearch.0', 'charlie@example.test');
    expect(collect($component->instance()->getFilterSelectOptions(0))->pluck('label')->all())->toBe(['Charlie']);

    $component->set('filterOptionSearch.0', 'Amy')
        ->set('query.0', (string) $charlie->id);

    expect(collect($component->instance()->getFilterSelectOptions(0))->pluck('label')->all())
        ->toBe(['Charlie', 'Amy']);

    // Non-string search values are ignored.
    $instance = $component->instance();
    $instance->filterOptionSearch = [0 => 123];
    expect(collect($instance->getFilterSelectOptions(0))->pluck('label')->all())->toBe(['Charlie', 'Amy', 'Bob']);

    unset($bob, $dave);
});

it('applies select scopes and scope parameters to available options', function () {
    $dave = createUser(['name' => 'Dave']);
    $eve = createUser(['name' => 'Eve']);
    createPost($dave, ['title' => 'Published', 'status' => 'published', 'published_at' => '2026-08-01']);
    createPost($eve, ['title' => 'Draft', 'status' => 'draft', 'published_at' => null]);

    FilterablePost::$filterSelects = [
        'user_id' => selectDefinition(['scope' => 'published']),
    ];

    $component = lwTest(DataTable::class, selectParams())
        ->call('showFilter')
        ->set('filterBy.0', 'user_id');

    expect(collect($component->instance()->getFilterSelectOptions(0))->pluck('label')->all())->toBe(['Dave']);

    FilterablePost::$filterSelects = [
        'user_id' => selectDefinition(['scope' => 'withStatus', 'scope_params' => ['draft']]),
    ];
    $component->set('filterBy.0', 'title')->set('filterBy.0', 'user_id');

    expect(collect($component->instance()->getFilterSelectOptions(0))->pluck('label')->all())->toBe(['Eve']);
});

it('returns no options when feature or column is invalid', function () {
    $component = lwTest(DataTable::class, selectParams());
    $instance = $component->instance();

    expect($instance->getFilterSelectOptions(0))->toBe([]);

    $instance->filterBy = [123];
    expect($instance->getFilterSelectOptions(0))->toBe([]);

    $instance->filterBy = ['title'];
    expect($instance->getFilterSelectOptions(0))->toBe([]);

    $instance->filterBy = ['user_id'];
    $instance->features = ['advanced_filter' => false];
    expect($instance->getFilterSelectOptions(0))->toBe([]);
});

it('toggles multiple select options and validates selected values', function () {
    $amy = createUser(['name' => 'Amy']);
    $bob = createUser(['name' => 'Bob']);

    FilterablePost::$filterSelects = ['user_id' => selectDefinition()];

    $component = lwTest(DataTable::class, selectParams())
        ->call('showFilter')
        ->set('filterBy.0', 'user_id')
        ->set('filterOptionSearch.0', 'query');

    $component->call('toggleFilterSelectOption', 0, (string) $amy->id)
        ->assertSet('query.0', (string) $amy->id)
        ->assertSet('filterOptionSearch.0', '');

    expect($component->instance()->isFilterSelectOptionSelected(0, (string) $amy->id))->toBeTrue()
        ->and($component->instance()->isFilterSelectOptionSelected(0, (string) $bob->id))->toBeFalse();

    $component->call('toggleFilterSelectOption', 0, (string) $bob->id)
        ->assertSet('query.0', $amy->id.', '.$bob->id);

    $component->call('toggleFilterSelectOption', 0, (string) $amy->id)
        ->assertSet('query.0', (string) $bob->id);

    $component->call('toggleFilterSelectOption', 0, '99999')
        ->assertHasErrors(['query.0'])
        ->assertSet('query.0', (string) $bob->id);
});

it('toggles single select options by replacing the previous value', function () {
    $amy = createUser(['name' => 'Amy']);
    $bob = createUser(['name' => 'Bob']);

    FilterablePost::$filterSelects = ['user_id' => selectDefinition(['multiple' => false])];

    $component = lwTest(DataTable::class, selectParams())
        ->call('showFilter')
        ->set('filterBy.0', 'user_id');

    $component->call('toggleFilterSelectOption', 0, (string) $amy->id)
        ->assertSet('query.0', (string) $amy->id);

    $component->call('toggleFilterSelectOption', 0, (string) $bob->id)
        ->assertSet('query.0', (string) $bob->id);

    $component->call('toggleFilterSelectOption', 0, (string) $bob->id)
        ->assertSet('query.0', '');
});

it('ignores toggles for non-select columns or invalid indices', function () {
    $amy = createUser(['name' => 'Amy']);
    FilterablePost::$filterSelects = ['user_id' => selectDefinition()];

    $component = lwTest(DataTable::class, selectParams());
    $instance = $component->instance();

    $instance->filterBy = [123];
    $instance->query = [''];
    $instance->toggleFilterSelectOption(0, (string) $amy->id);
    expect($instance->query[0])->toBe('');

    $instance->filterBy = ['title'];
    $instance->toggleFilterSelectOption(0, (string) $amy->id);
    expect($instance->query[0])->toBe('');

    $instance->filterBy = [];
    $instance->toggleFilterSelectOption(0, (string) $amy->id);
    expect($instance->query[0])->toBe('');
});

it('rejects select options outside the configured scope', function () {
    $dave = createUser(['name' => 'Dave']);
    $eve = createUser(['name' => 'Eve']);
    createPost($dave, ['title' => 'Published', 'published_at' => '2026-08-01']);
    createPost($eve, ['title' => 'Draft', 'published_at' => null]);

    FilterablePost::$filterSelects = [
        'user_id' => selectDefinition(['scope' => 'published']),
    ];

    $component = lwTest(DataTable::class, selectParams())
        ->call('showFilter')
        ->set('filterBy.0', 'user_id');

    $component->call('toggleFilterSelectOption', 0, (string) $eve->id)
        ->assertHasErrors(['query.0'])
        ->assertSet('query.0', '');

    $component->call('toggleFilterSelectOption', 0, (string) $dave->id)
        ->assertHasNoErrors()
        ->assertSet('query.0', (string) $dave->id);
});

it('disables toggling when the advanced filter feature is off', function () {
    $instance = lwTest(DataTable::class, selectParams())->instance();
    $instance->features = ['advanced_filter' => false];

    expect(fn () => $instance->toggleFilterSelectOption(0, '1'))
        ->toThrow(LogicException::class);
});

it('validates scoped select values during filterData', function () {
    $dave = createUser(['name' => 'Dave']);
    $eve = createUser(['name' => 'Eve']);
    createPost($dave, ['title' => 'Dave Post', 'published_at' => '2026-08-01']);
    createPost($eve, ['title' => 'Eve Post', 'published_at' => null]);

    FilterablePost::$filterSelects = [
        'user_id' => selectDefinition(['scope' => 'published']),
    ];

    $component = lwTest(DataTable::class, selectParams())
        ->call('showFilter')
        ->set('filterBy', ['user_id'])
        ->set('query', [(string) $eve->id])
        ->call('filterData')
        ->assertHasErrors(['query.0']);

    $component->set('query', [(string) $dave->id])
        ->call('filterData')
        ->assertHasNoErrors()
        ->assertSee('Dave Post')
        ->assertDontSee('Eve Post');
});

it('renders the select filter control and selected options', function () {
    $amy = createUser(['name' => 'Amy']);
    createUser(['name' => 'Bob']);

    FilterablePost::$filterSelects = [
        'user_id' => selectDefinition(['multiple' => false, 'label' => 'Author']),
    ];

    $component = lwTest(DataTable::class, selectParams())
        ->call('showFilter')
        ->set('filterBy.0', 'user_id')
        ->set('query.0', (string) $amy->id);

    $component->assertSee('Author')
        ->assertSee('Amy')
        ->assertSee('Bob')
        ->assertSeeHtml('toggleFilterSelectOption(0,');

    $component->set('filterOptionSearch.0', 'Bob')
        ->assertSee('Bob');

    $component->call('toggleFilterSelectOption', 0, (string) $amy->id);
    expect($component->get('query.0'))->toBe('');
});
