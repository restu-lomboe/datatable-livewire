<?php

use Developerawam\LivewireDatatable\Traits\WithPlainTextExport;
use Illuminate\Support\Facades\Route;

it('returns a dash for null and empty values and escapes unstyled values', function () {
    $table = formatterTable([]);

    expect($table->formatValue('title', null))->toBe('-')
        ->and($table->formatValue('title', ''))->toBe('-')
        ->and($table->formatValue('title', '<b>Hello</b>'))->toBe('&lt;b&gt;Hello&lt;/b&gt;')
        ->and($table->formatValue('title', '0'))->toBe('0');
});

it('formats simple string formatters with default and custom options', function () {
    $formatters = [
        'date' => 'date',
        'date_custom' => 'date',
        'datetime' => 'datetime',
        'datetime_custom' => 'datetime',
        'time' => 'time',
        'number' => 'number',
        'number_custom' => 'number',
        'currency' => 'currency',
        'currency_custom' => 'currency',
        'bool_true' => 'boolean',
        'bool_false' => 'boolean',
        'upper' => 'uppercase',
        'lower' => 'lowercase',
        'cap_first' => 'capitalize',
        'cap_words' => 'capitalize',
        'cap_positional' => 'capitalize',
        'cap_each' => 'capitalize',
        'cap_words_flag' => 'capitalize',
        'replace_pairs' => 'replace',
        'replace_positional' => 'replace',
        'replace_arrays' => 'replace',
        'replace_empty' => 'replace',
        'replace_null' => 'replace',
        'strip' => 'strip',
        'html_allowed' => 'html',
        'plain' => 'plain',
        'unknown' => 'not-a-formatter',
        'invalid_date' => 'date',
    ];

    $options = [
        'date_custom' => ['format' => 'd/m/Y'],
        'datetime_custom' => ['format' => 'd M Y H:i'],
        'number_custom' => ['decimals' => 3, 'decimal_point' => ',', 'thousand_sep' => '.'],
        'currency_custom' => ['symbol' => '$', 'decimals' => 1, 'decimal_point' => '.', 'thousand_sep' => ','],
        'bool_false' => ['false' => 'No way'],
        'cap_words' => ['mode' => 'words'],
        'cap_positional' => ['words'],
        'cap_each' => ['mode' => 'title'],
        'cap_words_flag' => ['words' => true],
        'replace_pairs' => ['search' => 'foo', 'replace' => 'bar'],
        'replace_positional' => ['foo', 'bar'],
        'replace_arrays' => ['search' => ['foo', 'baz'], 'replace' => ['bar', 'qux']],
        'replace_empty' => ['search' => '', 'replace' => 'x'],
        'replace_null' => [],
        'strip' => ['allowed' => '<b>'],
        'html_allowed' => ['allowed' => '<i>'],
        'plain' => ['allowed' => '<u>'],
    ];

    $table = formatterTable($formatters, $options);

    expect($table->formatValue('date', '2026-08-17 10:20:30'))->toBe('2026-08-17')
        ->and($table->formatValue('date_custom', '2026-08-17 10:20:30'))->toBe('17/08/2026')
        ->and($table->formatValue('datetime', '2026-08-17 10:20:30'))->toBe('2026-08-17 10:20:30')
        ->and($table->formatValue('datetime_custom', '2026-08-17 10:20:30'))->toBe('17 Aug 2026 10:20')
        ->and($table->formatValue('time', '2026-08-17 10:20:30'))->toBe('10:20:30')
        ->and($table->formatValue('number', 1234567.89))->toBe('1,234,568')
        ->and($table->formatValue('number_custom', 1234.5678))->toBe('1.234,568')
        ->and($table->formatValue('currency', 1250))->toBe('Rp 1,250.00')
        ->and($table->formatValue('currency_custom', 1250))->toBe('$1,250.0')
        ->and($table->formatValue('bool_true', true))->toBe('Yes')
        ->and($table->formatValue('bool_false', false))->toBe('No way')
        ->and($table->formatValue('upper', 'hello'))->toBe('HELLO')
        ->and($table->formatValue('lower', 'HELLO'))->toBe('hello')
        ->and($table->formatValue('cap_first', 'hello world'))->toBe('Hello world')
        ->and($table->formatValue('cap_words', 'hello world'))->toBe('Hello World')
        ->and($table->formatValue('cap_positional', 'hello world'))->toBe('Hello World')
        ->and($table->formatValue('cap_each', 'hello world'))->toBe('Hello World')
        ->and($table->formatValue('cap_words_flag', 'hello world'))->toBe('Hello World')
        ->and($table->formatValue('replace_pairs', 'foo baz'))->toBe('bar baz')
        ->and($table->formatValue('replace_positional', 'foo baz'))->toBe('bar baz')
        ->and($table->formatValue('replace_arrays', 'foo baz'))->toBe('bar qux')
        ->and($table->formatValue('replace_empty', 'foo'))->toBe('foo')
        ->and($table->formatValue('replace_null', 'foo'))->toBe('foo')
        ->and($table->formatValue('strip', '<b>Bold</b><i>Italic</i>'))->toBe('&lt;b&gt;Bold&lt;/b&gt;Italic')
        ->and($table->formatValue('html_allowed', '<i>Italic</i><b>Bold</b>'))->toBe('&lt;i&gt;Italic&lt;/i&gt;Bold')
        ->and($table->formatValue('plain', '<u>Under</u>'))->toBe('&lt;u&gt;Under&lt;/u&gt;')
        ->and($table->formatValue('unknown', 'value'))->toBe('value')
        ->and($table->formatValue('invalid_date', 'not-a-date'))->toBe('not-a-date');
});

