<?php

use Developerawam\LivewireDatatable\Exports\ExportRowHighlighter;

it('has no conditions when constructed empty or without styles', function () {
    expect((new ExportRowHighlighter)->hasConditions())->toBeFalse()
        ->and((new ExportRowHighlighter(['column' => 'status', 'value' => 'active']))->hasConditions())->toBeFalse()
        ->and((new ExportRowHighlighter(['column' => 'status', 'value' => 'active'], []))->hasConditions())->toBeFalse()
        ->and((new ExportRowHighlighter([], ['#FF0000']))->hasConditions())->toBeFalse();
});

it('supports flat single rules and rule lists with flat styles', function () {
    $fromRule = new ExportRowHighlighter(
        ['column' => 'status', 'operator' => '=', 'value' => 'active'],
        ['#0f0']
    );
    expect($fromRule->hasConditions())->toBeTrue()
        ->and($fromRule->backgroundColorFor(['status' => 'active']))->toBe('#00FF00')
        ->and($fromRule->backgroundColorFor(['status' => 'inactive']))->toBeNull();

    $ruleList = new ExportRowHighlighter(
        [
            ['column' => 'views', 'operator' => '>', 'value' => 100],
            ['field' => 'status', 'operator' => 'equals', 'value' => 'featured'],
        ],
        ['background_color' => '#80ff0000']
    );
    expect($ruleList->backgroundColorFor(['views' => 101, 'status' => 'draft']))->toBe('#FF0000')
        ->and($ruleList->backgroundColorFor(['views' => 10, 'status' => 'featured']))->toBe('#FF0000')
        ->and($ruleList->backgroundColorFor(['views' => 10, 'status' => 'draft']))->toBeNull();
});

it('supports named condition groups with named, default, and single styles', function () {
    $highlighter = new ExportRowHighlighter(
        [
            'urgent' => [
                'match' => 'all',
                'rules' => [
                    ['key' => 'priority', 'operator' => 'gte', 'value' => 8],
                    ['column' => 'status', 'operator' => '!=', 'value' => 'closed'],
                ],
            ],
            'warning' => ['column' => 'status', 'operator' => 'in', 'value' => ['pending', 'review']],
            'ignored' => ['not-a-rule' => true],
            'empty' => ['rules' => []],
        ],
        [
            'urgent' => ['background' => '#f00'],
            'warning' => '#ffcc00',
        ]
    );

    expect($highlighter->backgroundColorFor(['priority' => 9, 'status' => 'open']))->toBe('#FF0000')
        ->and($highlighter->backgroundColorFor(['priority' => 2, 'status' => 'pending']))->toBe('#FFCC00')
        ->and($highlighter->backgroundColorFor(['priority' => 2, 'status' => 'closed']))->toBeNull();

    $defaultStyle = new ExportRowHighlighter(
        ['group' => ['match' => 'all', 'rules' => [['column' => 'active', 'value' => true]]]],
        ['default' => ['bg' => '#123456']]
    );
    expect($defaultStyle->backgroundColorFor(['active' => true]))->toBe('#123456');

    $singleFallback = new ExportRowHighlighter(
        ['group' => ['rules' => [['column' => 'active', 'value' => true]]]],
        [['fill_color' => '#abcdef']]
    );
    expect($singleFallback->backgroundColorFor(['active' => true]))->toBe('#ABCDEF');

    $missingStyle = new ExportRowHighlighter(
        ['group' => ['column' => 'active', 'value' => true]],
        ['other' => '#000000']
    );
    expect($missingStyle->hasConditions())->toBeFalse();
});

