<?php

use Developerawam\LivewireDatatable\DataSources\ApiResponseFormatter;

it('formats standard api responses', function () {
    $formatter = new ApiResponseFormatter;

    $result = $formatter->format([
        'data' => [
            ['id' => 1, 'name' => 'One'],
            (object) ['id' => 2, 'name' => 'Two'],
        ],
        'total' => 10,
        'per_page' => 2,
        'current_page' => 3,
    ]);

    expect($result['data'])->toHaveCount(2)
        ->and($result['data'][0])->toBeObject()
        ->and($result['data'][0]->name)->toBe('One')
        ->and($result['data'][1])->toBeObject()
        ->and($result['meta']['total'])->toBe(10)
        ->and($result['meta']['per_page'])->toBe(2)
        ->and($result['meta']['current_page'])->toBe(3)
        ->and($result['meta']['last_page'])->toBe(5)
        ->and($result['meta']['from'])->toBe(5)
        ->and($result['meta']['to'])->toBe(6);
});

it('formats nested response keys and custom keys', function () {
    $formatter = ApiResponseFormatter::make([
        'response_key' => 'result',
        'data_key' => 'items',
        'total_key' => 'total_count',
        'per_page_key' => 'size',
        'current_page_key' => 'page',
    ]);

    $result = $formatter->format([
        'result' => [
            'items' => [['id' => 1]],
            'total_count' => 1,
            'size' => 10,
            'page' => 1,
        ],
    ]);

    expect($result['data'])->toHaveCount(1)
        ->and($result['meta']['total'])->toBe(1)
        ->and($result['meta']['last_page'])->toBe(1);
});

it('handles missing and all per page metadata', function () {
    $formatter = new ApiResponseFormatter;

    $missing = $formatter->format([]);
    expect($missing['data'])->toHaveCount(0)
        ->and($missing['meta']['total'])->toBe(0)
        ->and($missing['meta']['per_page'])->toBe(0)
        ->and($missing['meta']['current_page'])->toBe(1)
        ->and($missing['meta']['last_page'])->toBe(1)
        ->and($missing['meta']['from'])->toBe(1)
        ->and($missing['meta']['to'])->toBe(0);

    $all = $formatter->format([
        'data' => [['id' => 1], ['id' => 2]],
        'total' => 2,
        'per_page' => 'all',
        'current_page' => 4,
    ]);

    expect($all['meta']['per_page'])->toBe(2)
        ->and($all['meta']['current_page'])->toBe(1)
        ->and($all['meta']['last_page'])->toBe(1)
        ->and($all['meta']['from'])->toBe(1)
        ->and($all['meta']['to'])->toBe(2);

    $nullPerPage = $formatter->format([
        'data' => [],
        'total' => 0,
        'per_page' => null,
    ]);
    expect($nullPerPage['meta']['per_page'])->toBe(0);
});

it('returns an empty formatted response for a missing response key', function () {
    $formatter = new ApiResponseFormatter(['response_key' => 'missing']);

    $result = $formatter->format(['data' => [['id' => 1]]]);

    expect($result['data'])->toHaveCount(0)
        ->and($result['meta']['total'])->toBe(0);
});
