<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;

function selectionParams(array $overrides = []): array
{
    return array_merge([
        'model' => Post::class,
        'columns' => [
            'select' => 'Select',
            'id' => 'ID',
            'no' => 'No',
            'title' => 'Title',
            'actions' => 'Actions',
        ],
        'formatters' => ['select' => 'checkbox'],
        'searchable' => ['title', 'select'],
        'perPage' => 2,
        'defaultSortField' => 'id',
        'defaultSortDirection' => 'asc',
    ], $overrides);
}

function seedSelectionPosts(int $count = 4): array
{
    $user = createUser(['name' => 'Amy']);
    $posts = [];

    foreach (range(1, $count) as $i) {
        $posts[] = createPost($user, ['title' => 'Post '.$i]);
    }

    return $posts;
}

it('resolves the row key from mount, config, or model', function () {
    $default = lwTest(DataTable::class, selectionParams());
    expect($default->get('rowKey'))->toBe('id');

    $custom = lwTest(DataTable::class, selectionParams(['rowKey' => 'title']));
    expect($custom->get('rowKey'))->toBe('title');

    config()->set('livewire-datatable.selection.row_key', 'id');
    $configured = lwTest(DataTable::class, selectionParams());
    expect($configured->get('rowKey'))->toBe('id');

    $table = new DataTable;
    $table->model = null;
    $method = new ReflectionMethod($table, 'resolveRowKey');
    $method->invoke($table, null);
    expect($table->rowKey)->toBe('id');
});

it('finds checkbox columns and excludes them from sortable and searchable', function () {
    $component = lwTest(DataTable::class, selectionParams());
    $instance = $component->instance();

    expect($instance->getCheckboxColumnKey())->toBe('select')
        ->and($instance->isCheckboxColumn('select'))->toBeTrue()
        ->and($instance->isCheckboxColumn('title'))->toBeFalse()
        ->and($instance->searchable)->not->toContain('select')
        ->and($instance->sortable)->not->toContain('select');

    $plain = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ]);
    expect($plain->instance()->getCheckboxColumnKey())->toBeNull();
});

it('resolves row key values from items', function () {
    $component = lwTest(DataTable::class, selectionParams());
    $instance = $component->instance();

    expect($instance->getRowKeyValue(null))->toBeNull()
        ->and($instance->getRowKeyValue((object) ['id' => '']))->toBeNull()
        ->and($instance->getRowKeyValue((object) ['id' => 0]))->toBe('0')
        ->and($instance->getRowKeyValue((object) ['id' => 15]))->toBe('15');

    $instance->rowKey = 'user.name';
    expect($instance->getRowKeyValue((object) ['user' => ['name' => 'Amy']]))->toBe('Amy');
});