it('handles positional replace arrays and empty formatters', function () {
    $table = formatterTable(
        [
            'title' => 'replace',
        ],
        [
            'title' => [['a', 'b'], ['x', 'y']],
        ]
    );

    expect($table->formatValue('title', 'a b'))->toBe('x y');

    $empty = formatterTable(['title' => []], [], []);
    expect($empty->formatValue('title', 'hello'))->toBe('hello');

    $nonString = formatterTable(['title' => 123], []);
    expect($nonString->formatValue('title', 'hello'))->toBe('hello');
});

it('formats complex array formatters', function () {
    $table = formatterTable(
        [
            'limit' => ['type' => 'limit'],
            'limit_custom' => ['type' => 'limit', 'options' => ['length' => 5, 'end' => '..']],
            'words' => ['type' => 'words'],
            'words_custom' => ['type' => 'words', 'options' => ['words' => 2, 'end' => '!']],
            'markdown' => ['type' => 'markdown'],
            'money' => ['type' => 'money'],
            'money_custom' => ['type' => 'money', 'options' => ['symbol' => '€', 'decimals' => 0]],
            'date' => ['type' => 'date', 'options' => ['format' => 'd/m/Y']],
            'capitalize' => ['type' => 'capitalize', 'options' => ['mode' => 'words']],
            'replace' => ['type' => 'replace', 'options' => ['search' => 'a', 'replace' => 'b']],
            'strip' => ['type' => 'strip', 'options' => ['allowed' => '<b>']],
            'html' => ['type' => 'html'],
            'plain' => ['type' => 'plain'],
            'unknown' => ['type' => 'unknown'],
        ]
    );

    expect($table->formatValue('limit', str_repeat('a', 60)))->toBe(str_repeat('a', 50).'...')
        ->and($table->formatValue('limit_custom', 'abcdefgh'))->toBe('abcde..')
        ->and($table->formatValue('words', 'one two three four five six seven eight nine ten eleven'))->toBe('one two three four five six seven eight nine ten...')
        ->and($table->formatValue('words_custom', 'one two three four'))->toBe('one two!')
        ->and($table->formatValue('markdown', '**bold**'))->toBe("<p><strong>bold</strong></p>\n")
        ->and($table->formatValue('money', 1234))->toBe('Rp 1,234.00')
        ->and($table->formatValue('money_custom', 1234))->toBe('€1,234')
        ->and($table->formatValue('date', '2026-08-17'))->toBe('17/08/2026')
        ->and($table->formatValue('capitalize', 'hello world'))->toBe('Hello World')
        ->and($table->formatValue('replace', 'banana'))->toBe('bbnbnb')
        ->and($table->formatValue('strip', '<b>Bold</b>'))
        ->toBe('&lt;b&gt;Bold&lt;/b&gt;')
        ->and($table->formatValue('html', '<b>Bold</b>'))->toBe('Bold')
        ->and($table->formatValue('plain', '<b>Bold</b>'))->toBe('Bold')
        ->and($table->formatValue('unknown', '<b>Raw</b>'))->toBe('&lt;b&gt;Raw&lt;/b&gt;');
});

