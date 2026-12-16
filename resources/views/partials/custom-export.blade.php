<div wire:transition data-class="modal_backdrop" @class([$table->getClass('modal_backdrop')])
    wire:click.self="closeCustomExport">
    <div data-class="custom_export_modal" @class([$table->getClass('custom_export_modal')])>
        <div data-class="custom_export_header" @class([$table->getClass('custom_export_header')])>
            <div class="lwd-date_filter_heading">
                <div class="lwd-date_filter_heading_icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 16V4m0 0 4 4m-4-4L8 8" />
                        <path d="M5 13v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5" />
                    </svg>
                </div>
                <div class="lwd-date_filter_heading_copy">
                    <h3 data-class="custom_export_title"
                        @class([$table->getClass('custom_export_title'), 'lwd-date_filter_title'])>Custom Export</h3>
                    <p class="lwd-date_filter_description">Choose the columns and format for your export.</p>
                </div>
            </div>
            <button type="button" wire:click="closeCustomExport" aria-label="Close custom export"
                data-class="custom_export_close"
                @class([$table->getClass('custom_export_close'), 'lwd-date_filter_close'])>
                <svg class="lwd-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="m12 13.4l-4.9 4.9q-.275.275-.7.275t-.7-.275t-.275-.7t.275-.7l4.9-4.9l-4.9-4.9q-.275-.275-.275-.7t.275-.7t.7-.275t.7.275l4.9 4.9l4.9-4.9q.275-.275.7-.275t.7.275t.275.7t-.275.7L13.4 12l4.9 4.9q.275.275.275.7t-.275.7t-.7.275t-.7-.275z" />
                </svg>
            </button>
        </div>

        <div data-class="custom_export_body" @class([$table->getClass('custom_export_body')])>
            <div class="lwd-custom_export_toolbar">
                <span class="lwd-custom_export_selection_count">
                    {{ count($table->customExportColumns) }} of {{ count($table->exportColumns) }} columns selected
                </span>
                <div data-class="custom_export_select_all" @class([$table->getClass('custom_export_select_all')])>
                    <button type="button" wire:click="selectAllExportColumns"
                        data-class="custom_export_select_all_btn"
                        @class([$table->getClass('custom_export_select_all_btn')])>
                        Select all
                    </button>
                    <button type="button" wire:click="deselectAllExportColumns"
                        data-class="custom_export_deselect_all_btn"
                        @class([$table->getClass('custom_export_deselect_all_btn')])>
                        Clear
                    </button>
                </div>
            </div>

            <div data-class="custom_export_columns" @class([$table->getClass('custom_export_columns')])>
                @php $grouped = []; @endphp
                @foreach ($table->exportColumns as $key => $label)
                    @php
                        $group = str_contains($key, '.') ? \Illuminate\Support\Str::before($key, '.') : 'Main Table';
                        $grouped[$group][] = ['key' => $key, 'label' => $label];
                    @endphp
                @endforeach

                @foreach ($grouped as $group => $cols)
                    <div wire:key="custom-export-group-{{ $loop->index }}"
                        data-class="custom_export_group" @class([$table->getClass('custom_export_group')])>
                        <p data-class="custom_export_group_title"
                            @class([$table->getClass('custom_export_group_title')])>
                            {{ \Illuminate\Support\Str::headline($group) }}
                        </p>
                        <div data-class="custom_export_group_columns"
                            @class([$table->getClass('custom_export_group_columns')])>
                            @foreach ($cols as $col)
                                <label wire:key="custom-export-column-{{ $col['key'] }}"
                                    data-class="custom_export_label"
                                    @class([$table->getClass('custom_export_label')])>
                                    <input type="checkbox"
                                        wire:click="toggleCustomExportColumn('{{ $col['key'] }}')"
                                        {{ in_array($col['key'], $table->customExportColumns) ? 'checked' : '' }}
                                        data-class="custom_export_checkbox"
                                        @class([$table->getClass('custom_export_checkbox')])>
                                    <span>{{ $col['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div data-class="custom_export_footer" @class([$table->getClass('custom_export_footer')])>
            <div data-class="custom_export_type_wrapper" @class([$table->getClass('custom_export_type_wrapper')])>
                <label class="lwd-custom_export_option">
                    <span data-class="custom_export_type_label"
                        @class([$table->getClass('custom_export_type_label')])>Format</span>
                    <select wire:model.live="customExportType" name="custom_export_type"
                        data-class="custom_export_type_select"
                        @class([$table->getClass('custom_export_type_select')])>
                        <option value="excel">Excel</option>
                        <option value="pdf">PDF</option>
                    </select>
                </label>
                @if ($table->customExportType === 'pdf')
                    <label class="lwd-custom_export_option">
                        <span data-class="custom_export_type_label"
                            @class([$table->getClass('custom_export_type_label')])>Paper size</span>
                        <select wire:model="customExportPaperSize" name="custom_export_paper_size"
                            data-class="custom_export_type_select"
                            @class([$table->getClass('custom_export_type_select')])>
                            <option value="a4">A4</option>
                            <option value="letter">Letter</option>
                            <option value="legal">Legal</option>
                            <option value="a3">A3</option>
                            <option value="a5">A5</option>
                        </select>
                    </label>
                    <label class="lwd-custom_export_option">
                        <span data-class="custom_export_type_label"
                            @class([$table->getClass('custom_export_type_label')])>Orientation</span>
                        <select wire:model="customExportOrientation" name="custom_export_orientation"
                            data-class="custom_export_type_select"
                            @class([$table->getClass('custom_export_type_select')])>
                            <option value="portrait">Portrait</option>
                            <option value="landscape">Landscape</option>
                        </select>
                    </label>
                @endif
            </div>
            <div data-class="custom_export_actions" @class([$table->getClass('custom_export_actions')])>
                <button type="button" wire:click="closeCustomExport" data-class="custom_export_cancel"
                    @class([$table->getClass('custom_export_cancel')])>Cancel</button>
                <button type="button" wire:click="customExport" wire:loading.attr="disabled"
                    data-class="custom_export_submit"
                    @class([$table->getClass('custom_export_submit')])>Export</button>
            </div>
        </div>
    </div>
</div>
