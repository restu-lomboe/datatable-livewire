<div wire:transition data-class="filter_panel" @class([$table->getClass('filter_panel')])>
    <div data-class="filter_header" @class([$table->getClass('filter_header')])>
        <p data-class="filter_header_title" @class([$table->getClass('filter_header_title')])>View</p>
        <button type="button" wire:click="closeFilter" data-class="filter_close_button" @class([$table->getClass('filter_close_button')])
            title="close">
            <svg data-class="filter_close_button_icon" @class([$table->getClass('filter_close_button_icon')]) xmlns="http://www.w3.org/2000/svg"
                width="24" height="24" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="m12 13.4l-4.9 4.9q-.275.275-.7.275t-.7-.275t-.275-.7t.275-.7l4.9-4.9l-4.9-4.9q-.275-.275-.275-.7t.275-.7t.7-.275t.7.275l4.9 4.9l4.9-4.9q.275-.275.7-.275t.7.275t.275.7t-.275.7L13.4 12l4.9 4.9q.275.275.275.7t-.275.7t-.7.275t-.7-.275z" />
            </svg>
        </button>
    </div>

    <div data-class="filter_content" @class([$table->getClass('filter_content')])>
        <span data-class="filter_label" @class([$table->getClass('filter_label')])>Filter list by: </span>
        <div data-class="filter_list" @class([$table->getClass('filter_list')])>
            <p data-class="filter_hint" @class([$table->getClass('filter_hint')])>
                Text filters accept comma-separated values. Date filters accept an optional start
                and end date. Select filters follow their single or multiple selection setting.
            </p>
            <div data-class="filter_items" @class([$table->getClass('filter_items')])>
                @foreach ($table->filterBy as $index => $filterValue)
                    <div wire:key="filter-row-{{ $index }}" data-class="filter_item"
                        @class([
                            $table->getClass('filter_item'),
                            !$loop->first ? 'lwd-filter_item_has_delete' : '',
                        ])>
                        <div data-class="filter_input_wrapper" @class([$table->getClass('filter_input_wrapper')])>
                            @if ($table->isFilterSelect($index))
                                @php($filterSelectOptions = $table->getFilterSelectOptions($index))
                                @php($selectedFilterOptions = array_filter(
                                    $filterSelectOptions,
                                    fn (array $option): bool => $table->isFilterSelectOptionSelected($index, $option['value']),
                                ))
                                <div data-class="filter_select_control" @class([$table->getClass('filter_select_control')])
                                    x-data="{ open: true }" @click.outside="open = false">
                                    @if ($selectedFilterOptions !== [])
                                        <div data-class="filter_select_selected" @class([$table->getClass('filter_select_selected')])>
                                            @foreach ($selectedFilterOptions as $selectedOption)
                                                <button type="button"
                                                    wire:click="toggleFilterSelectOption({{ $index }}, @js($selectedOption['value']))"
                                                    data-class="filter_select_chip"
                                                    @class([$table->getClass('filter_select_chip')])>
                                                    {{ $selectedOption['label'] }} <span aria-hidden="true">&times;</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div data-class="filter_select_search_wrapper" @class([$table->getClass('filter_select_search_wrapper')])>
                                        <svg data-class="filter_select_search_icon" @class([$table->getClass('filter_select_search_icon')])
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" aria-hidden="true">
                                            <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                            <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                                        </svg>
                                        <input type="search" id="filter-query-{{ $index }}"
                                            name="filter-query-{{ $index }}"
                                            wire:model.live.debounce.300ms="filterOptionSearch.{{ $index }}"
                                            wire:loading.attr="disabled"
                                            wire:target="filterOptionSearch.{{ $index }}"
                                            data-class="filter_select_search" @class([$table->getClass('filter_select_search')])
                                            placeholder="Search options..." aria-label="Search filter options"
                                            @focus="open = true">
                                    </div>
                                    <div x-show="open" x-transition data-class="filter_select_options"
                                        @class([$table->getClass('filter_select_options')]) role="listbox" style="display: none;">
                                        <span wire:loading wire:target="filterOptionSearch.{{ $index }}"
                                            data-class="filter_select_loading" @class([$table->getClass('filter_select_loading')])>Searching
                                            options...</span>
                                        @forelse ($filterSelectOptions as $option)
                                            <button type="button"
                                                wire:click="toggleFilterSelectOption({{ $index }}, @js($option['value']))"
                                                data-class="filter_select_option" @class([
                                                    $table->getClass('filter_select_option'),
                                                    $table->isFilterSelectOptionSelected($index, $option['value'])
                                                        ? 'is-selected'
                                                        : '',
                                                ])
                                                aria-selected="{{ $table->isFilterSelectOptionSelected($index, $option['value']) ? 'true' : 'false' }}"
                                                role="option">
                                                <span>{{ $option['label'] }}</span>
                                                @if ($table->isFilterSelectOptionSelected($index, $option['value']))
                                                    <span aria-hidden="true">&check;</span>
                                                @endif
                                            </button>
                                        @empty
                                            <span data-class="filter_select_empty" @class([$table->getClass('filter_select_empty')])>No
                                                options found.</span>
                                        @endforelse
                                    </div>
                                </div>
                            @elseif ($table->isDateFilterColumn($index))
                                <div data-class="filter_date_range" @class([$table->getClass('filter_date_range')])>
                                    <div data-class="filter_date_heading" @class([$table->getClass('filter_date_heading')])>
                                        <span data-class="filter_date_heading_icon"
                                            @class([$table->getClass('filter_date_heading_icon')]) aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                            </svg>
                                        </span>
                                        <span data-class="filter_date_heading_copy"
                                            @class([$table->getClass('filter_date_heading_copy')])>
                                            <span data-class="filter_date_title"
                                                @class([$table->getClass('filter_date_title')])>Date range</span>
                                            <span data-class="filter_date_description"
                                                @class([$table->getClass('filter_date_description')])>Choose one or both dates</span>
                                        </span>
                                    </div>
                                    <div data-class="filter_date_fields" @class([$table->getClass('filter_date_fields')])>
                                        <div data-class="filter_date_boundary" @class([$table->getClass('filter_date_boundary')])>
                                            <label for="filter-date-start-{{ $index }}"
                                                data-class="filter_date_label" @class([$table->getClass('filter_date_label')])>From</label>
                                            <input type="date" id="filter-date-start-{{ $index }}"
                                                name="filter-date-start-{{ $index }}"
                                                wire:model="filterDateRanges.{{ $index }}.start"
                                                wire:keydown.enter.prevent="filterData"
                                                aria-invalid="{{ $errors->has('filterDateRanges.' . $index . '.start') ? 'true' : 'false' }}"
                                                @if ($errors->has('filterDateRanges.' . $index . '.start')) aria-describedby="filter-date-start-error-{{ $index }}" @endif
                                                data-class="filter_date_input" @class([$table->getClass('filter_date_input')])>
                                            @error('filterDateRanges.' . $index . '.start')
                                                <p id="filter-date-start-error-{{ $index }}" class="lwd-error-message">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <span data-class="filter_date_separator"
                                            @class([$table->getClass('filter_date_separator')]) aria-hidden="true">to</span>
                                        <div data-class="filter_date_boundary" @class([$table->getClass('filter_date_boundary')])>
                                            <label for="filter-date-end-{{ $index }}"
                                                data-class="filter_date_label" @class([$table->getClass('filter_date_label')])>To</label>
                                            <input type="date" id="filter-date-end-{{ $index }}"
                                                name="filter-date-end-{{ $index }}"
                                                wire:model="filterDateRanges.{{ $index }}.end"
                                                wire:keydown.enter.prevent="filterData"
                                                aria-invalid="{{ $errors->has('filterDateRanges.' . $index . '.end') ? 'true' : 'false' }}"
                                                @if ($errors->has('filterDateRanges.' . $index . '.end')) aria-describedby="filter-date-end-error-{{ $index }}" @endif
                                                data-class="filter_date_input" @class([$table->getClass('filter_date_input')])>
                                            @error('filterDateRanges.' . $index . '.end')
                                                <p id="filter-date-end-error-{{ $index }}" class="lwd-error-message">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @else
                                <input type="text" id="filter-query-{{ $index }}"
                                    name="filter-query-{{ $index }}" wire:model="query.{{ $index }}"
                                    wire:keydown.enter.prevent="filterData" data-class="filter_input"
                                    @class([$table->getClass('filter_input')]) placeholder="Search... (comma separated)">
                            @endif
                            <div data-class="filter_select_wrapper" @class([$table->getClass('filter_select_wrapper')])>
                                <label for="filter-column-{{ $index }}" data-class="filter_select_label"
                                    @class([$table->getClass('filter_select_label')])>Column</label>
                                <select wire:model.live="filterBy.{{ $index }}"
                                    id="filter-column-{{ $index }}" name="filter-column-{{ $index }}"
                                    data-class="filter_select" @class([$table->getClass('filter_select')])>
                                    <option disabled value="">Choose</option>
                                    @foreach ($table->filterByColumn as $colKey => $colLabel)
                                        <option wire:key="filter-column-{{ $index }}-{{ $colKey }}"
                                            value="{{ $colKey }}">{{ $colLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @if (!$loop->first)
                            <div data-class="filter_delete_button_wrapper" @class([$table->getClass('filter_delete_button_wrapper')])>
                                <button type="button" wire:click="deleteFilter({{ $loop->index }})"
                                    data-class="filter_delete_button" @class([$table->getClass('filter_delete_button')]) title="close">
                                    <svg data-class="filter_delete_button_icon" @class([$table->getClass('filter_delete_button_icon')])
                                        xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 20 20">
                                        <path fill="currentColor"
                                            d="m12 13.4l-4.9 4.9q-.275.275-.7.275t-.7-.275t-.275-.7t.275-.7l4.9-4.9l-4.9-4.9q-.275-.275-.275-.7t.275-.7t.7-.275t.7.275l4.9 4.9l4.9-4.9q.275-.275.7-.275t.7.275t.275.7t-.275.7L13.4 12l4.9 4.9q.275.275.275.7t-.275.7t-.7.275t-.7-.275z" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                    @error('filterBy.' . $index)
                        <p class="lwd-error-message">{{ $message }}</p>
                    @enderror
                    @error('query.' . $index)
                        <p class="lwd-error-message">{{ $message }}</p>
                    @enderror
                @endforeach
            </div>
        </div>
        <div data-class="filter_actions" @class([$table->getClass('filter_actions')])>
            <button type="button" wire:click="addFilter" wire:loading.attr="disabled" data-class="filter_add_button"
                @class([$table->getClass('filter_add_button')]) {{ $table->disabledAddFilterButton ? 'disabled' : '' }}>
                <svg data-class="filter_add_button_icon" @class([$table->getClass('filter_add_button_icon')])
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M11 13H5v-2h6V5h2v6h6v2h-6v6h-2z" />
                </svg>
                <span wire:loading.remove wire:target="addFilter">Filter..</span>
                <span wire:loading wire:target="addFilter">Loading..</span>
            </button>
            <button type="button" wire:click="resetFilter" data-class="filter_reset_button"
                @class([$table->getClass('filter_reset_button')])>
                <svg data-class="filter_reset_button_icon" @class([$table->getClass('filter_reset_button_icon')])
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M12 16c1.671 0 3-1.331 3-3s-1.329-3-3-3s-3 1.331-3 3s1.329 3 3 3" />
                    <path fill="currentColor"
                        d="M20.817 11.186a8.9 8.9 0 0 0-1.355-3.219a9 9 0 0 0-2.43-2.43a9 9 0 0 0-3.219-1.355a9 9 0 0 0-1.838-.18V2L8 5l3.975 3V6.002c.484-.002.968.044 1.435.14a7 7 0 0 1 2.502 1.053a7 7 0 0 1 1.892 1.892A6.97 6.97 0 0 1 19 13a7 7 0 0 1-.55 2.725a7 7 0 0 1-.644 1.188a7 7 0 0 1-.858 1.039a7.03 7.03 0 0 1-3.536 1.907a7.1 7.1 0 0 1-2.822 0a7 7 0 0 1-2.503-1.054a7 7 0 0 1-1.89-1.89A7 7 0 0 1 5 13H3a9 9 0 0 0 1.539 5.034a9.1 9.1 0 0 0 2.428 2.428A8.95 8.95 0 0 0 12 22a9 9 0 0 0 1.814-.183a9 9 0 0 0 3.218-1.355a9 9 0 0 0 1.331-1.099a9 9 0 0 0 1.1-1.332A8.95 8.95 0 0 0 21 13a9 9 0 0 0-.183-1.814" />
                </svg>
                Reset
            </button>
            <button type="button" wire:click="filterData" data-class="filter_apply_button"
                @class([$table->getClass('filter_apply_button')])>
                <svg data-class="filter_apply_button_icon" @class([$table->getClass('filter_apply_button_icon')])
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M6.532 4.75h6.936c.457 0 .854 0 1.165.03c.307.028.685.095.993.348c.397.326.621.814.624 1.322c.002.39-.172.726-.34.992c-.168.27-.411.59-.695.964l-.031.04l-.01.013l-2.555 3.369c-.252.332-.315.42-.359.51a1.2 1.2 0 0 0-.099.297c-.02.1-.023.212-.023.634v4.243c0 .208 0 .412-.014.578c-.015.164-.052.427-.224.663c-.21.287-.537.473-.9.495c-.302.019-.547-.103-.69-.183c-.144-.08-.309-.195-.476-.31l-.989-.683l-.048-.033c-.191-.131-.403-.276-.562-.477a1.7 1.7 0 0 1-.303-.585c-.071-.244-.07-.5-.07-.738v-2.97c0-.422-.004-.534-.023-.634a1.2 1.2 0 0 0-.1-.297c-.043-.09-.106-.178-.358-.51L4.825 8.459l-.01-.012l-.03-.04c-.284-.375-.527-.695-.696-.965c-.167-.266-.34-.602-.339-.992a1.72 1.72 0 0 1 .624-1.322c.308-.253.686-.32.993-.349c.311-.029.707-.029 1.165-.029m.397 4l1.647 2.17l.035.047c.201.264.361.475.478.715q.154.317.222.665c.051.261.05.527.05.864v2.968c0 .158.001.247.005.314l.006.062a.2.2 0 0 0 .036.073l.041.034c.05.04.12.088.248.176l.941.65V13.21c0-.337 0-.603.051-.864q.068-.347.222-.665c.117-.24.277-.45.478-.715l.035-.046l1.646-2.17zm7.28-1.5c.195-.26.334-.45.43-.604c.08-.126.104-.188.11-.207a.22.22 0 0 0-.057-.134a1 1 0 0 0-.2-.032c-.232-.022-.556-.023-1.06-.023H6.568c-.504 0-.828 0-1.06.023a1 1 0 0 0-.2.032a.22.22 0 0 0-.057.134c.006.019.03.081.11.207c.096.155.235.344.43.604zm1.541 3.25a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 0 1.5h-3a.75.75 0 0 1-.75-.75m-1.5 2.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5H15a.75.75 0 0 1-.75-.75m-.5 2.5a.75.75 0 0 1 .75-.75h5a.75.75 0 0 1 0 1.5h-5a.75.75 0 0 1-.75-.75m0 2.5a.75.75 0 0 1 .75-.75H17a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75" />
                </svg>
                Filter
            </button>
        </div>
    </div>
</div>