it('toggles rows on the current page only and tracks page selection states', function () {
    $posts = seedSelectionPosts(4);

    $component = lwTest(DataTable::class, selectionParams());

    expect($component->instance()->hasSelection())->toBeFalse()
        ->and($component->instance()->isPageSelected())->toBeFalse()
        ->and($component->instance()->isPageIndeterminate())->toBeFalse();

    $component->call('toggleRow', $posts[0]->id)
        ->assertSet('selected', [(string) $posts[0]->id]);

    expect($component->instance()->isRowSelected($posts[0]->id))->toBeTrue()
        ->and($component->instance()->isRowSelected($posts[1]->id))->toBeFalse()
        ->and($component->instance()->isPageIndeterminate())->toBeTrue()
        ->and($component->instance()->isPageSelected())->toBeFalse();

    // Toggling a row that is not on the current page or invalid values is ignored.
    $component->call('toggleRow', $posts[2]->id)
        ->call('toggleRow', '99999')
        ->call('toggleRow', '')
        ->assertSet('selected', [(string) $posts[0]->id]);

    $component->call('toggleRow', $posts[1]->id)
        ->assertSet('selected', [(string) $posts[0]->id, (string) $posts[1]->id]);

    expect($component->instance()->isPageSelected())->toBeTrue()
        ->and($component->instance()->isPageIndeterminate())->toBeFalse();

    $component->call('toggleSelectPage')
        ->assertSet('selected', []);

    expect($component->instance()->isPageSelected())->toBeFalse();

    $component->call('toggleSelectPage')
        ->assertSet('selected', [(string) $posts[0]->id, (string) $posts[1]->id]);

    $component->call('selectAllMatching')
        ->assertSet('selectAllMatching', true)
        ->assertSet('selected', [])
        ->assertSet('excludedKeys', []);

    expect($component->instance()->getSelectionCount())->toBe(4)
        ->and($component->instance()->isPageSelected())->toBeTrue()
        ->and($component->instance()->canSelectAllMatching())->toBeFalse();

    // Exclude a row while in all-matching mode.
    $component->call('toggleRow', $posts[0]->id)
        ->assertSet('excludedKeys', [(string) $posts[0]->id]);
    expect($component->instance()->isRowSelected($posts[0]->id))->toBeFalse()
        ->and($component->instance()->getSelectionCount())->toBe(3)
        ->and($component->instance()->isPageIndeterminate())->toBeTrue();

    // Re-including the row removes it from exclusions.
    $component->call('toggleRow', $posts[0]->id)
        ->assertSet('excludedKeys', []);

    // Deselect all on the page while all-matching.
    $component->call('toggleSelectPage')
        ->assertSet('excludedKeys', [(string) $posts[0]->id, (string) $posts[1]->id]);
    expect($component->instance()->isPageSelected())->toBeFalse()
        ->and($component->instance()->isPageIndeterminate())->toBeFalse();

    // Selecting the page again re-includes it.
    $component->call('toggleSelectPage')
        ->assertSet('excludedKeys', []);

    $component->call('clearSelection')
        ->assertSet('selectAllMatching', false)
        ->assertSet('selected', []);
});

it('respects the maximum selection key limit', function () {
    $posts = seedSelectionPosts(4);
    config()->set('livewire-datatable.selection.max_keys', 2);

    $component = lwTest(DataTable::class, selectionParams());

    $component->call('toggleRow', $posts[0]->id)
        ->call('toggleRow', $posts[1]->id);

    // Third row on page requires page 2; go to page 2 and try to add.
    $component->set('page', 2)->call('toggleRow', $posts[2]->id);
    expect($component->get('selected'))->toHaveCount(2);

    $component->call('clearSelection')
        ->call('toggleSelectPage');
    expect($component->get('selected'))->toHaveCount(2);

    config()->set('livewire-datatable.selection.max_keys', 0);
    $component->call('clearSelection')
        ->call('toggleSelectPage');
    expect($component->get('selected'))->toHaveCount(1);
});

it('ignores page toggles when the page is empty', function () {
    lwTest(DataTable::class, selectionParams())
        ->set('search', 'no-matching-title')
        ->call('toggleSelectPage')
        ->assertSet('selected', []);

    expect(true)->toBeTrue();
});

it('ignores selectAllMatching when there is no model or no rows', function () {
    lwTest(DataTable::class, selectionParams())->call('selectAllMatching')
        ->assertSet('selectAllMatching', false);

    $table = new DataTable;
    $table->model = null;
    $table->selectAllMatching = false;
    $table->selected = [];
    $table->selectAllMatching();

    expect($table->selectAllMatching)->toBeFalse();
});

it('computes totals for regular, simple pagination, and failing queries', function () {
    $posts = seedSelectionPosts(4);

    $component = lwTest(DataTable::class, selectionParams());
    expect($component->instance()->getTotalCount())->toBe(4)
        ->and($component->instance()->canSelectAllMatching())->toBeFalse();

    // Select one row so selecting all matching becomes available.
    $component->call('toggleRow', $posts[0]->id);
    expect($component->instance()->canSelectAllMatching())->toBeTrue();

    config()->set('livewire-datatable.default_pagination', 'simplePaginate');
    $simple = lwTest(DataTable::class, selectionParams());
    expect($simple->instance()->getTotalCount())->toBe(4)
        ->and($simple->get('totals'))->toBe(4);

    $broken = new DataTable;
    $broken->model = 'NotExistsModel';
    $broken->searchable = [];
    $broken->sortable = [];
    $broken->columns = ['id' => 'ID'];
    $broken->features = [];

    expect($broken->getTotalCount())->toBe(0);
});

