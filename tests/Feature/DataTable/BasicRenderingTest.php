<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\EagerPost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Illuminate\Support\Facades\View;

it('renders columns, rows, sorting buttons and pagination for a model', function () {
    $user = createUser();
    createPost($user, ['title' => 'First Post']);
    createPost($user, ['title' => 'Second Post']);

    lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => [
            'id' => 'ID',
            'title' => 'Title',
            'user.name' => 'Author',
        ],
        'searchable' => ['title'],
    ])
        ->assertOk()
        ->assertSee('ID')
        ->assertSee('Title')
        ->assertSee('Author')
        ->assertSee('First Post')
        ->assertSee('Second Post')
        ->assertSeeHtml('wire:click="sortBy(\'title\')"')
        ->assertDontSee('No records found.');
});

it('renders an empty state when no records match', function () {
    lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ])
        ->assertOk()
        ->assertSee('No records');
});

it('escapes model values in rendered cells', function () {
    $user = createUser();
    createPost($user, ['title' => '<b>Unsafe</b><script>alert(1)</script>']);

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ])->assertOk();

    $html = $component->html();
    expect($html)->toContain('&lt;b&gt;Unsafe&lt;/b&gt;&lt;script&gt;alert(1)&lt;/script&gt;')
        ->and($html)->not->toContain('<script>alert(1)</script>');
});

it('renders custom cell views and falls back when a custom view is missing', function () {
    View::addLocation(__DIR__.'/../../Fixtures/views');

    $user = createUser();
    createPost($user, ['title' => 'Custom Title', 'body' => 'Raw Body']);

    lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title', 'body' => 'Body'],
        'customColumns' => [
            'title' => 'custom-title',
            'body' => 'missing-custom-view',
        ],
    ])
        ->assertSeeHtml('<span class="custom-title">Custom Title</span>')
        ->assertSee('Raw Body');
});

it('renders sequential row numbers and handles sorting by no', function () {
    $user = createUser();
    createPost($user, ['title' => 'Older']);
    createPost($user, ['title' => 'Newer']);

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['no' => 'No', 'title' => 'Title'],
        'defaultSortField' => 'id',
        'defaultSortDirection' => 'asc',
        'perPage' => 1,
    ])->assertSee('Older');

    $component->call('sortBy', 'no')
        ->assertSet('sortField', 'no')
        ->assertSet('sortDirection', 'asc');

    $component->call('sortBy', 'no')
        ->assertSet('sortField', 'no')
        ->assertSet('sortDirection', 'desc');

    $component->set('page', 2);
    $component->assertSee('Older');
});

it('supports simple pagination rendering and no column totals', function () {
    config()->set('livewire-datatable.default_pagination', 'simplePaginate');

    $user = createUser();
    foreach (range(1, 5) as $i) {
        createPost($user, ['title' => 'Post '.$i]);
    }

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['no' => 'No', 'title' => 'Title'],
        'perPage' => 2,
        'defaultSortField' => 'id',
        'defaultSortDirection' => 'desc',
    ]);

    $component->call('sortBy', 'no')
        ->assertSet('sortField', 'no')
        ->assertSet('sortDirection', 'asc')
        ->call('sortBy', 'no')
        ->assertSet('sortDirection', 'desc')
        ->assertSee('Post 5');
});

it('merges theme configuration and builds semantic classes', function () {
    config()->set('livewire-datatable.theme.table', 'configured-table');

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'theme' => ['td' => 'custom-td'],
    ]);

    $instance = $component->instance();

    expect($instance->getClass('table'))->toBe('lwd-table configured-table')
        ->and($instance->getClass('td'))->toBe('lwd-td custom-td')
        ->and($instance->getClass('unknown'))->toBe('lwd-unknown');

    $component->assertSeeHtml('configured-table')
        ->assertSeeHtml('custom-td');
});

it('supports responsive scroll and cards modes', function () {
    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ]);

    expect($component->get('responsiveMode'))->toBe('scroll');
    $component->assertSeeHtml('data-responsive-mode="scroll"');

    lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'responsiveMode' => 'cards',
    ])
        ->assertSet('responsiveMode', 'cards')
        ->assertSeeHtml('data-responsive-mode="cards"')
        ->assertSeeHtml('lwd-table_wrapper_cards');
});

it('reads the default responsive mode from config', function () {
    config()->set('livewire-datatable.responsive.mode', 'cards');

    lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ])->assertSet('responsiveMode', 'cards');
});

it('renders the lazy placeholder view', function () {
    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ]);

    expect($component->instance()->placeholder()->render())->toContain('lwd-placeholder');
});

