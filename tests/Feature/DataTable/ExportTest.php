<?php

use Developerawam\LivewireDatatable\Components\DataTable;
use Developerawam\LivewireDatatable\DataSources\ApiDataSource;
use Developerawam\LivewireDatatable\Exports\DataTableExport;
use Developerawam\LivewireDatatable\Exports\DataTableQueryExport;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\EagerPost;
use Developerawam\LivewireDatatable\Tests\Fixtures\Models\Post;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

function exportParams(array $overrides = []): array
{
    return array_merge([
        'model' => Post::class,
        'columns' => [
            'id' => 'ID',
            'user_id' => 'User',
            'title' => 'Title',
            'body' => 'Body',
            'status' => 'Status',
            'published_at' => 'Published At',
        ],
        'perPage' => 10,
    ], $overrides);
}

function seedExportPosts(int $count = 3): array
{
    $user = createUser(['name' => 'Amy']);

    return collect(range(1, $count))->map(function (int $i) use ($user) {
        return createPost($user, [
            'title' => "Post {$i}",
            'body' => "<p>Body <strong>{$i}</strong></p>",
            'status' => $i === 1 ? 'published' : 'draft',
            'views' => $i * 10,
            'price' => $i * 2.5,
            'published_at' => '2026-08-0'.$i.' 09:00:00',
        ]);
    })->all();
}

function streamedContent(StreamedResponse $response): string
{
    ob_start();
    $response->sendContent();

    return (string) ob_get_clean();
}

function makeExportApiSource(array $config, $response): ApiDataSource
{
    $source = new ApiDataSource($config);
    $http = new HttpFactory;
    $http->fake(['https://api.test/export*' => $response]);
    (new ReflectionProperty($source, 'http'))->setValue($source, $http);

    return $source;
}

function apiExportTable(string $dataSourceResponse): DataTable
{
    $table = new DataTable;
    $table->model = null;
    $table->apiConfig = ['url' => 'https://api.test/export', 'per_page' => 2];
    $table->columns = ['id' => 'ID', 'title' => 'Title'];
    $table->formatters = ['title' => 'uppercase'];
    $table->formatterOptions = [];
    $table->exportRowConditions = [];
    $table->exportRowStyles = [];
    $table->search = '';
    $table->sortField = 'id';
    $table->sortDirection = 'asc';
    $table->features = [];
    $table->excludeColumns = [];

    if ($dataSourceResponse === 'simple') {
        $source = new class
        {
            public function getData(array $params = [])
            {
                return new Paginator([(object) ['id' => 1, 'title' => 'Simple']], 2);
            }
        };
    } else {
        $response = HttpFactory::response([
            'data' => [
                ['id' => 1, 'title' => 'One'],
                ['id' => 2, 'title' => 'Two'],
            ],
            'total' => 2,
            'per_page' => 2,
            'current_page' => 1,
        ]);

        $source = makeExportApiSource($table->apiConfig, $response);
    }

    (new ReflectionProperty($table, 'dataSource'))->setValue($table, $source);

    return $table;
}

it('builds export columns excluding ids, patterns, config, mount and checkbox columns', function () {
    config()->set('livewire-datatable.export.exclude_columns', ['body']);
    config()->set('livewire-datatable.export.exclude_patterns', ['*_id', '*_at']);

    $component = lwTest(DataTable::class, exportParams([
        'columns' => [
            'select' => 'Select',
            'id' => 'ID',
            'user_id' => 'User',
            'title' => 'Title',
            'body' => 'Body',
            'status' => 'Status',
            'created_at' => 'Created',
            'actions' => 'Actions',
        ],
        'formatters' => ['select' => 'checkbox'],
        'excludeColumns' => ['status'],
    ]));

    expect($component->instance()->exportColumns)->toBe([
        'title' => 'Title',
        'views' => 'Views',
        'price' => 'Price',
        'is_featured' => 'Is Featured',
    ]);

    // Table display is unaffected by export exclusions.
    $component->assertSee('Body')->assertSee('Status');
});

