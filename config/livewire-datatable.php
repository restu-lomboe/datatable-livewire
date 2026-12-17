<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Per Page Options
    |--------------------------------------------------------------------------
    |
    | This option controls the default pagination options that are shown
    | in the datatable. You can modify these to any values you want.
    | Use 'all' to represent "All" records.
    |
    */
    'per_page_options' => [10, 25, 50, 100, 'all'],

    /*
    |--------------------------------------------------------------------------
    | Default Per Page
    |--------------------------------------------------------------------------
    |
    | Initial number of rows shown per page. Override per component with the
    | :perPage mount parameter. Use 'all' to show all records.
    |
    */
    'per_page' => env('DATATABLE_PER_PAGE', 10),

    /*
    |--------------------------------------------------------------------------
    | Export Options
    |--------------------------------------------------------------------------
    |
    | Configure the export functionality of the datatable here.
    |
    */
    'export' => [
        'enabled' => true,
        'features' => [
            'custom_export' => true,
        ],
        'types' => ['excel', 'pdf'], // supported types: 'excel', 'pdf'
        'orientation' => 'portrait', // portrait or landscape
        'paper_size' => 'a4',
        'dropdown' => [
            'position' => 'top', // top, bottom, both
            'trigger_class' => '',
            'menu_class' => '',
            'item_class' => '',
            'trigger_text' => 'Export',
            'excel_text' => 'Excel',
            'pdf_text' => 'PDF',
        ],
        // Columns/patterns to exclude from export (applies to custom export modal & file exports)
        // - exact column keys (supports dot notation, e.g. 'password', 'user.password', 'secret_token')
        // - patterns use Str::is() wildcards, e.g. '*_id' hides user_id, post_id, department.user_id
        'exclude_columns' => [],
        'exclude_patterns' => ['*_id'],

        // Conditional row highlighting (export only, Excel and PDF)
        // Conditions use raw row values before formatters. Add named groups for
        // multiple colors, or use a flat ['match' => 'any', 'rules' => [...]] array.
        'row_conditions' => [],
        'row_styles' => [],

        // Export batch sizes and PDF document size limit
        // Excel uses query chunks; PDF renders one complete document and is capped by max_pdf_rows.
        'chunk_size' => env('DATATABLE_EXCEL_CHUNK', 1000),
        'pdf_chunk_size' => env('DATATABLE_PDF_CHUNK', 2000),
        'max_pdf_rows' => env('DATATABLE_PDF_MAX_ROWS', 5000),
    ],

    /*
    |--------------------------------------------------------------------------
    | CSS Classes
    |--------------------------------------------------------------------------
    |
    | Class names are added alongside the package's native lwd-* selectors.
    | Override values with framework classes or application-specific classes.
    |
    */
    'theme' => array_fill_keys([
        'wrapper',
        'filter_panel',
        'filter_header',
        'filter_header_title',
        'filter_close_button',
        'filter_close_button_icon',
        'filter_content',
        'filter_label',
        'filter_list',
        'filter_hint',
        'filter_items',
        'filter_item',
        'filter_input_wrapper',
        'filter_input',
        'filter_date_range',
        'filter_date_heading',
        'filter_date_heading_icon',
        'filter_date_heading_copy',
        'filter_date_title',
        'filter_date_description',
        'filter_date_fields',
        'filter_date_boundary',
        'filter_date_label',
        'filter_date_separator',
        'filter_date_input',
        'filter_select_wrapper',
        'filter_select',
        'filter_select_label',
        'filter_select_control',
        'filter_select_search_wrapper',
        'filter_select_search_icon',
        'filter_select_search',
        'filter_select_options',
        'filter_select_option',
        'filter_select_selected',
        'filter_select_chip',
        'filter_select_empty',
        'filter_select_loading',
        'filter_delete_button',
        'filter_delete_button_wrapper',
        'filter_delete_button_icon',
        'filter_actions',
        'filter_add_button',
        'filter_add_button_icon',
        'filter_reset_button',
        'filter_reset_button_icon',
        'filter_apply_button',
        'filter_apply_button_icon',
        'filter_button',
        'filter_button_icon',
        'filter_main_content_span',
        'main_wrapper',
        'main_wrapper_with_filter',
        'search_wrapper',
        'controls_wrapper',
        'per_page_wrapper',
        'per_page_select',
        'per_page_text',
        'controls_layout_top',
        'controls_layout_bottom',
        'search_input_wrapper',
        'search_input',
        'search_icon_wrapper',
        'search_icon',
        'export_wrapper',
        'export_dropdown_wrapper',
        'export_dropdown_arrow',
        'export_button',
        'export_icon',
        'table_wrapper',
        'table',
        'thead',
        'thead_row',
        'th',
        'th_sort_button',
        'th_sort_icon_wrapper',
        'th_sort_icon_active',
        'th_sort_icon_inactive',
        'th_text',
        'tbody',
        'tr',
        'tr_selected',
        'td',
        'selection_th',
        'selection_td',
        'selection_checkbox',
        'selection_header_checkbox',
        'selection_banner',
        'selection_banner_text',
        'selection_banner_actions',
        'selection_select_all',
        'selection_apply',
        'selection_clear',
        'empty_wrapper',
        'empty_content',
        'empty_icon',
        'empty_text',
        'pagination_wrapper',
        'date_filter_button',
        'date_filter_button_icon',
        'date_filter_modal',
        'date_filter_header',
        'date_filter_title',
        'date_filter_close',
        'date_filter_body',
        'date_filter_column_label',
        'date_filter_column_select',
        'date_filter_date_row',
        'date_filter_date_group',
        'date_filter_date_input',
        'date_filter_date_separator',
        'date_filter_footer',
        'date_filter_apply',
        'date_filter_reset',
        'date_filter_cancel',
        'date_filter_badge',
        'date_filter_badge_remove',
        'custom_export_modal',
        'custom_export_header',
        'custom_export_title',
        'custom_export_close',
        'custom_export_body',
        'custom_export_select_all',
        'custom_export_select_all_btn',
        'custom_export_deselect_all_btn',
        'custom_export_columns',
        'custom_export_group',
        'custom_export_group_title',
        'custom_export_group_columns',
        'custom_export_label',
        'custom_export_checkbox',
        'custom_export_footer',
        'custom_export_type_wrapper',
        'custom_export_type_label',
        'custom_export_type_select',
        'custom_export_actions',
        'custom_export_cancel',
        'custom_export_submit',
    ], ''),

    /*
    |--------------------------------------------------------------------------
    | Default Pagination Options
    |--------------------------------------------------------------------------
    |
    | This option controls the default pagination links that are shown
    | in the datatable. You can modify these to any values you want.
    | default use paginate, you can change to simplePaginate
    |
    */
    'default_pagination' => 'paginate',

    /*
    |--------------------------------------------------------------------------
    | Default Sort Direction
    |--------------------------------------------------------------------------
    |
    | This option controls the default sort direction for all columns
    | in the datatable.
    |
    */
    'default_sort_direction' => 'asc',

    /*
    |--------------------------------------------------------------------------
    | Debounce Time (ms)
    |--------------------------------------------------------------------------
    |
    | This option controls the debounce time for the search input in milliseconds.
    |
    */
    'search_debounce' => 300,

    /*
    |--------------------------------------------------------------------------
    | Responsive Table Mode
    |--------------------------------------------------------------------------
    |
    | Choose horizontal scrolling or card rows on small screens. Supported
    | modes are "scroll" and "cards"; cards are only used below 640px.
    |
    */
    'responsive' => [
        'mode' => 'scroll',
    ],

    /*
    |--------------------------------------------------------------------------
    | Advanced Filter
    |--------------------------------------------------------------------------
    |
    | Controls whether advanced filtering is available globally.
    |
    */
    'advanced_filter' => true,

    /*
    |--------------------------------------------------------------------------
    | Date Range Filter
    |--------------------------------------------------------------------------
    |
    | Controls the date range filter independently from the advanced filter.
    |
    */
    'date_filter' => [
        'enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Schema Cache TTL (seconds)
    |--------------------------------------------------------------------------
    |
    | Cache duration for Schema::getColumnListing / getColumnType lookups.
    | Reduces repeated information_schema queries to one per table per TTL.
    | Set to 0 to disable caching (always hit DB).
    |
    */
    'schema_cache_ttl' => env('DATATABLE_SCHEMA_CACHE_TTL', 3600),

    /*
    |--------------------------------------------------------------------------
    | Max All Records
    |--------------------------------------------------------------------------
    |
    | Safety limit for per_page="all" to prevent OOM when user selects "All".
    | Export uses cursor (streaming) and is not limited.
    |
    */
    'max_all_records' => env('DATATABLE_MAX_ALL', 5000),

    /*
    |--------------------------------------------------------------------------
    | Row Selection
    |--------------------------------------------------------------------------
    |
    | A checkbox column is enabled by adding a formatter with type "checkbox".
    | Selection state is owned by the component; the formatter only renders
    | the input. Keys are always validated against the current page.
    |
    | payload: "keys" (default), "rows", or "both". "rows" contains only
    |          displayed columns unless selection.columns is set.
    | dispatch: "change" dispatches on every change, "manual" requires the
    |           user to click Apply selection.
    | row_key: optional column used as the stable row identifier. Defaults to
    |          the model's primary key, or "id" for API sources.
    |
    */
    'selection' => [
        'row_key' => env('DATATABLE_ROW_KEY'),
        'event' => 'datatable-selection-changed',
        'payload' => 'keys',
        'columns' => [],
        'max_rows' => 100,
        'max_keys' => 5000,
        'dispatch' => 'change',
        'clear_on_query_change' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Session Persistence
    |--------------------------------------------------------------------------
    |
    | Keep advanced filter & search in Laravel session so closing the
    | filter panel does not reset it and it survives page reloads.
    | Disable with DATATABLE_SESSION=false.
    |
    */
    'session' => [
        'enabled' => env('DATATABLE_SESSION', true),
    ],
];