it('initializes pagination options and normalizes per page values', function () {
    config()->set('livewire-datatable.per_page_options', [25, 50]);
    config()->set('livewire-datatable.per_page', 25);

    $fromConfig = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ]);
    expect($fromConfig->get('perPage'))->toBe(25)
        ->and($fromConfig->get('pageOptions'))->toBe([25, 50]);

    $custom = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'perPage' => 7,
    ]);
    expect($custom->get('perPage'))->toBe(7)
        ->and($custom->get('pageOptions'))->toBe([7, 25, 50]);

    $all = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'perPage' => 'all',
    ]);
    expect($all->get('perPage'))->toBe('all')
        ->and($all->get('pageOptions'))->toBe([25, 50, 'all']);

    $minusOne = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'perPage' => -1,
    ]);
    expect($minusOne->get('perPage'))->toBe('all');

    $invalid = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'perPage' => 0,
    ]);
    expect($invalid->get('perPage'))->toBe(25);

    $invalidDefault = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'perPage' => 'not-a-number',
    ]);
    expect($invalidDefault->get('perPage'))->toBe(25);

    config()->set('livewire-datatable.per_page_options', []);
    $fallbackOptions = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ]);
    expect($fallbackOptions->get('pageOptions'))->toContain(10);
});

it('normalizes the per page default from config', function () {
    config()->set('livewire-datatable.per_page', 'all');

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ]);

    expect($component->get('perPage'))->toBe('all');
});

it('filters rows with global search across columns and relations', function () {
    $parent = createCategory(['name' => 'Tech']);
    $child = createCategory(['name' => 'Laptops', 'parent_id' => $parent->id]);
    $amy = createUser(['name' => 'Amy Writer']);
    $bob = createUser(['name' => 'Bob Writer']);
    createPost($amy, ['title' => 'Alpha Guide', 'category_id' => $child->id]);
    createPost($bob, ['title' => 'Beta News', 'category_id' => $child->id]);

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title', 'user.name' => 'Author'],
        'searchable' => ['title', 'user.name'],
    ]);

    $component->set('search', 'Alpha')
        ->assertSee('Alpha Guide')
        ->assertDontSee('Beta News');

    $component->set('search', 'Bob')
        ->assertSee('Beta News')
        ->assertDontSee('Alpha Guide');

    lwTest(DataTable::class, [
        'model' => EagerPost::class,
        'columns' => ['title' => 'Title'],
        'searchable' => ['title', 'category.parent.name'],
    ])->set('search', 'Tech')
        ->assertSee('Alpha Guide')
        ->assertSee('Beta News');
});

it('resets pagination when searching and changing per page', function () {
    $user = createUser();
    foreach (range(1, 6) as $i) {
        createPost($user, ['title' => 'Post '.$i]);
    }

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
        'searchable' => ['title'],
        'perPage' => 2,
    ]);

    $component->set('page', 2)->assertSet('page', 2);
    $component->set('search', 'Post')->assertSet('page', 1);
    $component->set('page', 2)->set('perPage', 3)->assertSet('page', 1);
    $component->set('page', 2)->call('resetTable')->assertSet('page', 1);
});

it('sorts columns, toggles direction, and ignores unsortable columns', function () {
    $zoe = createUser(['name' => 'Zoe']);
    $amy = createUser(['name' => 'Amy']);
    createPost($zoe, ['title' => 'B post']);
    createPost($amy, ['title' => 'A post']);

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title', 'user.name' => 'Author'],
        'unsortable' => ['title'],
        'defaultSortField' => 'id',
        'defaultSortDirection' => 'asc',
    ]);

    $component->assertDontSeeHtml('wire:click="sortBy(\'title\')"')
        ->assertSeeHtml('wire:click="sortBy(\'user.name\')"');

    $component->call('sortBy', 'title')
        ->assertSet('sortField', 'title')
        ->assertSet('sortDirection', 'asc');

    $component->call('sortBy', 'user.name')
        ->assertSet('sortField', 'user.name')
        ->assertSet('sortDirection', 'asc');

    $component->assertSeeInOrder(['A post', 'B post']);

    $component->call('sortBy', 'user.name')
        ->assertSet('sortDirection', 'desc');

    $component->assertSeeInOrder(['B post', 'A post']);
});

it('exposes the configured search debounce value', function () {
    config()->set('livewire-datatable.search_debounce', 500);

    $component = lwTest(DataTable::class, [
        'model' => Post::class,
        'columns' => ['title' => 'Title'],
    ]);

    expect($component->instance()->searchDebounce())->toBe(500);
});
