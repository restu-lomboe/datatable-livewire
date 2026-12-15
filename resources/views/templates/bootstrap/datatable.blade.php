<div>
    <style>
        .blur {
            filter: blur(2px);
            pointer-events: none;
            user-select: none;
        }
    </style>
    @error('pdfExport')
        <div class="alert alert-warning m-3" role="alert">{{ $message }}</div>
    @enderror
    <div data-class="container"
        class="@if ($filter) row @else {{ $this->getClass('container') }} @endif">
        @if ($filter)
            <div wire:transition @class(['col-lg-3', 'pe-0'])>
                <div data-class="filter-panel" @class([$this->getClass('filter_panel'), 'h-100'])
                    style="border-top-right-radius: 0 !important;">
                    <div data-class="filter_header" @class([$this->getClass('filter_header')])
                        style="border-top-right-radius: 0 !important;">
                        <div @class(['d-flex', 'justify-content-between', 'align-items-center'])>
                            <h6 data-class="filter_header_title" @class([$this->getClass('filter_header_title')])>
                                <i @class(['bi', 'bi-funnel', 'me-2'])></i>Filters
                            </h6>
                            <button type="button" wire:click="closeFilter" data-class="filter_close_button"
                                @class([$this->getClass('filter_close_button')]) aria-label="Close"></button>
                        </div>
                    </div>
                    <div data-class="filter_content" @class([$this->getClass('filter_content')])>
                        <small data-class="filter_hint" @class([$this->getClass('filter_hint')])>
                            Separate values with commas. A row matches any of them.
                        </small>
                        <div data-class="filter_items" @class([$this->getClass('filter_items')])>
                            @foreach ($filterBy as $index => $filterValue)
                                <div wire:key="filter-row-{{ $index }}" data-class="filter_item"
                                    @class([$this->getClass('filter_item'), 'row g-2 align-items-center'])>
                                    <div class="{{ $loop->first ? 'col-12' : 'col-11' }}">
                                        <div data-class="filter_input_group" @class([$this->getClass('filter_input_group')])>
                                            <select data-class="filter_select" @class([$this->getClass('filter_select'), 'pe-4'])
                                                wire:model="filterBy.{{ $index }}">
                                                <option disabled value="">Select field</option>
                                                @foreach ($this->filterByColumn as $colKey => $colLabel)
                                                    <option value="{{ $colKey }}">{{ $colLabel }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" data-class="filter_input"
                                                @class([$this->getClass('filter_input')]) wire:model="query.{{ $index }}"
                                                wire:keydown.enter.prevent="filterData"
                                                placeholder="Value... (comma separated)">
                                        </div>
                                    </div>
                                    @if (!$loop->first)
                                        <div @class(['col-1', 'mt-0'])>
                                            <button type="button" wire:click="deleteFilter({{ $loop->index }})"
                                                data-class="filter_delete_button" @class([$this->getClass('filter_delete_button')])
                                                title="Delete Filter">
                                                <i @class(['bi', 'bi-trash'])></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                @error('filterBy.' . $index)
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                                @error('query.' . $index)
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endforeach
                        </div>
                        <hr @class(['my-3'])>
                        <div data-class="filter_actions" @class([$this->getClass('filter_actions')])>
                            <button type="button" wire:click="addFilter" wire:loading.attr="disabled"
                                data-class="filter_add_button" {{ $disabledAddFilterButton ? 'disabled' : '' }}
                                @class([$this->getClass('filter_add_button')])>
                                <i wire:loading.remove wire:target="addFilter" @class(['bi', 'bi-plus', 'me-1'])></i>
                                <span wire:loading.remove wire:target="addFilter">Filter</span>
                                <span wire:loading wire:target="addFilter">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                </span>
                            </button>
                            <button type="button" wire:click="resetFilter" data-class="filter_reset_button"
                                @class([$this->getClass('filter_reset_button')])>
                                <i wire:loading.remove wire:target="resetFilter" @class(['bi', 'bi-arrow-clockwise', 'me-1'])></i>
                                <span wire:loading.remove wire:target="resetFilter">Reset</span>
                                <span wire:loading wire:target="resetFilter">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                </span>
                            </button>
                            <button type="button" wire:click="filterData" data-class="filter_apply_button"
                                @class([$this->getClass('filter_apply_button')])>
                                <i wire:loading.remove wire:target="filterData" @class(['bi', 'bi-funnel', 'me-1'])></i>
                                <span wire:loading.remove wire:target="filterData">Filter</span>
                                <span wire:loading wire:target="filterData">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div wire:transition data-class="card" @class([$filter ? 'col-lg-9 px-0' : '', $this->getClass('card')])
            style="{{ $filter ? 'border-top-left-radius: 0 !important;' : '' }}">
            <!-- Header with Controls -->
            <div data-class="card_header" @class([$this->getClass('card_header')])>
                <div data-class="header_row" @class([$this->getClass('header_row')])>
                    <!-- Per Page -->
                    <div data-class="search_col" @class([$this->getClass('search_col')])>
                        <div @class(['d-flex', 'align-items-center', 'gap-2'])>
                            <select id="perPage" name="perPage" wire:model.live="perPage" data-class="per_page_select"
                                @class([$this->getClass('per_page_select')])>
                                @foreach ($pageOptions as $option)
                                    <option value="{{ $option }}" @selected((string) $perPage === (string) $option)>
                                        {{ $option === 'all' ? 'All' : $option }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="perPage" @class(['mb-0', 'text-nowrap', 'text-muted'])>Per Page</label>
                        </div>
                    </div>

                    <!-- Controls Right Side -->
                    <div data-class="controls_col" @class([$this->getClass('controls_col')])>
                        <div data-class="controls_flex" @class([$this->getClass('controls_flex')])>

                            @if ($dateFilterEnabled && $dateFilterColumn)
                                <div data-class="date_filter_badge" @class([$this->getClass('date_filter_badge')])>
                                    <span>{{ $this->dateFilterableColumns[$dateFilterColumn] ?? $dateFilterColumn }}:
                                        {{ $dateFilterStart ?: '...' }} &mdash; {{ $dateFilterEnd ?: '...' }}</span>
                                    <button type="button" wire:click="resetDateFilter"
                                        data-class="date_filter_badge_remove" @class([$this->getClass('date_filter_badge_remove')])></button>
                                </div>
                            @endif

                            <!-- Filter Button -->
                            @if ($model !== null && $showFiterButton)
                                <button type="button" wire:click="showFilter" data-class="filter_button"
                                    @class([$this->getClass('filter_button')]) title="Open advanced filters">
                                    <i class="bi bi-funnel"></i>
                                </button>
                            @endif

                            <!-- Date Filter Button -->
                            @if ($model !== null && count($this->dateFilterableColumns) > 0)
                                <button type="button" wire:click="showDateFilterPanel" data-class="date_filter_button"
                                    @class([$this->getClass('date_filter_button')]) title="Date Filter">
                                    <i @class(['bi', 'bi-calendar3'])></i>
                                </button>
                            @endif

                            <!-- Export Dropdown -->
                            @if ($enableExport && in_array(config('livewire-datatable.export.dropdown.position', 'top'), ['top', 'both']))
                                <div data-class="export_dropdown" @class([$this->getClass('export_dropdown')])>
                                    <button data-class="export_button" @class([$this->getClass('export_button')]) type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i @class(['bi', 'bi-download'])></i>
                                        <span @class(['d-none', 'd-sm-inline', 'ms-1'])>Export</span>
                                    </button>
                                    <ul data-class="export_menu" @class([$this->getClass('export_menu')])>
                                        @foreach ($exportTypes as $type)
                                            <li>
                                                <button wire:click="export('{{ $type }}')" type="button"
                                                    data-class="export_item" @class([$this->getClass('export_item')])>
                                                    @if ($type === 'excel')
                                                        <i @class(['bi', 'bi-file-earmark-spreadsheet', 'me-2'])></i>Excel
                                                    @elseif ($type === 'pdf')
                                                        <i @class(['bi', 'bi-file-earmark-pdf', 'me-2'])></i>PDF
                                                    @else
                                                        <i class="bi bi-download me-2"></i>{{ ucfirst($type) }}
                                                    @endif
                                                </button>
                                            </li>
                                        @endforeach
                                        @if ($model)
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <button wire:click="showCustomExportPanel" type="button"
                                                    data-class="export_item" @class([$this->getClass('export_item')])>
                                                    <i @class(['bi', 'bi-gear', 'me-2'])></i>Custom Export
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                            <!-- Search -->
                            <div>
                                <div data-class="search_input_group" @class([$this->getClass('search_input_group')])>
                                    <span data-class="search_icon" @class([$this->getClass('search_icon')])>
                                        <i @class(['bi', 'bi-search', 'text-secondary'])></i>
                                    </span>
                                    <input type="search" data-class="search_input" @class([$this->getClass('search_input')])
                                        wire:model.live.debounce.{{ $this->searchDebounce }}ms="search"
                                        placeholder="Search records..." {{ $filterDataSearch ? 'disabled' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($showDateFilter)
                <div data-class="date_filter_modal_backdrop" @class([$this->getClass('date_filter_modal_backdrop')])></div>
                <div data-class="date_filter_modal_wrapper" @class([$this->getClass('date_filter_modal_wrapper')]) tabindex="-1"
                    wire:click.self="closeDateFilterPanel">
                    <div data-class="date_filter_modal_dialog" @class([$this->getClass('date_filter_modal_dialog')])>
                        <div data-class="date_filter_modal_content" @class([$this->getClass('date_filter_modal_content')])>
                            <div data-class="date_filter_header" @class([$this->getClass('date_filter_header')])>
                                <h5 data-class="date_filter_title" @class([$this->getClass('date_filter_title')])>Date Filter</h5>
                                <button type="button" wire:click="closeDateFilterPanel"
                                    data-class="date_filter_close" @class([$this->getClass('date_filter_close')])></button>
                            </div>
                            <div data-class="date_filter_body" @class([$this->getClass('date_filter_body')])>
                                <div class="mb-3">
                                    <label data-class="date_filter_column_label"
                                        @class([$this->getClass('date_filter_column_label')])>Column</label>
                                    <select wire:model.live="dateFilterColumn" data-class="date_filter_column_select"
                                        @class([$this->getClass('date_filter_column_select')])>
                                        <option value="">Choose column...</option>
                                        @foreach ($this->dateFilterableColumns as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if ($dateFilterColumn)
                                    <div data-class="date_filter_date_row" @class([$this->getClass('date_filter_date_row')])>
                                        <div data-class="date_filter_date_group" @class([$this->getClass('date_filter_date_group')])>
                                            <label data-class="date_filter_column_label"
                                                @class([$this->getClass('date_filter_column_label')])>Start</label>
                                            <input type="date" wire:model.live.debounce.300ms="dateFilterStart"
                                                data-class="date_filter_date_input" @class([$this->getClass('date_filter_date_input')])>
                                        </div>
                                        <span data-class="date_filter_date_separator"
                                            @class([$this->getClass('date_filter_date_separator')])>to</span>
                                        <div data-class="date_filter_date_group" @class([$this->getClass('date_filter_date_group')])>
                                            <label data-class="date_filter_column_label"
                                                @class([$this->getClass('date_filter_column_label')])>End</label>
                                            <input type="date" wire:model.live.debounce.300ms="dateFilterEnd"
                                                data-class="date_filter_date_input" @class([$this->getClass('date_filter_date_input')])>
                                            @error('dateFilterEnd')
                                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div data-class="date_filter_footer" @class([$this->getClass('date_filter_footer')])>
                                <button type="button" wire:loading.attr="disabled" wire:click="resetDateFilter"
                                    data-class="date_filter_reset" @class([$this->getClass('date_filter_reset')])>Reset</button>
                                <button type="button" wire:loading.attr="disabled" wire:click="applyDateFilter"
                                    data-class="date_filter_apply" @class([$this->getClass('date_filter_apply')])>Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($this->hasSelection())
                <div data-class="selection_banner" @class([$this->getClass('selection_banner')])>
                    <div data-class="selection_banner_text" @class([$this->getClass('selection_banner_text')])>
                        @if ($selectAllMatching)
                            All {{ $this->getSelectionCount() }} matching rows selected
                            @if (count($excludedKeys) > 0)
                                ({{ count($excludedKeys) }} excluded)
                            @endif
                        @else
                            {{ $this->getSelectionCount() }} selected
                        @endif
                    </div>
                    <div data-class="selection_banner_actions" @class([$this->getClass('selection_banner_actions')])>
                        @if ($this->canSelectAllMatching())
                            <button type="button" wire:click="selectAllMatching"
                                data-class="selection_select_all" @class([$this->getClass('selection_select_all')])>
                                Select all {{ $this->getTotalCount() }} matching
                            </button>
                        @endif
                        @if (config('livewire-datatable.selection.dispatch', 'change') === 'manual')
                            <button type="button" wire:click="notifySelection"
                                data-class="selection_apply" @class([$this->getClass('selection_apply')])>
                                Apply selection
                            </button>
                        @endif
                        <button type="button" wire:click="clearSelection"
                            data-class="selection_clear" @class([$this->getClass('selection_clear')])>
                            Clear
                        </button>
                    </div>
                </div>
            @endif

            <!-- Table -->
            <div data-class="table_responsive" @class([$this->getClass('table_responsive')])>
                <table data-class="table" @class([$this->getClass('table')]) style="{{ $this->getClass('table_style') }}">
                    <thead data-class="thead" @class([$this->getClass('thead')])>
                        <tr data-class="thead_row" @class([$this->getClass('thead_row')])>
                            @foreach ($columns as $key => $column)
                                <th scope="col" data-class="th" @class([
                                    $this->getClass('th'),
                                    $this->isCheckboxColumn($key) ? $this->getClass('selection_th') : '',
                                ])>
                                    @if ($this->isCheckboxColumn($key))
                                        <input type="checkbox" wire:click="toggleSelectPage" wire:loading.attr="disabled"
                                            wire:key="selection-page-{{ $this->isPageSelected() ? 'all' : ($this->isPageIndeterminate() ? 'mixed' : 'none') }}"
                                            @checked($this->isPageSelected())
                                            x-init="$el.indeterminate = @js($this->isPageIndeterminate())"
                                            aria-label="{{ $column ?: 'Select all rows on this page' }}"
                                            data-class="selection_header_checkbox"
                                            @class([$this->getClass('selection_header_checkbox')])>
                                    @elseif (in_array($key, $sortable))
                                        <button data-class="th_button" @class([$this->getClass('th_button')])
                                            wire:click="sortBy('{{ $key }}')"
                                            wire:key="sort-{{ $key }}"
                                            style="{{ $this->getClass('th_button_style') }}">
                                            {{ $column }}
                                            <span data-class="th_sort_icon" @class([$this->getClass('th_sort_icon')])>
                                                @if ($sortField === $key)
                                                    @if ($sortDirection === 'asc')
                                                        <i data-class="sort_icon_asc" @class([$this->getClass('sort_icon_asc')])
                                                            style="{{ $this->getClass('sort_icon_color_active') }}"></i>
                                                    @else
                                                        <i data-class="sort_icon_desc" @class([$this->getClass('sort_icon_desc')])
                                                            style="{{ $this->getClass('sort_icon_color_active') }}"></i>
                                                    @endif
                                                @else
                                                    <i data-class="sort_icon_neutral" @class([
                                                        $this->getClass('sort_icon_neutral'),
                                                        $this->getClass('sort_icon_inactive_class'),
                                                    ])
                                                        style="{{ $this->getClass('sort_icon_color_inactive') }}"></i>
                                                @endif
                                            </span>
                                        </button>
                                    @else
                                        <span @class(['text-secondary'])>{{ $column }}</span>
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody wire:loading.class="blur" data-class="tbody" @class([$this->getClass('tbody')])>
                        @forelse($this->getQuery as $index => $item)
                            <tr wire:key="row-{{ $item->id ?? $index }}" id="row-{{ $item->id ?? $index }}"
                                data-class="tr" @class([
                                    $this->getClass('tr'),
                                    $this->isRowSelected($this->getRowKeyValue($item)) ? $this->getClass('tr_selected') : '',
                                ])>
                                @foreach ($columns as $key => $column)
                                    <td data-class="td" @class([
                                        $this->getClass('td'),
                                        $this->isCheckboxColumn($key) ? $this->getClass('selection_td') : '',
                                    ])
                                        wire:key="cell-{{ $key }}">
                                        <div data-class="td_{{ $key }}" @class([$this->getClass("td_{$key}")])>
                                            @if (isset($customColumns[$key]) && view()->exists($customColumns[$key]))
                                                @include($customColumns[$key], [
                                                    'item' => $item,
                                                    'value' => data_get($item, $key),
                                                ])
                                            @elseif (isset($customColumns[$key]))
                                                {{ data_get($item, $key) ?? '-' }}
                                            @else
                                                @if ($key === 'no')
                                                    @if ($sortField === 'no')
                                                        @if ($sortDirection === 'desc')
                                                            @if (config('livewire-datatable.default_pagination') == 'simplePaginate')
                                                                {{ $this->totals - (($this->getQuery->currentPage() - 1) * $this->getQuery->perPage() + $loop->parent->iteration) + 1 }}
                                                            @else
                                                                {{ $this->getQuery->total() - (($this->getQuery->currentPage() - 1) * $this->getQuery->perPage() + $loop->parent->iteration) + 1 }}
                                                            @endif
                                                        @else
                                                            {{ $loop->parent->iteration + ($this->getQuery->currentPage() - 1) * $this->getQuery->perPage() }}
                                                        @endif
                                                    @else
                                                        {{ $loop->parent->iteration + ($this->getQuery->currentPage() - 1) * $this->getQuery->perPage() }}
                                                    @endif
                                                @else
                                                    {!! $this->formatValue($key, data_get($item, $key), $item) !!}
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) }}" data-class="empty_wrapper"
                                    @class([$this->getClass('empty_wrapper')])>
                                    <div data-class="empty_content" @class([$this->getClass('empty_content')])>
                                        <i data-class="empty_icon" @class([$this->getClass('empty_icon')])
                                            style="{{ $this->getClass('empty_icon_style') }}"></i>
                                        <p @class(['mt-3', 'mb-0'])>
                                            <small>No records found</small>
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($this->getQuery->hasPages())
                <nav data-class="card_footer" @class([$this->getClass('card_footer')]) aria-label="Page navigation">
                    <div data-class="pagination_wrapper" @class([$this->getClass('pagination_wrapper')])>
                        <small data-class="pagination_info" @class([$this->getClass('pagination_info')])>
                            Showing
                            <strong>{{ ($this->getQuery->currentPage() - 1) * $this->getQuery->perPage() + 1 }}</strong>
                            to
                            <strong>{{ min($this->getQuery->currentPage() * $this->getQuery->perPage(), $this->getQuery->total()) }}</strong>
                            of
                            <strong>{{ $this->getQuery->total() }}</strong>
                            records
                        </small>
                        <div data-class="pagination_controls" @class([$this->getClass('pagination_controls')])>
                            {{ $this->getQuery->onEachSide(1)->links() }}
                        </div>
                    </div>
                </nav>
            @endif
        </div>
    </div>

    @if ($showCustomExport)
        <div wire:transition>
            <div data-class="custom_export_backdrop" @class([$this->getClass('custom_export_backdrop')])></div>
            <div data-class="custom_export_wrapper" @class([$this->getClass('custom_export_wrapper')]) tabindex="-1"
                wire:click.self="closeCustomExport">
                <div data-class="custom_export_dialog" @class([$this->getClass('custom_export_dialog')])>
                    <div data-class="custom_export_content" @class([$this->getClass('custom_export_content')])>
                        <div data-class="custom_export_header" @class([$this->getClass('custom_export_header')])>
                            <h5 data-class="custom_export_title" @class([$this->getClass('custom_export_title')])>Custom Export</h5>
                            <button type="button" data-class="custom_export_close" @class([$this->getClass('custom_export_close')])
                                wire:click="closeCustomExport"></button>
                        </div>
                        <div data-class="custom_export_body" @class([$this->getClass('custom_export_body')])>
                            <div data-class="custom_export_select_all" @class([$this->getClass('custom_export_select_all')])>
                                <button type="button" data-class="custom_export_select_all_btn"
                                    @class([$this->getClass('custom_export_select_all_btn')]) wire:click="selectAllExportColumns">Select
                                    All</button>
                                <button type="button" data-class="custom_export_deselect_all_btn"
                                    @class([$this->getClass('custom_export_deselect_all_btn')]) wire:click="deselectAllExportColumns">Deselect
                                    All</button>
                            </div>

                            @php $grouped = []; @endphp
                            @foreach ($this->exportColumns as $key => $label)
                                @php
                                    $group = str_contains($key, '.') ? Str::before($key, '.') : 'Main Table';
                                    $grouped[$group][] = ['key' => $key, 'label' => $label];
                                @endphp
                            @endforeach

                            @foreach ($grouped as $group => $cols)
                                <div class="mb-3">
                                    <h6 data-class="custom_export_group_title" @class([$this->getClass('custom_export_group_title')])>
                                        {{ Str::headline($group) }}</h6>
                                    <div data-class="custom_export_group_columns" @class([$this->getClass('custom_export_group_columns')])>
                                        @foreach ($cols as $col)
                                            <div data-class="custom_export_checkbox_col"
                                                @class([$this->getClass('custom_export_checkbox_col')])>
                                                <div data-class="custom_export_checkbox_wrapper"
                                                    @class([$this->getClass('custom_export_checkbox_wrapper')])>
                                                    <input type="checkbox" data-class="custom_export_checkbox"
                                                        @class([$this->getClass('custom_export_checkbox')])
                                                        id="ce-{{ Str::slug($col['key']) }}"
                                                        wire:click="toggleCustomExportColumn('{{ $col['key'] }}')"
                                                        {{ in_array($col['key'], $customExportColumns) ? 'checked' : '' }}>
                                                    <label data-class="custom_export_label"
                                                        @class([$this->getClass('custom_export_label')])
                                                        for="ce-{{ Str::slug($col['key']) }}">
                                                        {{ $col['label'] }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div data-class="custom_export_footer" @class([$this->getClass('custom_export_footer')])>
                            <div data-class="custom_export_type_wrapper" @class([$this->getClass('custom_export_type_wrapper')])>
                                <label data-class="custom_export_type_label" @class([$this->getClass('custom_export_type_label')])>Export
                                    as:</label>
                                <select wire:model.live="customExportType" data-class="custom_export_type_select"
                                    @class([$this->getClass('custom_export_type_select')])>
                                    <option value="excel">Excel</option>
                                    <option value="pdf">PDF</option>
                                </select>
                                @if ($customExportType === 'pdf')
                                    <label data-class="custom_export_type_label"
                                        @class([$this->getClass('custom_export_type_label'), 'ms-2'])>Size:</label>
                                    <select wire:model="customExportPaperSize" data-class="custom_export_type_select"
                                        @class([$this->getClass('custom_export_type_select')])>
                                        <option value="a4">A4</option>
                                        <option value="letter">Letter</option>
                                        <option value="legal">Legal</option>
                                        <option value="a3">A3</option>
                                        <option value="a5">A5</option>
                                    </select>
                                    <label data-class="custom_export_type_label"
                                        @class([$this->getClass('custom_export_type_label'), 'ms-2'])>Orient:</label>
                                    <select wire:model="customExportOrientation"
                                        data-class="custom_export_type_select" @class([$this->getClass('custom_export_type_select')])>
                                        <option value="portrait">Portrait</option>
                                        <option value="landscape">Landscape</option>
                                    </select>
                                @endif
                            </div>
                            <div data-class="custom_export_actions" @class([$this->getClass('custom_export_actions')])>
                                <button type="button" data-class="custom_export_cancel"
                                    @class([$this->getClass('custom_export_cancel')]) wire:click="closeCustomExport">Cancel</button>
                                <button type="button" wire:loading.attr="disabled" data-class="custom_export_submit"
                                    @class([$this->getClass('custom_export_submit')]) wire:click="customExport">Export</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