it('includes eager loaded relation columns in export columns', function () {
    config()->set('livewire-datatable.export.exclude_patterns', ['*_id']);
    config()->set('livewire-datatable.export.exclude_columns', ['user.name']);

    $component = lwTest(DataTable::class, [
        'model' => EagerPost::class,
        'columns' => ['id' => 'ID', 'title' => 'Title'],
    ]);

    $columns = $component->instance()->exportColumns;

    expect($columns)
        ->toHaveKey('title', 'Title')
        ->toHaveKey('category.name', 'Category Name')
        ->toHaveKey('category.parent.name', 'Parent Name')
        ->toHaveKey('user.status')
        ->not->toHaveKey('user.name')
        ->not->toHaveKey('user.id')
        ->not->toHaveKey('category.id')
        ->not->toHaveKey('category.parent_id');
});

it('returns no export columns for an api table and ignores missing relations', function () {
    $table = new DataTable;
    $table->model = null;

    expect($table->exportColumns)->toBe([]);

    $table->model = Post::class;
    $method = new ReflectionMethod($table, 'getRelationExportColumns');

    expect($method->invoke($table, new Post, 'missing'))->toBe([]);
});

it('exports excel files for models with filters, dates, search and custom columns in the filename', function () {
    seedExportPosts(2);

    $component = lwTest(DataTable::class, exportParams())
        ->call('showFilter')
        ->set('filterBy', ['status'])
        ->set('query', ['draft'])
        ->call('filterData')
        ->call('showDateFilterPanel')
        ->set('dateFilterColumn', 'published_at')
        ->set('dateFilterStart', '2026-01-01')
        ->call('applyDateFilter')
        ->set('search', 'Post');

    $response = $component->instance()->export('excel');

    expect($response)->toBeInstanceOf(BinaryFileResponse::class);
    $disposition = $response->headers->get('content-disposition');
    expect($disposition)
        ->toContain('post-filtered-date-filtered-search-post-')
        ->toContain('.xlsx');

    $custom = $component->instance()->export('excel', ['title' => 'Title']);
    expect($custom->headers->get('content-disposition'))->toContain('-custom-');

    // Excluded columns passed explicitly are still stripped.
    $stripped = $component->instance()->export('excel', [
        'id' => 'ID',
        'title' => 'Title',
        'actions' => 'Actions',
    ]);
    expect($stripped->headers->get('content-disposition'))->toContain('-custom-');
});

it('rejects unsupported export types and oversized pdf exports for models', function () {
    seedExportPosts(3);

    $component = lwTest(DataTable::class, exportParams());

    expect(fn () => $component->instance()->export('csv'))
        ->toThrow(InvalidArgumentException::class, "Export type 'csv' not supported");

    config()->set('livewire-datatable.export.max_pdf_rows', 2);

    expect(fn () => $component->instance()->export('pdf'))
        ->toThrow(ValidationException::class);

    // max_pdf_rows of zero falls back to one.
    config()->set('livewire-datatable.export.max_pdf_rows', 0);
    $component->instance()->columns = ['id' => 'ID', 'title' => 'Title'];
    $component->instance()->perPage = 1;
    $component->instance()->page = 1;
    $component->instance()->filterDataSearch = false;

    expect(fn () => $component->instance()->export('pdf'))
        ->toThrow(ValidationException::class);
});

it('exports pdf files for models', function () {
    seedExportPosts(2);

    $component = lwTest(DataTable::class, exportParams());
    $response = $component->instance()->export('pdf');

    expect($response)->toBeInstanceOf(StreamedResponse::class)
        ->and($response->headers->get('content-disposition'))->toContain('post-'.now()->format('Y-m-d-H-i-s').'.pdf');

    $content = streamedContent($response);
    expect($content)->toStartWith('%PDF-');

    // Explicit paper size and orientation override config.
    $response = $component->instance()->export('pdf', ['title' => 'Title'], 'a5', 'landscape');
    expect($response->headers->get('content-disposition'))->toContain('-custom-');
    expect(streamedContent($response))->toStartWith('%PDF-');
});

