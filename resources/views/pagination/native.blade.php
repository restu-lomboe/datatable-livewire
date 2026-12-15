@if ($paginator->hasPages())
    <nav class="lwd-pagination" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        @if (method_exists($paginator, 'total'))
            <p class="lwd-pagination_info">
                {{ __('Showing') }}
                <strong>{{ $paginator->firstItem() }}</strong>
                {{ __('to') }}
                <strong>{{ $paginator->lastItem() }}</strong>
                {{ __('of') }}
                <strong>{{ $paginator->total() }}</strong>
                {{ __('results') }}
            </p>
        @endif

        <div class="lwd-pagination_controls">
            @if ($paginator->onFirstPage())
                <span class="lwd-pagination_button is-disabled" aria-disabled="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </span>
            @else
                <button type="button" class="lwd-pagination_button"
                    wire:click="previousPage('{{ $paginator->getPageName() }}')"
                    x-on:click="($el.closest('body') || document.querySelector('body')).scrollIntoView()"
                    wire:loading.attr="disabled" aria-label="{{ __('Previous page') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>
            @endif

            @if (isset($elements))
                <div class="lwd-pagination_pages">
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="lwd-pagination_ellipsis" aria-disabled="true">{{ $element }}</span>
                        @elseif (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="lwd-pagination_button is-current"
                                        aria-current="page">{{ $page }}</span>
                                @else
                                    <button type="button" class="lwd-pagination_button"
                                        wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                        x-on:click="($el.closest('body') || document.querySelector('body')).scrollIntoView()"
                                        aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </button>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($paginator->hasMorePages())
                <button type="button" class="lwd-pagination_button"
                    wire:click="nextPage('{{ $paginator->getPageName() }}')"
                    x-on:click="($el.closest('body') || document.querySelector('body')).scrollIntoView()"
                    wire:loading.attr="disabled" aria-label="{{ __('Next page') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="currentColor" d="M10 6L8.59 7.41L13.17 12l-4.58 4.59L10 18l6-6z" />
                    </svg>
                </button>
            @else
                <span class="lwd-pagination_button is-disabled" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="currentColor" d="M10 6L8.59 7.41L13.17 12l-4.58 4.59L10 18l6-6z" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