it('formats chained formatter strings with various separators and escaped arguments', function () {
    $table = formatterTable(
        [
            'pipe' => 'uppercase|replace(A,B)',
            'arrow' => 'trim->uppercase',
            'and' => 'capitalize and replace(Hello, Hi)',
            'then' => 'lowercase then replace(hello, hi)',
            'quoted' => 'replace("a,b", "x y")|uppercase',
            'escaped' => 'replace("a\"b", "c")',
            'parens' => 'replace(A, B) | uppercase',
            'single_step' => 'limit(3)',
            'with_options' => 'replace',
            'with_spaces' => 'replace   ( old , new )',
            'not_arrow' => 'uppercase-x',
        ],
        [
            'with_options' => ['search' => 'z', 'replace' => 'y'],
        ]
    );

    expect($table->formatValue('pipe', 'aabb'))->toBe('BBBB')
        ->and($table->formatValue('arrow', '  hello  '))->toBe('  HELLO  ')
        ->and($table->formatValue('and', 'hello world'))->toBe('Hi world')
        ->and($table->formatValue('then', 'HELLO WORLD'))->toBe('hi world')
        ->and($table->formatValue('quoted', 'a,b c'))->toBe('X Y C')
        ->and($table->formatValue('escaped', 'a"b'))->toBe('c')
        ->and($table->formatValue('parens', 'AB'))->toBe('BB')
        ->and($table->formatValue('single_step', 'abcdef'))->toBe('abcdef')
        ->and($table->formatValue('with_options', 'zzz'))->toBe('yyy')
        ->and($table->formatValue('with_spaces', 'old value'))->toBe('new value');
});

it('formats chained array formatters and keeps html chains unescaped', function () {
    $table = formatterTable(
        [
            'list' => ['uppercase', 'limit(3)'],
            'formats_key' => ['formats' => ['lowercase', 'replace(a,b)']],
            'array_steps' => [
                ['type' => 'uppercase'],
                ['type' => 'limit', 'options' => ['length' => 4]],
            ],
            'flat_array_step' => [
                ['type' => 'replace', 'search' => 'a', 'replace' => 'b'],
            ],
            'empty_type_step' => [
                ['type' => ''],
                ['type' => 'limit', 'options' => 'not-an-array'],
            ],
            'fallback_options' => [
                ['type' => 'replace', 'options' => []],
            ],
            'html_chain' => ['markdown', 'uppercase'],
            'link_chain' => [
                ['type' => 'link', 'options' => ['url' => '/posts/{id}']],
            ],
            'array_link_check' => [
                ['type' => 'link', 'options' => ['url' => '/x/{id}']],
            ],
        ],
        [
            'fallback_options' => ['search' => 'x', 'replace' => 'z'],
        ]
    );

    expect($table->formatValue('list', 'abcdef'))->toBe('ABCDEF')
        ->and($table->formatValue('formats_key', 'AAA'))->toBe('bbb')
        ->and($table->formatValue('array_steps', 'abcdef'))->toBe('ABCD...')
        ->and($table->formatValue('flat_array_step', 'banana'))->toBe('bbnbnb')
        ->and($table->formatValue('empty_type_step', 'abcdef'))->toBe('abcdef')
        ->and($table->formatValue('fallback_options', 'xxx'))->toBe('zzz')
        ->and($table->formatValue('html_chain', '**bold**'))->toContain('<STRONG>BOLD</STRONG>')
        ->and($table->formatValue('link_chain', 'Posts', (object) ['id' => 5]))->toBe('<a href="/posts/5">Posts</a>')
        ->and($table->formatValue('array_link_check', 'X', (object) ['id' => 3]))->toBe('<a href="/x/3">X</a>');
});

