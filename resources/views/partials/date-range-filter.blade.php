<div wire:transition data-class="modal_backdrop" @class([$table->getClass('modal_backdrop')])
    wire:click.self="closeDateFilterPanel">
    <div data-class="date_filter_modal" @class([$table->getClass('date_filter_modal')])>
        <div data-class="date_filter_header" @class([$table->getClass('date_filter_header')])>
            <div data-class="date_filter_heading" @class([$table->getClass('date_filter_heading')])>
                <span class="lwd-date_filter_heading_icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 11h18" />
                    </svg>
                </span>
                <div class="lwd-date_filter_heading_copy">
                    <h3 data-class="date_filter_title" @class([$table->getClass('date_filter_title')])>Date Range Filter</h3>
                    <p class="lwd-date_filter_description">Choose a date column and range to narrow the results.</p>
                </div>
            </div>
            <button type="button" wire:click="closeDateFilterPanel"
                data-class="date_filter_close" @class([$table->getClass('date_filter_close')])>
                <svg class="lwd-icon" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="m12 13.4l-4.9 4.9q-.275.275-.7.275t-.7-.275t-.275-.7t.275-.7l4.9-4.9l-4.9-4.9q-.275-.275-.275-.7t.275-.7t.7-.275t.7.275l4.9 4.9l4.9-4.9q.275-.275.7-.275t.7.275t.275.7t-.275.7L13.4 12l4.9 4.9q.275.275.275.7t-.275.7t-.7.275t-.7-.275z" />
                </svg>
            </button>
        </div>
        <div data-class="date_filter_body" @class([$table->getClass('date_filter_body')])>
            <div>
                <label data-class="date_filter_column_label"
                    @class([$table->getClass('date_filter_column_label')])>Column</label>
                <select wire:model.live="dateFilterColumn" data-class="date_filter_column_select"
                    @class([$table->getClass('date_filter_column_select')])>
                    <option value="">Choose column...</option>
                    @foreach ($table->dateFilterableColumns as $key => $label)
                        <option wire:key="date-filter-column-{{ $key }}" value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if ($table->dateFilterColumn)
                <div data-class="date_filter_date_row" @class([$table->getClass('date_filter_date_row')])>
                    <div data-class="date_filter_date_group" @class([$table->getClass('date_filter_date_group')])>
                        <label data-class="date_filter_column_label"
                            @class([$table->getClass('date_filter_column_label')])>Start</label>
                        <input type="date" wire:model.live.debounce.300ms="dateFilterStart"
                            data-class="date_filter_date_input" @class([$table->getClass('date_filter_date_input')])>
                    </div>
                    <span data-class="date_filter_date_separator"
                        @class([$table->getClass('date_filter_date_separator')]) aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </span>
                    <div data-class="date_filter_date_group" @class([$table->getClass('date_filter_date_group')])>
                        <label data-class="date_filter_column_label"
                            @class([$table->getClass('date_filter_column_label')])>End</label>
                        <input type="date" wire:model.live.debounce.300ms="dateFilterEnd"
                            data-class="date_filter_date_input" @class([$table->getClass('date_filter_date_input')])>
                        @error('dateFilterEnd')
                            <p class="lwd-error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            @endif
        </div>
        <div data-class="date_filter_footer" @class([$table->getClass('date_filter_footer')])>
            <button type="button" wire:loading.attr="disabled" wire:click="resetDateFilter"
                data-class="date_filter_reset" @class([$table->getClass('date_filter_reset')])>Reset</button>
            <button type="button" wire:loading.attr="disabled" wire:click="applyDateFilter"
                data-class="date_filter_apply" @class([$table->getClass('date_filter_apply')])>Apply</button>
        </div>
    </div>
</div>
