{{--
    Press: one row per magazine feature, the clipping beside a short account of what was printed
    (sides alternate). Items with a PDF open as a page-turning
    flipbook (resources/js/modules/flipbook.js: PDF.js renders the pages, StPageFlip turns them);
    the others open the clipping enlarged. Without JavaScript the card links straight to the PDF/image.
--}}
@php
    $viewer = $page['viewer'];
@endphp

<x-layouts.site :title="$page['seo']['title']" :description="$page['seo']['description']" :preloader="false">
    <x-common.page-hero
        tone="dark"
        align="center"
        :kicker="$page['hero']['kicker']"
        :title="$page['hero']['title']"
        :intro="$page['hero']['intro']"
        :breadcrumbs="[[$page['hero']['kicker'], url()->current()]]"
    />

    <section class="bg-onyx pb-[clamp(68px,8vw,108px)] text-on-dark" data-flipbook>
        {{-- One row per feature: the clipping on one side, the story on the other; sides alternate. --}}
        <x-common.section-container as="ul" class="press-list border-t border-line pt-[clamp(56px,7vw,90px)]" role="list">
            @foreach ($page['items'] as $item)
                @php
                    $pdf = $item['pdf'] ?? null;
                    $label = $item['publication'].(! empty($item['date']) ? ', '.$item['date'] : '');
                    $action = $pdf ? $viewer['read'] : $viewer['view'];
                    $trigger = [
                        'href' => asset($pdf ?? $item['image']),
                        'data-flipbook-open' => true,
                        'data-title' => $item['publication'],
                        'data-date' => $item['date'] ?? '',
                        'aria-haspopup' => 'dialog',
                    ] + ($pdf ? ['data-pdf' => asset($pdf)] : ['data-image' => asset($item['image'])]);
                @endphp
                <li @class(['press-row', 'press-row-reverse' => $loop->odd === false])>
                    <x-common.reveal class="press-row-media">
                        <a {{ new \Illuminate\View\ComponentAttributeBag($trigger) }} class="press-card group" aria-label="{{ $action.': '.$label }}">
                            <div class="press-media">
                                <x-common.cork-image :src="$item['image']" :alt="$item['headline'].', '.$label" variant="dark" class="size-full" sizes="(min-width: 900px) 50vw, 100vw" />
                                <span class="press-open" aria-hidden="true">
                                    @if ($pdf)
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5Zm0 0v13" /></svg>
                                    @else
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><circle cx="11" cy="11" r="6.5" /><path d="M16 16l4.5 4.5M11 8v6M8 11h6" /></svg>
                                    @endif
                                    <span>{{ $action }}</span>
                                </span>
                            </div>
                        </a>
                    </x-common.reveal>

                    <x-common.reveal :delay="0.12" class="press-row-copy">
                        <p class="press-meta">
                            <span>{{ $item['publication'] }}</span>
                            @if (! empty($item['date']))
                                <i aria-hidden="true"></i><span>{{ $item['date'] }}</span>
                            @endif
                            @if (! empty($item['issue']))
                                <i aria-hidden="true"></i><span>{{ $item['issue'] }}</span>
                            @endif
                        </p>
                        <h2 class="press-headline">{{ $item['headline'] }}</h2>
                        <p class="press-text">{{ $item['text'] }}</p>
                        <a {{ new \Illuminate\View\ComponentAttributeBag($trigger) }} class="text-link mt-8 text-on-dark" aria-label="{{ $action.': '.$label }}">{{ $action }}</a>
                    </x-common.reveal>
                </li>
            @endforeach
        </x-common.section-container>

        <dialog class="flipbook" aria-labelledby="flipbook-title" data-flipbook-dialog
            data-label-loading="{{ $viewer['loading'] }}" data-label-error="{{ $viewer['error'] }}" data-label-pages="{{ $viewer['pages'] }}">
            <div class="flipbook-bar">
                <div class="min-w-0">
                    <p id="flipbook-title" class="flipbook-title" data-flipbook-title></p>
                    <p class="caps text-gold" data-flipbook-date></p>
                </div>
                <p class="flipbook-counter" aria-live="polite" data-flipbook-counter></p>
                <div class="flipbook-actions">
                    <a href="#" class="flipbook-icon" download data-flipbook-download aria-label="{{ $viewer['download'] }}" title="{{ $viewer['download'] }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M12 4v11M7 10.5l5 5 5-5M5 19.5h14" /></svg>
                    </a>
                    <button type="button" class="flipbook-icon" data-flipbook-fullscreen aria-label="{{ $viewer['fullscreen'] }}" title="{{ $viewer['fullscreen'] }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" /></svg>
                    </button>
                    <button type="button" class="flipbook-icon" data-flipbook-close aria-label="{{ $viewer['close'] }}" title="{{ $viewer['close'] }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
                    </button>
                </div>
            </div>

            <div class="flipbook-stage" data-flipbook-stage>
                <button type="button" class="flipbook-nav flipbook-prev" data-flipbook-prev aria-label="{{ $viewer['previous'] }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
                </button>
                <div class="flipbook-book-wrap" data-flipbook-wrap></div>
                <img class="flipbook-image" alt="" data-flipbook-image hidden>
                <div class="flipbook-loading" data-flipbook-loading hidden>
                    <span class="flipbook-spinner" aria-hidden="true"></span>
                    <span data-flipbook-status></span>
                </div>
                <button type="button" class="flipbook-nav flipbook-next" data-flipbook-next aria-label="{{ $viewer['next'] }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </button>
            </div>

            <p class="flipbook-hint" data-flipbook-hint>{{ $viewer['hint'] }}</p>
        </dialog>
    </section>

    <x-sections.shared.cta-band :content="$page['contact']" />
</x-layouts.site>
