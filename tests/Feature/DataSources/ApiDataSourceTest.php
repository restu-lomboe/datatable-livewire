<?php

use Developerawam\LivewireDatatable\DataSources\ApiDataSource;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

function makeApiSource(array $config, array|Closure $responses = []): array
{
    $source = new ApiDataSource($config);
    $http = new HttpFactory;

    if ($responses instanceof Closure) {
        $responses($http);
    } else {
        $http->fake($responses);
    }

    (new ReflectionProperty($source, 'http'))->setValue($source, $http);

    return [$source, $http];
}

it('formats api responses into a length aware paginator', function () {
    [$source, $http] = makeApiSource(
        ['url' => 'https://api.test/posts', 'per_page' => 2, 'current_page' => 1],
        ['https://api.test/posts*' => HttpFactory::response([
            'data' => [
                ['id' => 1, 'title' => 'One'],
                ['id' => 2, 'title' => 'Two'],
            ],
            'total' => 5,
            'per_page' => 2,
            'current_page' => 1,
        ])]
    );

    $result = $source->getData(['search' => 'on', 'sort_field' => 'title', 'sort_direction' => 'asc']);

    expect($result)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($result->total())->toBe(5)
        ->and($result->perPage())->toBe(2)
        ->and($result->currentPage())->toBe(1)
        ->and($result->items()[0])->toBeObject()
        ->and($result->items()[0]->title)->toBe('One');

    $http->assertSent(function ($request) {
        return str_starts_with($request->url(), 'https://api.test/posts')
            && $request['search'] === 'on'
            && $request['sort'] === 'title'
            && $request['direction'] === 'asc'
            && $request['per_page'] == 2
            && $request['page'] == 1;
    });
});

it('supports custom api configuration keys, response key, headers, query params, and method', function () {
    [$source, $http] = makeApiSource(
        [
            'url' => 'https://api.test/items',
            'method' => 'POST',
            'headers' => ['X-Token' => 'secret'],
            'query_params' => ['filter' => 'active'],
            'response_key' => 'payload',
            'data_key' => 'records',
            'total_key' => 'count',
            'search_param' => 'q',
            'sort_param' => 'order',
            'sort_direction_param' => 'dir',
            'per_page_param' => 'limit',
            'page_param' => 'p',
            'current_page_param' => 'current',
            'per_page' => 3,
            'current_page' => 2,
        ],
        ['https://api.test/items*' => HttpFactory::response([
            'payload' => [
                'records' => [['id' => 9, 'name' => 'Nine']],
                'count' => 4,
                'limit' => 3,
                'current' => 2,
            ],
        ])]
    );

    $result = $source->getData(['search' => 'ni', 'sort_field' => 'name', 'sort_direction' => 'desc']);

    expect($result->total())->toBe(4)
        ->and($result->perPage())->toBe(3)
        ->and($result->currentPage())->toBe(2)
        ->and($result->items()[0]->name)->toBe('Nine');

    $http->assertSent(function ($request) {
        return $request->method() === 'POST'
            && $request->hasHeader('X-Token', 'secret')
            && $request['filter'] === 'active'
            && $request['q'] === 'ni'
            && $request['order'] === 'name'
            && $request['dir'] === 'desc'
            && $request['limit'] === 3
            && $request['p'] === 2;
    });
});

it('requests all records in two calls when per page is all', function () {
    [$source, $http] = makeApiSource(
        ['url' => 'https://api.test/posts', 'per_page' => 10],
        fn (HttpFactory $http) => $http->fake(['https://api.test/posts*' => $http->sequence()
            ->push([
                'data' => [],
                'total' => 3,
                'per_page' => 1,
                'current_page' => 1,
            ])
            ->push([
                'data' => [
                    ['id' => 1],
                    ['id' => 2],
                    ['id' => 3],
                ],
                'total' => 3,
                'per_page' => 3,
                'current_page' => 1,
            ])])
    );

    $result = $source->getData(['per_page' => 'all']);

    expect($result->total())->toBe(3)
        ->and($result->count())->toBe(3);

    $recorded = $http->recorded();
    expect($recorded)->toHaveCount(2)
        ->and($recorded[0][0]->url())->toContain('per_page=1')
        ->and($recorded[1][0]->url())->toContain('per_page=3');
});

it('uses a per page of one when an all-records count request returns zero', function () {
    [$source, $http] = makeApiSource(
        ['url' => 'https://api.test/posts'],
        fn (HttpFactory $http) => $http->fake(['https://api.test/posts*' => $http->sequence()
            ->push(['data' => [], 'total' => 0, 'per_page' => 1, 'current_page' => 1])
            ->push(['data' => [], 'total' => 0, 'per_page' => 1, 'current_page' => 1])])
    );

    $result = $source->getData(['per_page' => -1]);

    expect($result->total())->toBe(0);
    expect($http->recorded()[1][0]->url())->toContain('per_page=1');
});

it('supports simple pagination for api sources', function () {
    config()->set('livewire-datatable.default_pagination', 'simplePaginate');

    [$source] = makeApiSource(
        ['url' => 'https://api.test/posts', 'per_page' => 2],
        ['https://api.test/posts*' => HttpFactory::response([
            'data' => [['id' => 1], ['id' => 2]],
            'total' => 5,
            'per_page' => 2,
            'current_page' => 1,
        ])]
    );

    $result = $source->getData();

    expect($result)->toBeInstanceOf(Paginator::class)
        ->and($result->total)->toBe(5)
        ->and($result->hasMorePages())->toBeTrue();

    [$source] = makeApiSource(
        ['url' => 'https://api.test/posts', 'per_page' => 2],
        ['https://api.test/posts*' => HttpFactory::response([
            'data' => [['id' => 5]],
            'total' => 5,
            'per_page' => 2,
            'current_page' => 3,
        ])]
    );

    $lastPage = $source->getData(['page' => 3]);
    expect($lastPage->hasMorePages())->toBeFalse();
});

it('provides standalone search and sort api requests', function () {
    [$source, $http] = makeApiSource(
        ['url' => 'https://api.test/posts', 'per_page' => 5],
        fn (HttpFactory $http) => $http->fake(['https://api.test/posts*' => $http->sequence()
            ->push(['data' => [['id' => 1, 'title' => 'Found']]])
            ->push(['data' => [['id' => 2, 'title' => 'Sorted']]])
            ->push(['other' => true])])
    );

    expect($source->search('found')->pluck('title')->all())->toBe(['Found']);
    expect($source->sort('title', 'desc')->pluck('title')->all())->toBe(['Sorted']);
    expect($source->search('missing')->all())->toBe([]);

    $http->assertSent(fn ($request) => str_contains($request->url(), 'search=found'));
    $http->assertSent(fn ($request) => str_contains($request->url(), 'sort=title') && str_contains($request->url(), 'direction=desc'));
});

it('throws when the api request fails', function () {
    [$source] = makeApiSource(
        ['url' => 'https://api.test/posts'],
        ['https://api.test/posts*' => HttpFactory::response('Server error', 500)]
    );

    expect(fn () => $source->getData())->toThrow(RuntimeException::class, 'API request failed: Server error');
});

it('can be created with the static make factory', function () {
    expect(ApiDataSource::make(['url' => 'https://api.test']))->toBeInstanceOf(ApiDataSource::class);
});
