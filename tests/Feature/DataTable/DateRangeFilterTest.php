<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\EagerPost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Illuminate\Validation\ValidationException;

function seedDatePosts(): array
{
    $parent = createCategory(['name' => 'Tech']);
    $child = createCategory(['name' => 'Laptops', 'parent_id' => $parent->id]);

    $amy = createUser(['name' => 'Amy', 'birth_date' => '1990-05-10']);
    $bob = createUser(['name' => 'Bob', 'birth_date' => '1995-09-20']);

    $alpha = createPost($amy, [
        'title' => 'Alpha',
        'published_at' => '2026-08-01 09:00:00',
        'category_id' => $child->id,
    ]);
    $beta = createPost($bob, [
        'title' => 'Beta',
        'published_at' => '2026-09-15 10:00:00',
        'category_id' => $child->id,
    ]);
    $gamma = createPost($amy, [
        'title' => 'Gamma',
        'published_at' => null,
    ]);

    return compact('parent', 'child', 'amy', 'bob', 'alpha', 'beta', 'gamma');
}

function dateRangeParams(array $overrides = []): array
{
    return array_merge([
        'model' => Post::class,
        'columns' => ['id' => 'ID', 'title' => 'Title', 'published_at' => 'Published At'],
    ], $overrides);
}

it('opens and closes the date filter panel', function () {
    $component = lwTest(DataTable::class, dateRangeParams());

    $component->assertSet('showDateFilter', false)
        ->call('showDateFilterPanel')
        ->assertSet('showDateFilter', true)
        ->call('closeDateFilterPanel')
        ->assertSet('showDateFilter', false);
});

it('lists date filterable columns including nested relations', function () {
    $component = lwTest(DataTable::class, [
        'model' => EagerPost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ]);

    $instance = $component->instance();
    $method = new ReflectionMethod($instance, 'dateFilterableColumns');
    $columns = $method->invoke($instance);

    expect($columns)
        ->toHaveKey('created_at')
        ->toHaveKey('updated_at')
        ->toHaveKey('published_at')
        ->toHaveKey('user.birth_date')
        ->toHaveKey('user.created_at')
        ->toHaveKey('category.created_at')
        ->toHaveKey('category.parent.created_at')
        ->not->toHaveKey('id')
        ->not->toHaveKey('title')
        ->not->toHaveKey('user.name');
});

it('returns no date filterable columns for an api table', function () {
    $table = new DataTable;
    $table->model = null;

    $method = new ReflectionMethod($table, 'dateFilterableColumns');

    expect($method->invoke($table))->toBe([]);
});

it('returns empty relation date columns when relation methods are missing', function () {
    $table = new DataTable;
    $table->model = Post::class;

    $method = new ReflectionMethod($table, 'getDateFilterRelationColumns');
    expect($method->invoke($table, new Post, 'missing.relation'))->toBe([]);

    $typeMethod = new ReflectionMethod($table, 'getDateFilterRelationColumns');
    expect($typeMethod->invoke($table, new Post, 'relatedPosts.created_at'))->not->toHaveKey('relatedPosts.title');
});

it('validates start and end date interactions in real time', function () {
    $component = lwTest(DataTable::class, dateRangeParams());

    $component->set('dateFilterStart', '2026-05-20')
        ->set('dateFilterEnd', '2026-05-01')
        ->assertHasErrors(['dateFilterEnd']);

    $component->set('dateFilterEnd', '2026-05-25')
        ->assertHasNoErrors();

    $component->set('dateFilterStart', '2026-05-30')
        ->assertHasErrors(['dateFilterEnd']);

    $component->set('dateFilterStart', '2026-05-15')
        ->assertHasNoErrors();

    // Setting the start without an end does not add an error.
    $component->set('dateFilterEnd', '')
        ->set('dateFilterStart', '2026-06-01')
        ->assertHasNoErrors();
});

it('validates and applies a date range filter', function () {
    seedDatePosts();

    $component = lwTest(DataTable::class, dateRangeParams())
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'missing')
        ->set('dateFilterStart', '2026-08-01')
        ->call('applyDateFilter')
        ->assertHasErrors(['dateFilterColumn']);

    $component->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', 'not-a-date')
        ->call('applyDateFilter')
        ->assertHasErrors(['dateFilterStart']);

    $component->set('dateFilterStart', '2026-08-01')
        ->set('dateFilterEnd', '2026-08-31')
        ->call('applyDateFilter')
        ->assertHasNoErrors()
        ->assertSet('dateFilterEnabled', true)
        ->assertSet('showDateFilter', false)
        ->assertSet('page', 1)
        ->assertSet('selected', [])
        ->assertSee('Alpha')
        ->assertDontSee('Beta')
        ->assertDontSee('Gamma');

    // Both boundaries empty returns early without enabling the filter.
    $component->call('resetDateFilter')
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '')
        ->set('dateFilterEnd', '')
        ->call('applyDateFilter')
        ->assertHasNoErrors()
        ->assertSet('dateFilterEnabled', false)
        ->assertSet('showDateFilter', true);
});

