{{--
    layout/structured-data: WebSite + Organization + LocalBusiness JSON-LD built from the shared site
    settings and config('sildel.business') (legal name, VAT, hours, region, logo).
--}}
@props(['site'])

@php
    $root = rtrim(route('home'), '/').'/';
    $contact = $site->contact;
    $business = config('sildel.business', []);
    $logo = asset($business['logo'] ?? 'icon-192.png');
    $hours = array_map(fn ($slot) => [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => array_map(fn ($day) => 'https://schema.org/'.$day, $slot['days']),
        'opens' => $slot['opens'],
        'closes' => $slot['closes'],
    ], $business['hours'] ?? []);
    $contactPoint = [
        '@type' => 'ContactPoint',
        'contactType' => 'customer service',
        'telephone' => $contact->phone,
        'email' => $contact->email,
        'availableLanguage' => $business['languages'] ?? ['English'],
    ];

    $graph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => $root.'#website',
                'name' => $site->name,
                'url' => $root,
                'inLanguage' => app()->getLocale() === 'pt' ? 'pt-PT' : 'en',
                'publisher' => ['@id' => $root.'#organization'],
            ],
            [
                '@type' => 'Organization',
                '@id' => $root.'#organization',
                'name' => $site->name,
                'legalName' => $business['legal_name'] ?? $site->name,
                'vatID' => $business['vat_id'] ?? null,
                'slogan' => $site->tagline,
                'url' => $root,
                'logo' => ['@type' => 'ImageObject', 'url' => $logo],
                'email' => $contact->email,
                'telephone' => $contact->phone,
                'contactPoint' => $contactPoint,
                'areaServed' => 'Worldwide',
                'sameAs' => array_map(fn ($social) => $social->url, $site->socials),
            ],
            [
                '@type' => ['LocalBusiness', 'Store'],
                '@id' => $root.'#atelier',
                'name' => $site->name,
                'description' => $site->seo['description'],
                'url' => $root,
                'image' => $site->ogImage,
                'logo' => $logo,
                'email' => $contact->email,
                'telephone' => $contact->phone,
                'priceRange' => $business['price_range'] ?? null,
                'currenciesAccepted' => 'EUR',
                'areaServed' => 'Worldwide',
                'hasMap' => $contact->mapUrl(),
                'openingHoursSpecification' => $hours,
                'contactPoint' => $contactPoint,
                'parentOrganization' => ['@id' => $root.'#organization'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $contact->street,
                    'postalCode' => $contact->postalCode,
                    'addressLocality' => $contact->locality,
                    'addressRegion' => $business['region'] ?? null,
                    'addressCountry' => $contact->countryCode,
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $contact->latitude,
                    'longitude' => $contact->longitude,
                ],
                'sameAs' => array_map(fn ($social) => $social->url, $site->socials),
            ],
        ],
    ];
@endphp

@php
    // Drop empty values so the markup never carries "null" fields.
    $clean = function ($value) use (&$clean) {
        if (! is_array($value)) {
            return $value;
        }
        $value = array_map($clean, $value);

        return array_is_list($value) ? $value : array_filter($value, fn ($v) => $v !== null && $v !== []);
    };
    $graph = $clean($graph);
@endphp
<script type="application/ld+json">{!! json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