it('normalizes style inputs and ignores invalid colors', function () {
    $shorthand = new ExportRowHighlighter(['column' => 'a', 'value' => 1], ['fill' => '#abc']);
    expect($shorthand->backgroundColorFor(['a' => 1]))->toBe('#AABBCC');

    $plainList = new ExportRowHighlighter(['column' => 'a', 'value' => 1], ['#fff']);
    expect($plainList->backgroundColorFor(['a' => 1]))->toBe('#FFFFFF');

    $singleArrayList = new ExportRowHighlighter(['column' => 'a', 'value' => 1], [['fill' => '#000']]);
    expect($singleArrayList->backgroundColorFor(['a' => 1]))->toBe('#000000');

    $invalid = new ExportRowHighlighter(['column' => 'a', 'value' => 1], ['not-a-color']);
    expect($invalid->hasConditions())->toBeFalse();

    $invalidArray = new ExportRowHighlighter(['column' => 'a', 'value' => 1], ['background' => 123]);
    expect($invalidArray->hasConditions())->toBeFalse();

    $emptyStyle = new ExportRowHighlighter(
        ['group' => ['column' => 'a', 'value' => 1]],
        ['group' => ['background' => 'nope']]
    );
    expect($emptyStyle->hasConditions())->toBeFalse();

    $numericStyle = new ExportRowHighlighter(
        ['group' => ['column' => 'a', 'value' => 1]],
        ['group' => 123]
    );
    expect($numericStyle->hasConditions())->toBeFalse();
});

it('evaluates comparison operators', function () {
    $cases = [
        [['operator' => '=', 'value' => 'Active'], ['status' => ' active '], true],
        [['operator' => '==', 'value' => 1], ['status' => true], true],
        [['operator' => 'eq', 'value' => 'yes'], ['status' => 1], true],
        [['operator' => 'equals', 'value' => '0'], ['status' => 'no'], true],
        [['operator' => 'is', 'value' => null], ['status' => ''], true],
        [['operator' => '=', 'value' => null], ['status' => null], true],
        [['operator' => '=', 'value' => 'x'], ['status' => null], false],
        [['operator' => '=', 'value' => ['a']], ['status' => ['a']], true],
        [['operator' => '=', 'value' => ['a']], ['status' => ['b']], false],
        [['operator' => '=', 'value' => 10], ['status' => '10.0'], true],
        [['operator' => '!=', 'value' => 'active'], ['status' => 'inactive'], true],
        [['operator' => '<>', 'value' => 'active'], ['status' => 'active'], false],
        [['operator' => 'ne', 'value' => 2], ['status' => 3], true],
        [['operator' => 'not_equals', 'value' => 'a'], ['status' => 'b'], true],
        [['operator' => 'not equals', 'value' => 'a'], ['status' => 'a'], false],
        [['operator' => '>', 'value' => 5], ['status' => 6], true],
        [['operator' => 'gt', 'value' => 5], ['status' => 4], false],
        [['operator' => '>=', 'value' => 5], ['status' => 5], true],
        [['operator' => 'gte', 'value' => 5], ['status' => '5'], true],
        [['operator' => '<', 'value' => 5], ['status' => 4], true],
        [['operator' => 'lt', 'value' => 5], ['status' => 5], false],
        [['operator' => '<=', 'value' => 5], ['status' => 5], true],
        [['operator' => 'lte', 'value' => 5], ['status' => 6], false],
        [['operator' => '>=', 'value' => 'b'], ['status' => 'a'], false],
        [['operator' => '>', 'value' => 'a'], ['status' => 'b'], true],
    ];

    foreach ($cases as [$rule, $row, $expected]) {
        $highlighter = new ExportRowHighlighter($rule + ['column' => 'status'], ['#111111']);
        expect($highlighter->backgroundColorFor($row))->toBe($expected ? '#111111' : null, json_encode([$rule, $row]));
    }
});

it('handles array comparisons without errors', function () {
    $equal = new ExportRowHighlighter(['column' => 'tags', 'operator' => '=', 'value' => ['a']], ['#111111']);
    expect($equal->backgroundColorFor(['tags' => ['a']]))->toBe('#111111');

    $compareArray = new ExportRowHighlighter(['column' => 'tags', 'operator' => '>', 'value' => 1], ['#111111']);
    expect($compareArray->backgroundColorFor(['tags' => []]))->toBeNull();

    $inBetween = new ExportRowHighlighter(['column' => 'tags', 'operator' => 'between', 'value' => [1, 2]], ['#111111']);
    expect($inBetween->backgroundColorFor(['tags' => [1, 2]]))->toBeNull();

    $nonStringActual = new ExportRowHighlighter(['column' => 'flag', 'operator' => 'contains', 'value' => '1'], ['#111111']);
    expect($nonStringActual->backgroundColorFor(['flag' => [1, 2]]))->toBe('#111111');
    expect($nonStringActual->backgroundColorFor(['flag' => [2, 3]]))->toBeNull();
    expect($nonStringActual->backgroundColorFor(['flag' => null]))->toBeNull();
});

