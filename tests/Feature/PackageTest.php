<?php

use Barryvdh\DomPDF\Facade\Pdf;
use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\LivewireDatatableFacade;
use Developerawam\LivewireDatatable\LivewireDatatableServiceProvider;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

it('exposes the facade version', function () {
    expect(LivewireDatatableFacade::version())->toBe('2.3.1');
});

it('merges the package configuration and registers facade aliases', function () {
    expect(config('livewire-datatable.per_page'))->not->toBeNull()
        ->and(config('livewire-datatable.export.types'))->toBe(['excel', 'pdf'])
        ->and(config('livewire-datatable.selection.dispatch'))->toBe('change')
        ->and(app()->isAlias(Excel::class))->toBeTrue()
        ->and(app()->isAlias(Pdf::class))->toBeTrue();
});

it('publishes views and config for console commands', function () {
    $configPaths = LivewireDatatableServiceProvider::pathsToPublish(
        LivewireDatatableServiceProvider::class,
        'livewire-datatable-config'
    );
    $viewPaths = LivewireDatatableServiceProvider::pathsToPublish(
        LivewireDatatableServiceProvider::class,
        'livewire-datatable-views'
    );

    expect($configPaths)->not->toBeEmpty()
        ->and($viewPaths)->not->toBeEmpty()
        ->and(array_key_first($configPaths))->toContain('config/livewire-datatable.php')
        ->and(array_key_first($viewPaths))->toContain('resources/views');
});

it('registers the package views, namespace and livewire component', function () {
    expect(View::getFinder()->getHints())->toHaveKey('livewire-datatable');

    $finder = app('livewire.finder');
    expect($finder->resolveClassComponentClassName('livewire-datatable'))->toBe(DataTable::class);
});

it('resolves the component through its registered alias', function () {
    $user = createUser();
    createPost($user, ['title' => 'Alias Post']);

    lwTest('livewire-datatable', [
        'model' => Post::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ])
        ->assertOk()
        ->assertSee('Alias Post');
});