it('exports api data to excel and pdf', function () {
    $table = apiExportTable('length');

    $excel = $table->export('excel');
    expect($excel)->toBeInstanceOf(BinaryFileResponse::class)
        ->and($excel->headers->get('content-disposition'))->toContain('.xlsx');

    $pdf = $table->export('pdf');
    expect($pdf)->toBeInstanceOf(StreamedResponse::class)
        ->and($pdf->headers->get('content-disposition'))->toContain('.pdf');
    expect(streamedContent($pdf))->toStartWith('%PDF-');

    expect(fn () => $table->export('csv'))
        ->toThrow(InvalidArgumentException::class);
});

it('enforces pdf row limits for api exports and supports simple paginators', function () {
    config()->set('livewire-datatable.export.max_pdf_rows', 1);

    expect(fn () => apiExportTable('length')->export('pdf'))
        ->toThrow(ValidationException::class);

    config()->set('livewire-datatable.export.max_pdf_rows', 5);
    $simple = apiExportTable('simple');

    $excel = $simple->export('excel');
    expect($excel)->toBeInstanceOf(BinaryFileResponse::class);

    $pdf = $simple->export('pdf');
    expect(streamedContent($pdf))->toStartWith('%PDF-');
});

it('renders, toggles, selects and validates the custom export panel', function () {
    seedExportPosts(2);

    config()->set('livewire-datatable.export.exclude_patterns', ['*_id']);
    config()->set('livewire-datatable.export.exclude_columns', [
        'status', 'views', 'price', 'is_featured', 'published_at', 'created_at', 'updated_at',
    ]);
    config()->set('livewire-datatable.export.paper_size', 'letter');
    config()->set('livewire-datatable.export.orientation', 'landscape');

    $component = lwTest(DataTable::class, exportParams([
        'columns' => [
            'id' => 'ID',
            'title' => 'Title',
            'body' => 'Body',
            'user.name' => 'Author',
        ],
    ]));

    $component->call('showCustomExportPanel')
        ->assertSet('showCustomExport', true)
        ->assertSet('customExportType', 'excel')
        ->assertSet('customExportPaperSize', 'letter')
        ->assertSet('customExportOrientation', 'landscape')
        ->assertSet('customExportColumns', ['title', 'body'])
        ->assertSee('Custom Export')
        ->assertSee('Title')
        ->assertSee('Body');

    $component->call('toggleCustomExportColumn', 'title')
        ->assertSet('customExportColumns', ['body']);

    $component->call('toggleCustomExportColumn', 'title')
        ->assertSet('customExportColumns', ['body', 'title']);

    $component->call('deselectAllExportColumns')
        ->assertSet('customExportColumns', [])
        ->call('selectAllExportColumns')
        ->assertSet('customExportColumns', ['title', 'body']);

    $component->set('customExportType', 'pdf')
        ->assertSee('Paper size')
        ->assertSee('Orientation');

    $component->call('closeCustomExport')
        ->assertSet('showCustomExport', false)
        ->assertSet('customExportColumns', []);

    // Validation errors.
    $component->call('showCustomExportPanel')
        ->call('deselectAllExportColumns')
        ->call('customExport')
        ->assertHasErrors(['customExportColumns']);

    $component->call('selectAllExportColumns')
        ->set('customExportType', 'csv')
        ->call('customExport')
        ->assertHasErrors(['customExportType']);
});

it('runs a custom export download through livewire', function () {
    seedExportPosts(2);

    $component = lwTest(DataTable::class, exportParams());
    $component->call('showCustomExportPanel')
        ->call('toggleCustomExportColumn', 'body')
        ->call('customExport');

    $download = data_get($component->effects, 'download');
    expect($download)->not->toBeNull()
        ->and($download['name'])->toContain('.xlsx');
});

it('disables custom export actions when the feature is off', function () {
    config()->set('livewire-datatable.export.features.custom_export', false);

    $component = lwTest(DataTable::class, exportParams());
    $instance = $component->instance();

    expect($component->get('features')['custom_export'])->toBeFalse();

    expect(fn () => $instance->showCustomExportPanel())->toThrow(LogicException::class, 'The [custom_export] feature is disabled for this datatable.')
        ->and(fn () => $instance->toggleCustomExportColumn('title'))->toThrow(LogicException::class)
        ->and(fn () => $instance->selectAllExportColumns())->toThrow(LogicException::class)
        ->and(fn () => $instance->deselectAllExportColumns())->toThrow(LogicException::class)
        ->and(fn () => $instance->customExport())->toThrow(LogicException::class);
});