it('evaluates string, membership, between, blank and null operators', function () {
    $contains = new ExportRowHighlighter(['column' => 'title', 'operator' => 'contains', 'value' => 'world'], ['#111111']);
    expect($contains->backgroundColorFor(['title' => 'Hello World']))->toBe('#111111');

    $notContains = new ExportRowHighlighter(['column' => 'title', 'operator' => 'not_contains', 'value' => 'world'], ['#111111']);
    expect($notContains->backgroundColorFor(['title' => 'Hello']))->toBe('#111111');
    expect($notContains->backgroundColorFor(['title' => 'Hello World']))->toBeNull();

    $notContainsAlias = new ExportRowHighlighter(['column' => 'title', 'operator' => 'not contain', 'value' => 'x'], ['#111111']);
    expect($notContainsAlias->backgroundColorFor(['title' => 'abc']))->toBe('#111111');

    $starts = new ExportRowHighlighter(['column' => 'title', 'operator' => 'starts with', 'value' => 'He'], ['#111111']);
    expect($starts->backgroundColorFor(['title' => 'Hello']))->toBe('#111111');

    $startsWithAlias = new ExportRowHighlighter(['column' => 'title', 'operator' => 'startswith', 'value' => 'he'], ['#111111']);
    expect($startsWithAlias->backgroundColorFor(['title' => 'Hello']))->toBe('#111111');

    $ends = new ExportRowHighlighter(['column' => 'title', 'operator' => 'ends with', 'value' => 'lo'], ['#111111']);
    expect($ends->backgroundColorFor(['title' => 'Hello']))->toBe('#111111');

    $endsWithAlias = new ExportRowHighlighter(['column' => 'title', 'operator' => 'endswith', 'value' => 'LLO'], ['#111111']);
    expect($endsWithAlias->backgroundColorFor(['title' => 'Hello']))->toBe('#111111');

    $in = new ExportRowHighlighter(['column' => 'status', 'operator' => 'in', 'value' => ['a', 'b']], ['#111111']);
    expect($in->backgroundColorFor(['status' => 'B']))->toBe('#111111');
    expect($in->backgroundColorFor(['status' => 'c']))->toBeNull();

    $scalarIn = new ExportRowHighlighter(['column' => 'status', 'operator' => 'in', 'value' => 'a'], ['#111111']);
    expect($scalarIn->backgroundColorFor(['status' => 'a']))->toBe('#111111');

    $notIn = new ExportRowHighlighter(['column' => 'status', 'operator' => 'not in', 'value' => ['a', 'b']], ['#111111']);
    expect($notIn->backgroundColorFor(['status' => 'c']))->toBe('#111111');
    expect($notIn->backgroundColorFor(['status' => 'a']))->toBeNull();

    $notInAlias = new ExportRowHighlighter(['column' => 'status', 'operator' => 'not_in', 'value' => ['a']], ['#111111']);
    expect($notInAlias->backgroundColorFor(['status' => 'b']))->toBe('#111111');

    $between = new ExportRowHighlighter(['column' => 'score', 'operator' => 'between', 'value' => [5, 10]], ['#111111']);
    expect($between->backgroundColorFor(['score' => 7]))->toBe('#111111');
    expect($between->backgroundColorFor(['score' => 10]))->toBe('#111111');
    expect($between->backgroundColorFor(['score' => 11]))->toBeNull();
    expect($between->backgroundColorFor(['score' => 'nope']))->toBeNull();

    $notBetween = new ExportRowHighlighter(['column' => 'score', 'operator' => 'not between', 'value' => [5, 10]], ['#111111']);
    expect($notBetween->backgroundColorFor(['score' => 11]))->toBe('#111111');
    expect($notBetween->backgroundColorFor(['score' => 7]))->toBeNull();
    expect($notBetween->backgroundColorFor(['score' => 7]))->toBeNull();

    $badBetween = new ExportRowHighlighter(['column' => 'score', 'operator' => 'between', 'value' => [5]], ['#111111']);
    expect($badBetween->backgroundColorFor(['score' => 5]))->toBeNull();

    $notBetweenAlias = new ExportRowHighlighter(['column' => 'score', 'operator' => 'not_between', 'value' => ['a', 'b']], ['#111111']);
    expect($notBetweenAlias->backgroundColorFor(['score' => 5]))->toBe('#111111');

    $empty = new ExportRowHighlighter(['column' => 'note', 'operator' => 'empty'], ['#111111']);
    expect($empty->backgroundColorFor(['note' => '']))->toBe('#111111');
    expect($empty->backgroundColorFor(['note' => 'x']))->toBeNull();

    $notEmpty = new ExportRowHighlighter(['column' => 'note', 'operator' => 'not empty'], ['#111111']);
    expect($notEmpty->backgroundColorFor(['note' => 'x']))->toBe('#111111');
    expect($notEmpty->backgroundColorFor(['note' => '']))->toBeNull();

    $notEmptyAlias = new ExportRowHighlighter(['column' => 'note', 'operator' => 'not_empty'], ['#111111']);
    expect($notEmptyAlias->backgroundColorFor(['note' => 'x']))->toBe('#111111');

    $null = new ExportRowHighlighter(['column' => 'note', 'operator' => 'is null'], ['#111111']);
    expect($null->backgroundColorFor(['note' => null]))->toBe('#111111');
    expect($null->backgroundColorFor(['note' => '']))->toBeNull();

    $nullAlias = new ExportRowHighlighter(['column' => 'note', 'operator' => 'is_null'], ['#111111']);
    expect($nullAlias->backgroundColorFor(['note' => null]))->toBe('#111111');

    $notNull = new ExportRowHighlighter(['column' => 'note', 'operator' => 'is not null'], ['#111111']);
    expect($notNull->backgroundColorFor(['note' => '']))->toBe('#111111');
    expect($notNull->backgroundColorFor(['note' => null]))->toBeNull();

    $notNullAlias = new ExportRowHighlighter(['column' => 'note', 'operator' => 'not_null'], ['#111111']);
    expect($notNullAlias->backgroundColorFor(['note' => 'x']))->toBe('#111111');
});