it('clears selection on query change depending on config', function () {
    seedSelectionPosts(4);

    $component = lwTest(DataTable::class, selectionParams())
        ->call('toggleRow', 1);
    expect($component->get('selected'))->toHaveCount(1);

    $component->set('search', 'Post');
    expect($component->get('selected'))->toBe([]);

    config()->set('livewire-datatable.selection.clear_on_query_change', false);
    $component->call('toggleRow', 1)
        ->set('search', 'Post 1');
    expect($component->get('selected'))->toHaveCount(1);
});

it('respects selection dispatch configuration', function () {
    seedSelectionPosts(4);

    config()->set('livewire-datatable.selection.dispatch', 'manual');

    $component = lwTest(DataTable::class, selectionParams());
    $component->call('toggleRow', 1)
        ->assertNotDispatched('datatable-selection-changed');

    $component->call('notifySelection')
        ->assertDispatched('datatable-selection-changed');

    $component->call('clearSelection')
        ->assertDispatched('datatable-selection-changed');

    config()->set('livewire-datatable.selection.event', '');
    $component->call('notifySelection')
        ->assertNotDispatched('datatable-selection-changed');

    config()->set('livewire-datatable.selection.event', 'custom-selection-event');
    $component->call('notifySelection')
        ->assertDispatched('custom-selection-event');
});

it('builds selection payloads in keys mode with context', function () {
    seedSelectionPosts(2);

    $component = lwTest(DataTable::class, selectionParams());
    $component->call('toggleRow', 1);
    $instance = $component->instance();

    $instance->search = 'Post';
    $instance->filterDataSearch = true;
    $instance->filterBy = ['title'];
    $instance->query = ['Post'];
    $instance->dateFilterEnabled = true;
    $instance->dateFilterColumn = 'published_at';
    $instance->dateFilterStart = '2026-01-01';
    $instance->dateFilterEnd = '2026-12-31';

    $payload = $instance->getSelectionPayload();

    expect($payload['table'])->toBe($instance->getId())
        ->and($payload['rowKey'])->toBe('id')
        ->and($payload['keys'])->toBe(['1'])
        ->and($payload['allMatching'])->toBeFalse()
        ->and($payload['except'])->toBe([])
        ->and($payload['count'])->toBe(1)
        ->and($payload['truncated'])->toBeFalse()
        ->and($payload['context']['search'])->toBe('Post')
        ->and($payload['context']['filter'])->toBe(['columns' => ['title'], 'values' => ['Post']])
        ->and($payload['context']['date'])->toBe([
            'column' => 'published_at',
            'start' => '2026-01-01',
            'end' => '2026-12-31',
        ])
        ->and($payload['context']['sort'])->toBe(['field' => 'id', 'direction' => 'asc'])
        ->and($payload)->not->toHaveKey('rows');

    // Disabled features remove filter and date context.
    $instance->features = ['advanced_filter' => false, 'date_range' => false];
    $payload = $instance->getSelectionPayload();
    expect($payload['context']['filter'])->toBeNull()
        ->and($payload['context']['date'])->toBeNull();

    // Retrieve the component id without a running test context.
    $table = new DataTable;
    $table->rowKey = null;
    $table->selected = [];
    $table->excludedKeys = [];
    $table->features = [];

    $payload = $table->getSelectionPayload();
    expect($payload['rowKey'])->toBe('id')
        ->and($payload['keys'])->toBe([])
        ->and($payload['context']['filter'])->toBeNull();
});

it('truncates selection payload keys and exclusions', function () {
    $instance = lwTest(DataTable::class, selectionParams())->instance();
    config()->set('livewire-datatable.selection.max_keys', 2);

    $instance->selected = ['1', '2', '3'];
    $payload = $instance->getSelectionPayload();
    expect($payload['keys'])->toBe(['1', '2'])
        ->and($payload['truncated'])->toBeTrue();

    $instance->selectAllMatching = true;
    $instance->excludedKeys = ['1', '2', '3'];
    $payload = $instance->getSelectionPayload();
    expect($payload['except'])->toBe(['1', '2'])
        ->and($payload['truncated'])->toBeTrue();
});