it('maps exports with headings, tool columns, numbering, formatters and html stripping', function () {
    $export = new DataTableExport(
        new Collection([
            (object) [
                'id' => 1,
                'title' => 'Hello <b>World</b>',
                'date' => Carbon::parse('2026-08-01 10:30:00'),
                'raw_date' => 'not-a-date',
                'price' => 1234.5,
                'raw_number' => 'abc',
                'active' => true,
                'inactive' => false,
                'html' => '<p>Markup</p>',
                'action' => 'delete',
                'actions' => 'edit',
                'select' => 'x',
                'complex_select' => 'x',
                'link' => 'https://example.test',
                'complex_html' => '<i>Italic</i>',
                'plain' => 'Plain',
            ],
        ]),
        [
            'no' => 'No',
            'title' => 'Title',
            'date' => 'Date',
            'raw_date' => 'Raw Date',
            'price' => 'Price',
            'raw_number' => 'Raw Number',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'html' => 'HTML',
            'action' => 'Action',
            'actions' => 'Actions',
            'select' => 'Select',
            'complex_select' => 'Complex Select',
            'link' => 'Link',
            'complex_html' => 'Complex HTML',
            'plain' => 'Plain',
        ],
        [
            'date' => 'date',
            'date2' => 'datetime',
            'price' => 'currency',
            'active' => 'boolean',
            'inactive' => 'boolean',
            'html' => 'strip',
            'select' => 'checkbox',
            'complex_select' => ['type' => 'checkbox'],
            'link' => ['type' => 'link'],
            'complex_html' => ['type' => 'plain', 'options' => ['allowed' => '<b>']],
        ],
        [
            'date' => ['format' => 'd/m/Y'],
            'price' => ['symbol' => '$', 'decimals' => 2],
        ],
        [
            'default' => [
                'match' => 'any',
                'rules' => [
                    ['column' => 'price', 'operator' => '>', 'value' => 1000],
                ],
            ],
        ],
        ['default' => ['background' => '#ffeeaa']]
    );

    $headings = $export->headings();

    expect($headings)->toBe([
        'No', 'Title', 'Date', 'Raw Date', 'Price', 'Raw Number', 'Active', 'Inactive',
        'HTML', 'Link', 'Complex HTML', 'Plain',
    ]);

    $row = $export->map((object) [
        'id' => 1,
        'title' => 'Hello <b>World</b>',
        'date' => Carbon::parse('2026-08-01 10:30:00'),
        'raw_date' => 'not-a-date',
        'price' => 1234.5,
        'raw_number' => 'abc',
        'active' => true,
        'inactive' => false,
        'html' => '<p>Markup</p>',
        'action' => 'delete',
        'actions' => 'edit',
        'select' => 'x',
        'complex_select' => 'x',
        'link' => 'https://example.test',
        'complex_html' => '<i>Italic</i>',
        'plain' => 'Plain',
    ]);

    expect($row[0])->toBe(1)
        ->and($row[1])->toBe('Hello World')
        ->and($row[2])->toBe('01/08/2026')
        ->and($row[3])->toBe('not-a-date')
        ->and($row[4])->toBe('$1,234.50')
        ->and($row[5])->toBe('abc')
        ->and($row[6])->toBe('Yes')
        ->and($row[7])->toBe('No')
        ->and($row[8])->toBe('Markup')
        ->and($row[9])->toBe('https://example.test')
        ->and($row[10])->toBe('Italic')
        ->and($row[11])->toBe('Plain');

    // Second row increments the `no` counter and demonstrates number/datetime/html formatters.
    $second = $export->map((object) [
        'title' => 'Row <em>Two</em>',
        'price' => 10,
        'raw_number' => 1234,
        'html' => '<b>Bold</b>',
        'complex_html' => '<b>Keep</b><i>Drop</i>',
    ]);

    expect($second[0])->toBe(2)
        ->and($second[8])->toBe('Bold')
        ->and($second[10])->toBe('KeepDrop');

    $styles = $export->styles(new Worksheet);
    expect($styles[1]['font']['bold'])->toBeTrue()
        ->and($styles[2]['fill']['startColor']['rgb'])->toBe('FFEEAA');
});