it('builds safe links from routes, url placeholders, and display options', function () {
    Route::get('/posts/{id}', fn ($id) => $id)->name('test.posts.by-id');
    Route::get('/users/{user}/posts/{post}', fn ($user, $post) => $user.$post)->name('test.users.posts');

    $table = formatterTable([
        'route_numeric' => ['type' => 'link', 'options' => ['route' => 'test.posts.by-id', 'params' => ['id']]],
        'route_assoc' => ['type' => 'link', 'options' => [
            'route' => 'test.users.posts',
            'params' => ['user' => 'user_id', 'post' => 'id'],
            'target' => '_blank',
            'class' => 'btn',
            'title' => 'Open',
        ]],
        'route_self' => ['type' => 'link', 'options' => ['route' => 'test.posts.by-id', 'params' => ['id'], 'target' => '_self']],
        'route_missing' => ['type' => 'link', 'options' => ['route' => 'missing.route']],
        'url_placeholder' => ['type' => 'link', 'options' => ['url' => '/users/{user.name}/posts/{id}']],
        'url_fallback' => ['type' => 'link', 'options' => ['url' => '/static/{missing}']],
        'url_relative' => ['type' => 'link', 'options' => ['url' => '/relative']],
        'url_unsafe_scheme' => ['type' => 'link', 'options' => ['url' => 'javascript:alert(1)']],
        'url_unsafe_space' => ['type' => 'link', 'options' => ['url' => '/bad path']],
        'url_ftp' => ['type' => 'link', 'options' => ['url' => 'ftp://example.test/file']],
        'url_https' => ['type' => 'link', 'options' => ['url' => 'https://example.test/{id}']],
        'text_literal' => ['type' => 'link', 'options' => ['url' => '/x/{id}', 'text' => 'Literal']],
        'text_formatter' => ['type' => 'link', 'options' => ['url' => '/x/{id}', 'text_formatter' => 'uppercase']],
        'text_formats' => ['type' => 'link', 'options' => ['url' => '/x/{id}', 'text_formats' => ['capitalize']]],
        'no_url' => ['type' => 'link', 'options' => []],
        'empty_url' => ['type' => 'link', 'options' => ['url' => '']],
    ]);

    $item = (object) ['id' => 7, 'user_id' => 3, 'user' => ['name' => 'amy'], 'title' => '<b>Title</b>'];

    expect($table->formatValue('route_numeric', 'Label', $item))->toBe('<a href="http://localhost/posts/7">Label</a>')
        ->and($table->formatValue('route_assoc', 'View', $item))->toBe('<a href="http://localhost/users/3/posts/7" target="_blank" class="btn" title="Open">View</a>')
        ->and($table->formatValue('route_self', 'Self', $item))->toBe('<a href="http://localhost/posts/7">Self</a>')
        ->and($table->formatValue('route_missing', 'Fallback', $item))->toBe('Fallback')
        ->and($table->formatValue('url_placeholder', 'Profile', $item))->toBe('<a href="/users/amy/posts/7">Profile</a>')
        ->and($table->formatValue('url_fallback', 'Missing', null))->toBe('<a href="/static/missing">Missing</a>')
        ->and($table->formatValue('url_relative', 'Relative', null))->toBe('<a href="/relative">Relative</a>')
        ->and($table->formatValue('url_unsafe_scheme', 'Click', null))->toBe('Click')
        ->and($table->formatValue('url_unsafe_space', 'Space', null))->toBe('Space')
        ->and($table->formatValue('url_ftp', 'FTP', null))->toBe('FTP')
        ->and($table->formatValue('url_https', 'HTTPS', $item))->toBe('<a href="https://example.test/7">HTTPS</a>')
        ->and($table->formatValue('text_literal', 'Value', $item))->toBe('<a href="/x/7">Literal</a>')
        ->and($table->formatValue('text_formatter', 'value', $item))->toBe('<a href="/x/7">VALUE</a>')
        ->and($table->formatValue('text_formats', 'value', $item))->toBe('<a href="/x/7">Value</a>')
        ->and($table->formatValue('no_url', '<b>Raw</b>', null))->toBe('&lt;b&gt;Raw&lt;/b&gt;')
        ->and($table->formatValue('empty_url', 'raw', null))->toBe('raw');
});

