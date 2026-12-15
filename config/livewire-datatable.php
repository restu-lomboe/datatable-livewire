<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Template System
    |--------------------------------------------------------------------------
    |
    | This option controls which template theme the datatable uses.
    | Supported themes: 'tailwind', 'bootstrap'
    |
    | The 'tailwind' theme provides Tailwind CSS based styling.
    | The 'bootstrap' theme provides Bootstrap 5+ based styling.
    |
    */
    'template' => env('DATATABLE_TEMPLATE', 'tailwind'),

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
        'types' => ['excel', 'pdf'], // supported types: 'excel', 'pdf'
        'orientation' => 'portrait', // portrait or landscape
        'paper_size' => 'a4',
        'dropdown' => [
            'position' => 'top', // top, bottom, both
            'trigger_class' => 'inline-flex items-center px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-sm hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700',
            'menu_class' => 'absolute left-0 z-10 mt-2 w-35 origin-top-right rounded-sm bg-white dark:bg-gray-800 shadow-lg ring-1 ring-gray-900/5 ring-opacity-5 focus:outline-none',
            'item_class' => 'block w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 text-left',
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
    | Here you can modify the CSS classes for various elements of the datatable.
    | This allows for complete customization of the datatable's appearance.
    |
    */
    'theme' => [
        'wrapper' => 'w-full border border-gray-200 rounded-sm dark:border-gray-700 grid grid-cols-4',

        // Filter panel
        'filter_panel' => 'transition duration-300 ease-in-out p-4 border-r border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800',
        'filter_header' => 'flex justify-between items-center',
        'filter_header_title' => 'text-sm text-gray-600 dark:text-gray-400',
        'filter_close_button' => 'inline-flex items-center text-sm font-medium text-gray-800 disabled:pointer-events-none dark:text-white cursor-pointer hover:text-gray-500 dark:hover:text-gray-300',
        'filter_close_button_icon' => 'shrink-0 size-5',
        'filter_content' => 'flex flex-col mt-4 space-y-4',
        'filter_label' => 'text-sm text-gray-600 dark:text-gray-400',
        'filter_list' => 'list-filter',
        'filter_hint' => 'mb-2 text-xs leading-5 text-gray-400 dark:text-gray-500',
        'filter_items' => 'max-w-sm space-y-3',
        'filter_item' => 'flex gap-2 items-center justify-between',
        'filter_input_wrapper' => 'relative',
        'filter_input' => 'py-2.5 sm:py-3 px-4 ps-33 block w-full border-gray-200 rounded-sm sm:text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-900 dark:border-gray-700 dark:text-gray-400 dark:placeholder-gray-500 dark:focus:ring-gray-600',
        'filter_select_wrapper' => 'absolute inset-y-0 start-0 flex items-center text-gray-500',
        'filter_select' => 'text-sm block w-30 border-l border-gray-200 dark:border-gray-700 rounded-l dark:text-gray-500 dark:bg-gray-900 py-3',
        'filter_select_label' => 'sr-only',
        'filter_delete_button' => 'inline-flex items-center text-xs font-medium text-gray-800 disabled:pointer-events-none dark:text-white cursor-pointer hover:text-red-500 dark:hover:text-red-300',
        'filter_delete_button_wrapper' => '',
        'filter_delete_button_icon' => 'shrink-0 size-5',
        'filter_actions' => 'flex items-center justify-between',
        'filter_add_button' => 'py-2 pl-2 pr-3 inline-flex items-center gap-x-1 text-sm font-medium rounded-sm border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 dark:bg-gray-800 dark:border-gray-700 dark:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700 disabled:cursor-not-allowed disabled:opacity-50',
        'filter_add_button_icon' => 'shrink-0 size-5',
        'filter_reset_button' => 'py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-sm border border-yellow-200 bg-white text-yellow-800 shadow-2xs hover:bg-yellow-50 focus:outline-hidden focus:bg-yellow-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-yellow-400 dark:hover:bg-gray-700 dark:focus:bg-gray-700',
        'filter_reset_button_icon' => 'shrink-0 size-5',
        'filter_apply_button' => 'py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-sm border border-green-200 bg-white text-green-800 shadow-2xs hover:bg-green-50 focus:outline-hidden focus:bg-green-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-green-400 dark:hover:bg-gray-700 dark:focus:bg-gray-700',
        'filter_apply_button_icon' => 'shrink-0 size-5',
        'filter_button' => 'py-2 px-2 inline-flex items-center gap-x-2 text-sm font-medium rounded-sm border border-gray-200 text-gray-800 hover:text-blue-500 hover:bg-gray-50 focus:outline-hidden focus:border-gray-500 focus:text-gray-500 disabled:opacity-50 disabled:pointer-events-none dark:border-gray-700 dark:text-white dark:hover:text-gray-300 dark:hover:border-gray-300 bg-white dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:bg-gray-700',
        'filter_button_icon' => 'shrink-0 size-5',
        'filter_main_content_span' => '$filter ? "col-span-3" : "col-span-4"',

        'main_wrapper' => 'col-span-4',
        'main_wrapper_with_filter' => 'col-span-3',

        'search_wrapper' => 'pb-4 px-3 pt-3 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white dark:bg-gray-800',
        'controls_wrapper' => 'flex justify-between sm:flex-row items-center gap-4 w-full justify-between pt-3 px-3',

        // Per page select
        'per_page_wrapper' => 'flex items-center gap-2',
        'per_page_select' => 'w-20 py-2.5 px-4 block border border-gray-300 rounded-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200',
        'per_page_text' => 'text-sm text-gray-400 dark:text-gray-500',
        'controls_layout_top' => 'flex items-center justify-between gap-4',
        'controls_layout_bottom' => 'flex items-center justify-between gap-2',

        // Search input
        'search_input_wrapper' => 'w-full sm:w-auto relative',
        'search_input' => 'w-full sm:w-auto pl-10 rounded-sm border px-2 py-1.5 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500 dark:focus:border-blue-400 dark:focus:ring-blue-400 shadow-sm disabled:cursor-not-allowed disabled:opacity-50',
        'search_icon_wrapper' => 'absolute inset-y-0 left-0 flex items-center pl-3',
        'search_icon' => 'h-5 w-5 text-gray-400 dark:text-gray-500',
        'export_wrapper' => 'flex gap-2 items-center',
        'export_dropdown_wrapper' => 'relative',
        'export_dropdown_arrow' => '-mr-1 ml-2 h-5 w-5',
        'export_button' => 'px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-offset-gray-800',
        'export_icon' => 'w-4 h-4 mr-2',

        // Table
        'table_wrapper' => 'overflow-x-auto border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow',
        'table' => 'min-w-full divide-y divide-gray-200 dark:divide-gray-700',

        // Table head
        'thead' => '',
        'thead_row' => '',
        'th' => 'px-6 py-3 bg-gray-50 dark:bg-gray-700/50 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider',
        'th_sort_button' => 'group inline-flex items-center gap-x-2 hover:text-gray-700 dark:hover:text-gray-200',
        'th_sort_icon_wrapper' => 'inline-flex rounded p-1 transition',
        'th_sort_icon_active' => 'size-4 text-blue-500',
        'th_sort_icon_inactive' => 'size-4 text-gray-400 dark:text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-200',
        'th_text' => 'text-gray-700 dark:text-gray-200 capitalize',

        // Table body
        'tbody' => 'divide-y divide-gray-200 dark:divide-gray-700',
        'tr' => 'hover:bg-gray-50 dark:hover:bg-gray-700/25 transition',
        'tr_selected' => 'bg-blue-50 dark:bg-blue-900/20',
        'td' => 'px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-200',
        'selection_th' => 'w-12 pr-0',
        'selection_td' => 'w-12 pr-0',
        'selection_checkbox' => 'size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800',
        'selection_header_checkbox' => 'size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800',
        'selection_banner' => 'flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 bg-blue-50 px-4 py-2 text-sm dark:border-gray-700 dark:bg-blue-900/20',
        'selection_banner_text' => 'font-medium text-blue-900 dark:text-blue-100',
        'selection_banner_actions' => 'flex items-center gap-3',
        'selection_select_all' => 'font-medium text-blue-700 hover:text-blue-900 dark:text-blue-300 dark:hover:text-blue-100',
        'selection_apply' => 'rounded-sm bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600',
        'selection_clear' => 'text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white',

        // Column-specific cell styling
        // 'td_id' => 'font-mono text-gray-500 dark:text-gray-400', // Example: ID column styling
        // 'td_created_at' => 'text-xs', // Example: Date column styling
        // 'td_status' => 'text-center', // Example: Status column styling
        // 'td_email' => 'font-medium', // Example: Email column styling
        // 'td_actions' => 'text-right space-x-2', // Example: Actions column styling

        // Empty state
        'empty_wrapper' => 'px-6 py-8 text-center',
        'empty_content' => 'flex flex-col items-center justify-center',
        'empty_icon' => 'size-16 text-gray-400 dark:text-gray-500 mb-2',
        'empty_text' => 'text-gray-500 dark:text-gray-400 text-sm font-medium',

        // Pagination
        'pagination_wrapper' => 'p-4 bg-white dark:bg-gray-800',

        // Date filter
        'date_filter_button' => 'inline-flex items-center gap-x-2 px-3 py-2 text-sm font-medium rounded-sm border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
        'date_filter_button_icon' => 'size-4',
        'date_filter_modal' => 'relative max-w-md w-full mx-4 bg-white dark:bg-gray-800 rounded-sm shadow-xl border border-gray-200 dark:border-gray-700',
        'date_filter_header' => 'flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700',
        'date_filter_title' => 'text-lg font-semibold text-gray-900 dark:text-white',
        'date_filter_close' => 'inline-flex items-center text-sm font-medium text-gray-800 dark:text-white cursor-pointer hover:text-gray-500 dark:hover:text-gray-300',
        'date_filter_body' => 'px-6 py-4 space-y-4',
        'date_filter_column_label' => 'text-xs font-medium text-gray-500 dark:text-gray-400 mb-1 block',
        'date_filter_column_select' => 'w-full py-1.5 px-3 block border border-gray-300 dark:border-gray-600 rounded-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-200',
        'date_filter_date_row' => 'flex items-end gap-3',
        'date_filter_date_group' => 'flex flex-col flex-1',
        'date_filter_date_input' => 'py-1.5 px-3 block border border-gray-300 dark:border-gray-600 rounded-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-200 w-full',
        'date_filter_date_separator' => 'text-sm text-gray-500 dark:text-gray-400 pb-1.5',
        'date_filter_footer' => 'flex items-center justify-end gap-2 px-6 py-4 border-t border-gray-200 dark:border-gray-700',
        'date_filter_apply' => 'py-2 px-4 text-sm font-medium text-white bg-blue-600 rounded-sm hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed',
        'date_filter_reset' => 'py-2 px-4 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-sm hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer',
        'date_filter_cancel' => 'py-2 px-4 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-sm hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer',
        'date_filter_badge' => 'inline-flex items-center gap-1 px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-sm dark:bg-blue-900 dark:text-blue-200',
        'date_filter_badge_remove' => 'text-blue-600 hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-100 cursor-pointer text-lg leading-none',

        // Custom export modal
        'custom_export_modal' => 'relative max-w-3xl w-full mx-4 bg-white dark:bg-gray-800 rounded-sm shadow-xl border border-gray-200 dark:border-gray-700',
        'custom_export_header' => 'flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700',
        'custom_export_title' => 'text-lg font-semibold text-gray-900 dark:text-white',
        'custom_export_close' => 'inline-flex items-center text-sm font-medium text-gray-800 dark:text-white cursor-pointer hover:text-gray-500 dark:hover:text-gray-300',
        'custom_export_body' => 'px-6 py-4 max-h-96 overflow-y-auto',
        'custom_export_select_all' => 'flex gap-3 mb-4',
        'custom_export_select_all_btn' => 'text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 cursor-pointer',
        'custom_export_deselect_all_btn' => 'text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-300 cursor-pointer',
        'custom_export_columns' => 'space-y-4',
        'custom_export_group' => '',
        'custom_export_group_title' => 'text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2',
        'custom_export_group_columns' => 'grid grid-cols-2 sm:grid-cols-3 gap-2',
        'custom_export_label' => 'inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:text-gray-900 dark:hover:text-white',
        'custom_export_checkbox' => 'rounded-sm border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:bg-gray-700 dark:focus:ring-offset-gray-800',
        'custom_export_footer' => 'flex items-center justify-between px-6 py-4 border-t border-gray-200 dark:border-gray-700',
        'custom_export_type_wrapper' => 'flex items-center gap-2',
        'custom_export_type_label' => 'text-sm text-gray-600 dark:text-gray-400',
        'custom_export_type_select' => 'py-1.5 px-3 block border border-gray-300 dark:border-gray-600 rounded-sm text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 disabled:opacity-50 dark:bg-gray-700 dark:text-gray-200 w-25',
        'custom_export_actions' => 'flex items-center gap-2',
        'custom_export_cancel' => 'py-2 px-4 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-sm hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer',
        'custom_export_submit' => 'py-2 px-4 text-sm font-medium text-white bg-blue-600 rounded-sm hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed',
    ],

    /*
    |--------------------------------------------------------------------------
    | Bootstrap Template Classes Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Bootstrap template rendering and styling.
    |
    */
    'bootstrap_theme' => [
        // Container & Layout
        'container' => 'container-fluid px-0',
        'card' => 'card border shadow-sm',
        'card_header' => 'card-header bg-white border-bottom p-3',
        'card_body' => 'card-body',
        'card_footer' => 'card-footer bg-white border-top py-3',

        // Filter Panel
        'filter_panel' => 'card border-0 shadow-sm h-100',
        'filter_header' => 'card-header bg-primary bg-opacity-10 border-bottom py-4',
        'filter_header_title' => 'mb-0 fw-600',
        'filter_close_button' => 'btn-close',
        'filter_content' => 'card-body',
        'filter_hint' => 'd-block text-secondary small mb-2',
        'filter_items' => 'filter-items space-y-3',
        'filter_item' => 'mb-3',
        'filter_input_group' => 'input-group input-group-sm',
        'filter_input' => 'form-control border-primary border-opacity-25',
        'filter_select' => 'form-select border-primary border-opacity-25',
        'filter_delete_button' => 'btn btn-sm btn-link text-danger text-decoration-none mt-2 d-block w-100',
        'filter_actions' => 'd-flex justify-content-between gap-2',
        'filter_add_button' => 'btn btn-sm btn-primary w-100',
        'filter_reset_button' => 'btn btn-sm btn-outline-warning w-100',
        'filter_apply_button' => 'btn btn-sm btn-success w-100',

        // Header Controls
        'header_row' => 'row g-3 align-items-center',
        'search_col' => 'col-md-6 col-lg-5',
        'controls_col' => 'col-md-6 col-lg-7',
        'search_input_group' => 'input-group input-group-md',
        'search_input' => 'form-control border-secondary border-opacity-25',
        'search_icon' => 'input-group-text bg-white border-secondary border-opacity-25',

        // Controls
        'controls_flex' => 'd-flex gap-2 justify-content-end flex-wrap align-items-center',
        'per_page_group' => 'input-group input-group-sm',
        'per_page_select' => 'form-select form-select-md border-secondary border-opacity-25 w-25',
        'filter_button' => 'btn btn-md btn-outline-primary',
        'export_dropdown' => 'dropdown',
        'export_button' => 'btn btn-md btn-outline-info dropdown-toggle',
        'export_menu' => 'dropdown-menu dropdown-menu-end',
        'export_item' => 'dropdown-item',

        // Table
        'table_responsive' => 'table-responsive',
        'table' => 'table table-hover align-middle mb-0',
        'table_style' => 'font-size: 0.95rem;',
        'thead' => 'table-light',
        'thead_row' => 'fw-600',
        'th' => 'border-bottom-2 text-secondary fw-600 py-3 px-4',
        'th_button' => 'btn btn-link btn-sm text-dark text-decoration-none p-0 d-inline-flex align-items-center',
        'th_button_style' => 'font-weight: 600;',
        'th_sort_icon' => 'ms-2',
        'sort_icon_asc' => 'bi bi-sort-up',
        'sort_icon_desc' => 'bi bi-sort-down',
        'sort_icon_neutral' => 'bi bi-arrow-up-down',
        'sort_icon_color_active' => 'color: #0d6efd; font-size: 1rem;',
        'sort_icon_color_inactive' => 'font-size: 0.9rem;',
        'sort_icon_inactive_class' => 'opacity-50',

        // Tbody
        'tbody' => 'tbody',
        'tr' => 'border-bottom',
        'tr_selected' => 'table-active',
        'td' => 'px-4 py-3',
        'selection_th' => 'text-center',
        'selection_td' => 'text-center',
        'selection_checkbox' => 'form-check-input',
        'selection_header_checkbox' => 'form-check-input',
        'selection_banner' => 'd-flex flex-wrap justify-content-between align-items-center gap-2 px-4 py-2 border-bottom bg-light',
        'selection_banner_text' => 'small fw-semibold text-primary',
        'selection_banner_actions' => 'd-flex align-items-center gap-3',
        'selection_select_all' => 'btn btn-sm btn-link text-decoration-none p-0',
        'selection_apply' => 'btn btn-sm btn-primary',
        'selection_clear' => 'btn btn-sm btn-outline-secondary',

        // Column-specific cell styling
        // 'td_id' => 'font-mono text-gray-500 dark:text-gray-400', // Example: ID column styling
        // 'td_created_at' => 'text-xs', // Example: Date column styling
        // 'td_status' => 'text-center', // Example: Status column styling
        // 'td_email' => 'font-medium', // Example: Email column styling
        // 'td_actions' => 'text-right space-x-2', // Example: Actions column styling

        // Empty State
        'empty_wrapper' => 'text-center py-5',
        'empty_content' => 'text-secondary',
        'empty_icon' => 'bi bi-inbox',
        'empty_icon_style' => 'font-size: 2.5rem;',

        // Pagination
        'pagination_wrapper' => 'd-flex justify-content-between align-items-center',
        'pagination_info' => 'text-muted',
        'pagination_controls' => 'd-flex gap-2',

        // Date filter
        'date_filter_button' => 'btn btn-sm btn-outline-secondary',
        'date_filter_button_icon' => '',
        'date_filter_modal_backdrop' => 'modal-backdrop fade show',
        'date_filter_modal_wrapper' => 'modal d-block',
        'date_filter_modal_dialog' => 'modal-dialog modal-dialog-centered',
        'date_filter_modal_content' => 'modal-content border shadow',
        'date_filter_header' => 'modal-header',
        'date_filter_title' => 'modal-title',
        'date_filter_close' => 'btn-close',
        'date_filter_body' => 'modal-body',
        'date_filter_column_label' => 'form-label small text-secondary mb-1',
        'date_filter_column_select' => 'form-select',
        'date_filter_date_row' => 'd-flex align-items-end gap-3',
        'date_filter_date_group' => 'd-flex flex-column flex-fill',
        'date_filter_date_input' => 'form-control',
        'date_filter_date_separator' => 'text-secondary pb-1 small',
        'date_filter_footer' => 'modal-footer',
        'date_filter_apply' => 'btn btn-sm btn-primary',
        'date_filter_reset' => 'btn btn-sm btn-outline-secondary',
        'date_filter_cancel' => 'btn btn-sm btn-secondary',
        'date_filter_badge' => 'badge bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center gap-1 text-white',
        'date_filter_badge_remove' => 'btn-close btn-close-sm',

        // Custom Export Modal
        'custom_export_backdrop' => 'modal-backdrop fade show',
        'custom_export_wrapper' => 'modal d-block',
        'custom_export_dialog' => 'modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable',
        'custom_export_content' => 'modal-content border shadow',
        'custom_export_header' => 'modal-header',
        'custom_export_title' => 'modal-title',
        'custom_export_close' => 'btn-close',
        'custom_export_body' => 'modal-body',
        'custom_export_select_all' => 'd-flex gap-2 mb-3',
        'custom_export_select_all_btn' => 'btn btn-sm btn-outline-primary',
        'custom_export_deselect_all_btn' => 'btn btn-sm btn-outline-secondary',
        'custom_export_group_title' => 'text-muted text-uppercase small fw-bold mb-2',
        'custom_export_group_columns' => 'row g-2',
        'custom_export_checkbox_col' => 'col-6 col-md-4',
        'custom_export_checkbox_wrapper' => 'form-check',
        'custom_export_checkbox' => 'form-check-input',
        'custom_export_label' => 'form-check-label',
        'custom_export_footer' => 'modal-footer d-flex justify-content-between',
        'custom_export_type_wrapper' => 'd-flex align-items-center gap-2 flex-wrap',
        'custom_export_type_label' => 'form-label mb-0 text-nowrap',
        'custom_export_type_select' => 'form-select form-select-sm w-auto',
        'custom_export_actions' => 'd-flex gap-2',
        'custom_export_cancel' => 'btn btn-sm btn-secondary',
        'custom_export_submit' => 'btn btn-sm btn-primary',
    ],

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
    | Advanced Filter
    |--------------------------------------------------------------------------
    |
    | This option controls the visibility of the advanced filter.
    |
    */
    'advanced_filter' => true,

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
