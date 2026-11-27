{{--
    sections/treasures/gallery: full-bleed product stage at the top of the product page.
    Up to three photographs side by side, edge to edge (two on tablets, one on phones); the rest
    are reached by swiping or with the thumbnails in the bottom-left corner
    (resources/js/modules/gallery.js scrolls the strip and keeps the active thumbnail in step).
    Five to eight photographs (fewer only when a piece has fewer): the client's black studio shots
    first, then usually a single white one. The photographs are shown exactly as they were taken: each panel
    takes the colour of its own photo's background (white shots on white, black ones on black),
    nothing is tinted. No text sits over the photographs.
    Without JavaScript the strip still scrolls and every thumbnail links to its photo.

    product: App\Data\Product      labels: gallery, view_photo
--}}
@props(['product', 'labels' => []])

@php
    /** @var \App\Data\Product $product */
    $photos = collect($product->gallery ?: [['src' => $product->image, 'thumb' => $product->image]]);

    // The client prefers the pieces on black. The black photos come from her own studio shoot
    // (treasures-black/{slug}/, built by scripts/optimize-treasures-black.mjs); a piece without that
    // shoot falls back to the black cut-out photo (products/{slug}.webp).
    $studio = collect(glob(public_path('images/sildel/treasures-black/'.$product->slug.'/[0-9][0-9].webp')) ?: [])
        ->sort()
        ->map(fn ($file) => [
            'src' => 'images/sildel/treasures-black/'.$product->slug.'/'.basename($file),
            'thumb' => 'images/sildel/treasures-black/'.$product->slug.'/t'.basename($file),
        ]);

    if ($studio->isEmpty() && $product->darkImage) {
        $photos->prepend(['src' => $product->darkImage, 'thumb' => $product->darkImage]);
    }

    $photos = $studio->concat($photos)
        ->map(fn ($photo) => $photo + ['bg' => \App\Support\PublicImage::edgeColor((string) $photo['src']) ?? '#ffffff']);
    [$black, $white] = $photos->partition(fn ($photo) => hexdec(substr($photo['bg'], 1, 2)) < 60);

    // The gallery's own black photos come from the same sources as the studio set, so with a studio
    // set they would only repeat it.
    if ($studio->isNotEmpty()) {
        $black = $black->filter(fn ($photo) => str_contains($photo['src'], '/treasures-black/'));
    }

    // Five to eight photographs: up to seven black ones first, then a single white one; more white
    // ones only when there are too few black photos to make up five.
    // White photo 01 is usually the same shot as the black cut-out, so it is skipped when others remain.
    $black = $black->take(7);
    if ($studio->isEmpty() && $product->darkImage && $white->count() > 2) {
        $white = $white->slice(1);
    }

    $photos = $black->concat($white->take(max(1, 5 - $black->count())))->take(8)->values();
    $count = $photos->count();
@endphp

<div {{ $attributes->class('pstage') }} style="--count: {{ $count }}" data-gallery role="group" aria-label="{{ str_replace(':name', $product->name, $labels['gallery'] ?? 'Photographs of :name') }}">
    <div class="pstage-frame">
        <ul class="pstage-track" role="list" tabindex="0" data-gallery-track>
            @foreach ($photos as $photo)
                <li class="pstage-panel" style="background-color: {{ $photo['bg'] }}" data-gallery-slide>
                    <x-common.cork-image
                        :src="$photo['src']"
                        :alt="$loop->first ? $product->name.', '.$product->subtitle : ''"
                        :eager="$loop->index < 3"
                        :label="$loop->first ? $product->name : null"
                        sizes="(min-width: 1100px) 34vw, (min-width: 700px) 50vw, 100vw"
                        class="pstage-media absolute inset-0"
                    />
                </li>
            @endforeach
        </ul>

        @if ($count > 1)
            <ul class="pstage-thumbs" role="list">
                @foreach ($photos as $photo)
                    <li>
                        <a
                            href="{{ asset($photo['src']) }}"
                            @class(['pstage-thumb', 'is-active' => $loop->first])
                            style="background-color: {{ $photo['bg'] }}"
                            aria-label="{{ str_replace(':number', $loop->iteration, $labels['view_photo'] ?? 'Show photograph :number') }}"
                            @if ($loop->first) aria-current="true" @endif
                            data-gallery-thumb="{{ $loop->index }}"
                        >
                            <img src="{{ asset($photo['thumb']) }}" alt="" width="240" height="300" loading="lazy" decoding="async">
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

</div>