it('resolves link params from value, item, and column fallback', function () {
    $table = formatterTable([
        'link' => ['type' => 'link', 'options' => ['url' => '/items/{slug}', 'params' => []]],
        'same' => ['type' => 'link', 'options' => ['url' => '/items/{same}']],
        'missing' => ['type' => 'link', 'options' => ['url' => '/items/{slug}']],
    ]);

    $item = (object) ['id' => 1, 'slug' => ''];

    expect($table->formatValue('link', 'ValueWithEmptySlug', $item))->toBe('<a href="/items/slug">ValueWithEmptySlug</a>')
        ->and($table->formatValue('same', 'SameValue', $item))->toBe('<a href="/items/SameValue">SameValue</a>')
        ->and($table->formatValue('missing', 'NoItem', null))->toBe('<a href="/items/slug">NoItem</a>');
});

it('normalizes formatter text formatters with associative and nested options', function () {
    $table = formatterTable([
        'link' => ['type' => 'link', 'options' => [
            'url' => '/x/{id}',
            'text_formatter' => ['formats' => ['uppercase', 'replace(X,Y)']],
        ]],
        'link_single' => ['type' => 'link', 'options' => [
            'url' => '/x/{id}',
            'text_formatter' => ['type' => 'replace', 'options' => ['search' => 'a', 'replace' => 'b']],
        ]],
    ]);

    $item = (object) ['id' => 1];

    expect($table->formatValue('link', 'ax', $item))->toBe('<a href="/x/1">AY</a>')
        ->and($table->formatValue('link_single', 'a-a', $item))->toBe('<a href="/x/1">b-b</a>');
});

it('renders checkbox formatters and handles non-string formatter steps', function () {
    $table = formatterTable(
        [
            'select' => 'checkbox',
            'select_array' => ['type' => 'checkbox'],
        ],
        [],
        [
            'select' => 'Select',
            'select_array' => 'Select Array',
            'other' => 'Other',
        ]
    );

    $item = (object) ['id' => 9, 'title' => 'Row'];
    $table->selected = ['9'];

    $rendered = $table->formatValue('select', null, $item);
    expect($rendered)->toContain('wire:click="toggleRow(9)"')
        ->and($rendered)->toContain('checked');

    $table->selected = [];
    expect($table->formatValue('select', null, $item))->toContain('selection-row-9-unchecked')
        ->and($table->formatValue('select', null, $item))->not->toContain('selection-row-9-checked')
        ->and($table->formatValue('select', null, (object) ['id' => null]))->toBe('')
        ->and($table->formatValue('select_array', null, $item))->toBe('-');

    $notColumn = formatterTable(['select' => 'checkbox'], [], ['title' => 'Title']);
    expect($notColumn->formatValue('select', null, $item))->toBe('-');
});

it('covers parse edge cases for formatter steps and arguments', function () {
    $table = formatterTable([
        'x' => 'uppercase',
        'y' => 'limit(,)',
        'z' => 'replace("a\\"b", c)',
        'w' => 'replace(  spaced  ,  value  )',
        'q' => 'capitalize(words)',
        'numeric' => '123 bad',
    ]);

    expect($table->formatValue('x', 'abc'))->toBe('ABC')
        ->and($table->formatValue('y', 'abcdef'))->toBe('abcdef')
        ->and($table->formatValue('z', 'a"b'))->toBe('c')
        ->and($table->formatValue('w', 'spaced value'))->toBe('value value')
        ->and($table->formatValue('q', 'hello world'))->toBe('Hello World')
        ->and($table->formatValue('numeric', 'abc'))->toBe('abc');
});

it('converts html to plain text through the plain text export trait', function () {
    $helper = new class
    {
        use WithPlainTextExport;

        public function plain(mixed $value): mixed
        {
            return $this->toPlainText($value);
        }
    };

    expect($helper->plain('<p>Hello <b>World</b></p>'))->toBe('Hello World')
        ->and($helper->plain(null))->toBeNull();
});