it('includes selected rows in rows and both payload modes', function () {
    $user = createUser(['name' => 'Amy']);
    $post = createPost($user, ['title' => 'First']);
    createPost($user, ['title' => 'Second']);

    config()->set('livewire-datatable.selection.payload', 'rows');

    $component = lwTest(DataTable::class, selectionParams([
        'columns' => [
            'select' => 'Select',
            'title' => 'Title',
            'user.name' => 'Author',
            'actions' => 'Actions',
        ],
    ]));
    $component->call('toggleRow', $post->id);
    $instance = $component->instance();

    $payload = $instance->getSelectionPayload();
    expect($payload['rows'])->toHaveCount(1)
        ->and($payload['rows'][0]['key'])->toBe((string) $post->id)
        ->and($payload['rows'][0]['values'])->toHaveKey('title', 'First')
        ->and($payload['rows'][0]['values'])->toHaveKey('user.name', 'Amy')
        ->and($payload['rows'][0]['values'])->toHaveKey('id', (string) $post->id)
        ->and($payload['truncated'])->toBeFalse();

    config()->set('livewire-datatable.selection.payload', 'both');
    config()->set('livewire-datatable.selection.columns', ['title']);
    $payload = $instance->getSelectionPayload();
    expect($payload)->toHaveKey('keys')
        ->and($payload['rows'][0]['values'])->toBe(['title' => 'First', 'id' => (string) $post->id]);

    // All-matching payloads do not enumerate rows.
    $instance->selectAllMatching = true;
    $payload = $instance->getSelectionPayload();
    expect($payload['rows'])->toBe([])
        ->and($payload['truncated'])->toBeTrue();
});

it('handles empty and truncated row payloads', function () {
    $posts = seedSelectionPosts(3);
    config()->set('livewire-datatable.selection.payload', 'rows');

    $component = lwTest(DataTable::class, selectionParams());
    $instance = $component->instance();

    $payload = $instance->getSelectionPayload();
    expect($payload['rows'])->toBe([])
        ->and($payload['truncated'])->toBeFalse();

    config()->set('livewire-datatable.selection.max_rows', 1);
    $instance->selected = [(string) $posts[0]->id, (string) $posts[1]->id];
    $payload = $instance->getSelectionPayload();
    expect($payload['rows'])->toHaveCount(1)
        ->and($payload['truncated'])->toBeTrue();

    // Max rows of zero falls back to one.
    config()->set('livewire-datatable.selection.max_rows', 0);
    $payload = $instance->getSelectionPayload();
    expect($payload['rows'])->toHaveCount(1);

    // Dotted row keys resolve from the current page items.
    config()->set('livewire-datatable.selection.max_rows', 100);
    $instance->rowKey = 'user.name';
    $instance->selected = ['Amy', 'Missing'];
    $payload = $instance->getSelectionPayload();
    expect($payload['rows'])->toHaveCount(1)
        ->and($payload['rows'][0]['key'])->toBe('Amy')
        ->and($payload['truncated'])->toBeTrue();

    // A null model uses the page item lookup too.
    $component2 = lwTest(DataTable::class, selectionParams());
    $component2->call('toggleRow', $posts[0]->id);
    $instance2 = $component2->instance();
    $instance2->model = null;
    $payload = $instance2->getSelectionPayload();
    expect($payload['rows'])->toHaveCount(1);
});

it('renders selection controls and updates checked state', function () {
    $posts = seedSelectionPosts(2);

    $component = lwTest(DataTable::class, selectionParams());
    $component->assertSeeHtml('toggleSelectPage')
        ->assertSeeHtml('wire:click="toggleRow('.$posts[0]->id.')"');

    $component->call('toggleRow', $posts[0]->id);
    expect($component->html())->toContain('selection-row-'.$posts[0]->id.'-checked')
        ->and($component->html())->toContain('1 selected')
        ->and($component->html())->toContain('Select all 2 matching')
        ->and($component->html())->toContain('Clear');

    $component->call('selectAllMatching');
    expect($component->html())->toContain('All 2 matching rows selected');
});