it('validates an end date before the start date when applying', function () {
    seedDatePosts();

    lwTest(DataTable::class, dateRangeParams())
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '2026-09-01')
        ->set('dateFilterEnd', '2026-08-01')
        ->call('applyDateFilter')
        ->assertHasErrors(['dateFilterEnd']);

    lwTest(DataTable::class, dateRangeParams())
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '')
        ->set('dateFilterEnd', 'bad-date')
        ->call('applyDateFilter')
        ->assertHasErrors(['dateFilterEnd']);
});

it('applies start-only and end-only date filters', function () {
    seedDatePosts();

    $component = lwTest(DataTable::class, dateRangeParams())
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '2026-09-01')
        ->call('applyDateFilter')
        ->assertHasNoErrors()
        ->assertSee('Beta')
        ->assertDontSee('Alpha')
        ->assertDontSee('Gamma');

    $component->call('resetDateFilter')
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '')
        ->set('dateFilterEnd', '2026-08-01')
        ->call('applyDateFilter')
        ->assertHasNoErrors()
        ->assertSee('Alpha')
        ->assertDontSee('Beta')
        ->assertDontSee('Gamma');
});

it('applies date range filters to relation columns', function () {
    seedDatePosts();

    lwTest(DataTable::class, [
        'model' => EagerPost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ])
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'user.birth_date')
        ->set('dateFilterStart', '1992-01-01')
        ->set('dateFilterEnd', '1999-12-31')
        ->call('applyDateFilter')
        ->assertHasNoErrors()
        ->assertSee('Beta')
        ->assertDontSee('Alpha')
        ->assertDontSee('Gamma');
});

it('resets the date filter state and validation', function () {
    seedDatePosts();

    $component = lwTest(DataTable::class, dateRangeParams())
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '2026-08-01')
        ->set('dateFilterEnd', '2026-08-31')
        ->call('applyDateFilter')
        ->assertSee('Alpha')
        ->assertDontSee('Beta');

    $component->set('page', 3)
        ->call('resetDateFilter')
        ->assertSet('dateFilterEnabled', false)
        ->assertSet('dateFilterColumn', '')
        ->assertSet('dateFilterStart', '')
        ->assertSet('dateFilterEnd', '')
        ->assertSet('page', 1)
        ->assertSee('Beta');
});

it('throws a validation exception when an enabled date filter column is invalid', function () {
    seedDatePosts();

    $instance = lwTest(DataTable::class, dateRangeParams())->instance();
    $instance->dateFilterEnabled = true;
    $instance->dateFilterColumn = 'missing_column';

    expect(fn () => $instance->buildFilteredQuery())
        ->toThrow(ValidationException::class);
});

it('supports all per page with a date filter', function () {
    seedDatePosts();

    config()->set('livewire-datatable.max_all_records', 2);

    $component = lwTest(DataTable::class, dateRangeParams([
        'perPage' => 'all',
    ]))
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '2026-01-01')
        ->call('applyDateFilter')
        ->assertHasNoErrors()
        ->assertSee('Alpha')
        ->assertSee('Beta');

    expect($component->get('page'))->toBe(1);
});

it('disables date filter actions when the feature is turned off', function () {
    config()->set('livewire-datatable.date_filter.enabled', false);

    $component = lwTest(DataTable::class, dateRangeParams());
    $instance = $component->instance();

    expect($component->get('features')['date_range'])->toBeFalse()
        ->and(fn () => $instance->showDateFilterPanel())->toThrow(LogicException::class, 'The [date_range] feature is disabled for this datatable.')
        ->and(fn () => $instance->applyDateFilter())->toThrow(LogicException::class);

    $instance->dateFilterEnabled = true;
    $instance->dateFilterColumn = 'invalid';
    expect($instance->buildFilteredQuery()->count())->toBe(0);

    // Reset still works when disabled.
    $instance->resetDateFilter();
    expect($instance->dateFilterEnabled)->toBeFalse();
});

it('does not filter by date range when the feature is disabled through mount features', function () {
    seedDatePosts();

    $component = lwTest(DataTable::class, dateRangeParams([
        'features' => ['date_range' => false],
    ]));

    $instance = $component->instance();
    $instance->dateFilterEnabled = true;
    $instance->dateFilterColumn = 'published_at';
    $instance->dateFilterStart = '2026-09-01';

    expect($instance->buildFilteredQuery()->count())->toBe(3);
});