it('maps query exports with formatters, numbering, html stripping, styles and chunk size', function () {
    $query = Post::query();

    $export = new DataTableQueryExport(
        $query,
        [
            'no' => 'No',
            'title' => 'Title',
            'body' => 'Body',
            'price' => 'Price',
            'date' => 'Date',
            'raw_date' => 'Raw Date',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'html' => 'HTML',
            'action' => 'Action',
            'actions' => 'Actions',
            'select' => 'Select',
            'complex_select' => 'Complex Select',
            'link' => 'Link',
            'complex_html' => 'Complex HTML',
            'plain' => 'Plain',
            'number' => 'Number',
            'currency' => 'Currency',
        ],
        [
            'title' => 'uppercase',
            'date' => 'datetime',
            'price' => 'number',
            'active' => 'boolean',
            'inactive' => 'boolean',
            'html' => 'html',
            'select' => 'checkbox',
            'complex_select' => ['type' => 'checkbox'],
            'link' => ['type' => 'link'],
            'complex_html' => ['type' => 'strip', 'options' => ['allowed' => '<b>']],
            'plain' => 'plain',
            'currency' => 'currency',
        ],
        [
            'date' => ['format' => 'd/m/Y H:i'],
            'price' => ['decimals' => 2],
            'currency' => ['symbol' => '$'],
        ],
        '149',
        ['default' => ['match' => 'any', 'rules' => [['column' => 'price', 'operator' => '>', 'value' => 1]]]],
        ['default' => '#AABBCC']
    );

    expect($export->query())->toBe($query)
        ->and($export->chunkSize())->toBe(149);

    expect($export->headings())->toBe([
        'No', 'Title', 'Body', 'Price', 'Date', 'Raw Date', 'Active', 'Inactive',
        'HTML', 'Link', 'Complex HTML', 'Plain', 'Number', 'Currency',
    ]);

    $row = $export->map((object) [
        'title' => 'Hello <b>World</b>',
        'body' => '<p>Body</p>',
        'price' => 1234.5,
        'date' => Carbon::parse('2026-08-01 10:30:00'),
        'raw_date' => 'nope',
        'active' => false,
        'inactive' => true,
        'html' => '<p>Markup</p>',
        'action' => 'x',
        'actions' => 'y',
        'select' => 'z',
        'complex_select' => 'z',
        'link' => 'https://example.test',
        'complex_html' => '<b>Keep</b><i>Drop</i>',
        'plain' => '<p>Plain</p>',
        'number' => 'not-numeric',
        'currency' => 12.5,
    ]);

    expect($row[0])->toBe(1)
        ->and($row[1])->toBe('Hello World')
        ->and($row[2])->toBe('Body')
        ->and($row[3])->toBe('1,234.50')
        ->and($row[4])->toBe('01/08/2026 10:30')
        ->and($row[5])->toBe('nope')
        ->and($row[6])->toBe('No')
        ->and($row[7])->toBe('Yes')
        ->and($row[8])->toBe('Markup')
        ->and($row[9])->toBe('https://example.test')
        ->and($row[10])->toBe('KeepDrop')
        ->and($row[11])->toBe('Plain')
        ->and($row[12])->toBe('not-numeric')
        ->and($row[13])->toBe('$12.50');

    $export->map((object) [
        'title' => 'Second',
        'body' => 'B',
        'price' => 2,
        'active' => true,
        'date' => 'not-a-date',
        'raw_date' => null,
    ]);

    $styles = $export->styles(new Worksheet);
    expect($styles[1]['font']['bold'])->toBeTrue()
        ->and($styles[2]['fill']['startColor']['rgb'])->toBe('AABBCC')
        ->and($styles[3]['fill']['startColor']['rgb'])->toBe('AABBCC');
});