it('skips malformed rules and normalizes match values', function () {
    $highlighter = new ExportRowHighlighter(
        [
            'match' => 'and',
            'rules' => [
                'not-a-rule',
                ['column' => '  ', 'value' => 1],
                ['column' => 'status', 'operator' => 'unknown', 'value' => 'x'],
                ['column' => 'views', 'operator' => '>=', 'value' => 1],
            ],
        ],
        ['#123123']
    );

    expect($highlighter->backgroundColorFor(['status' => 'x', 'views' => 0]))->toBeNull();

    $withUnknown = new ExportRowHighlighter(
        [
            'match' => 'every',
            'rules' => [
                ['column' => 'status', 'operator' => 'weird', 'value' => 'x'],
            ],
        ],
        ['#123123']
    );
    expect($withUnknown->backgroundColorFor(['status' => 'x']))->toBeNull();

    $notArrayRules = new ExportRowHighlighter(
        ['match' => 'any', 'rules' => 'nope'],
        ['#123123']
    );
    expect($notArrayRules->hasConditions())->toBeFalse();

    $nestedRelation = new ExportRowHighlighter(
        ['column' => 'user.status', 'operator' => '=', 'value' => 'active'],
        ['#123123']
    );
    expect($nestedRelation->backgroundColorFor((object) ['user' => ['status' => 'active']]))->toBe('#123123');
});
