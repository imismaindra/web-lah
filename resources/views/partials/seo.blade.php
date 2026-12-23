@php
    $title = $title ?? config('app.name', 'Look at History');
    $defaultDescription = 'Blog sejarah dunia ringkas & terpercaya. Temukan artikel peradaban kuno, perang dunia, tokoh sejarah, dan peristiwa penting masa lalu.';
    $description = \App\Support\Seo::description($description ?? null, $defaultDescription, 0, 155);
    $image = $image ?? asset('logo_LAH.jpg');
    $noindex = $noindex ?? false;
    $isPreview = $isPreview ?? false;

    // Prefer canonical URL explicitly supplied by the page (e.g. article permalink).
    // For paginated listing pages, keep only the page parameter; discard tracking/filter queries.
    $baseCanonicalUrl = rtrim(config('app.url'), '/') . '/' . ltrim(request()->path(), '/');
    if ($baseCanonicalUrl === rtrim(config('app.url'), '/') . '/') {
        $baseCanonicalUrl = rtrim(config('app.url'), '/');
    }

    $pageNumber = request()->query('page');
    $isValidPageNumber = is_scalar($pageNumber)
        && ctype_digit((string) $pageNumber)
        && (int) $pageNumber > 1;
    $hasListingFilters = request()->hasAny(['kategori', 'era', 'topik', 'urut']);

    if (! isset($url) && $isValidPageNumber && ! $hasListingFilters) {
        $baseCanonicalUrl .= '?page=' . (int) $pageNumber;
    }

    $canonicalUrl = $url ?? $baseCanonicalUrl;

    // Taxonomy listing pages pass an explicit base URL; retain pagination
    // so each page has a self-referencing canonical URL.
    if (isset($url) && $isValidPageNumber && ! $hasListingFilters) {
        $canonicalUrl .= (str_contains($canonicalUrl, '?') ? '&' : '?') . 'page=' . (int) $pageNumber;
    }
    $url = $canonicalUrl;

    $type = $type ?? 'website';
    $publishedTime = $publishedTime ?? null;
    $modifiedTime = $modifiedTime ?? null;
    $author = $author ?? config('app.name', 'Look at History');
    $section = $section ?? null;
    $tags = $tags ?? [];
    $schema = $schema ?? null;
    $schemas = $schemas ?? ($schema ? [$schema] : []);
    $keywords = $keywords ?? ($tags ? implode(', ', $tags) : null);
    $isHomepage = $isHomepage ?? false;
@endphp

<meta name="robots" content="{{ $noindex ? 'noindex, follow' : 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1' }}">

<meta name="description" content="{{ $description }}">
@if ($keywords)
<meta name="keywords" content="{{ $keywords }}">
@endif

<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
@if (!empty($imageWidth))
<meta property="og:image:width" content="{{ $imageWidth }}">
@endif
@if (!empty($imageHeight))
<meta property="og:image:height" content="{{ $imageHeight }}">
@endif
<meta property="og:url" content="{{ $url }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="{{ config('app.name', 'Look at History') }}">
<meta property="og:locale" content="id_ID">

@if ($publishedTime)
<meta property="article:published_time" content="{{ $publishedTime }}">
@endif

@if ($modifiedTime)
<meta property="article:modified_time" content="{{ $modifiedTime }}">
@endif

@if ($type === 'article')
<meta property="article:author" content="{{ $author }}">
@endif

@if ($section)
<meta property="article:section" content="{{ $section }}">
@endif

@foreach ($tags as $tag)
<meta property="article:tag" content="{{ $tag }}">
@endforeach

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">

<link rel="canonical" href="{{ $canonicalUrl }}">
<link rel="alternate" type="application/rss+xml" title="{{ config('app.name', 'Look at History') }} RSS" href="{{ route('feed') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">

@if (! $isPreview && config('services.google_analytics.measurement_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ rawurlencode(config('services.google_analytics.measurement_id')) }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', @json(config('services.google_analytics.measurement_id')));

    window.trackGa4Event = function (eventName, parameters = {}) {
        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, parameters);
        }
    };

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const trigger = event.target.closest('[data-ga4-event]');
        if (!trigger) return;

        const parameters = {};
        if (trigger.dataset.ga4Method) parameters.method = trigger.dataset.ga4Method;
        if (trigger.dataset.ga4ContentType) parameters.content_type = trigger.dataset.ga4ContentType;
        if (trigger.dataset.ga4ItemId) parameters.item_id = trigger.dataset.ga4ItemId;

        window.trackGa4Event(trigger.dataset.ga4Event, parameters);
    });

    document.addEventListener('submit', (event) => {
        if (!(event.target instanceof HTMLFormElement)) return;

        const form = event.target;
        if (!form.matches('[data-ga4-search]')) return;

        const formData = new FormData(form);
        const searchTerm = String(formData.get('q') ?? '').trim();

        if (!searchTerm) return;

        // Wait for GA4 to dispatch the event before allowing the GET navigation.
        // The timeout fallback keeps search usable when analytics is blocked or unavailable.
        event.preventDefault();

        let navigationStarted = false;
        const continueSearch = () => {
            if (navigationStarted) return;
            navigationStarted = true;
            HTMLFormElement.prototype.submit.call(form);
        };

        if (typeof window.gtag !== 'function') {
            continueSearch();
            return;
        }

        window.gtag('event', 'search', {
            search_term: searchTerm,
            event_callback: continueSearch,
            event_timeout: 800
        });

        window.setTimeout(continueSearch, 1000);
    });
</script>
@endif

@foreach ($schemas as $s)
@if ($s)
<script type="application/ld+json">{!! json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endif
@endforeach

@php
    $appBaseUrl = rtrim(config('app.url'), '/');
    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => $appBaseUrl . '#organization',
        'name' => config('app.name', 'Look at History'),
        'url' => $appBaseUrl,
        'description' => 'Media sejarah yang menjelaskan mengapa peristiwa masa lalu masih relevan dengan dunia sekarang.',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('logo_LAH.jpg'),
        ],
        'sameAs' => [
            'https://www.instagram.com/lookathistory/',
        ],
    ];

    $websiteSchema = $isHomepage ? [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => config('app.name', 'Look at History'),
        'url' => $appBaseUrl,
        'description' => $description,
        'inLanguage' => 'id',
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => $appBaseUrl . '/cari?q={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ],
        'publisher' => [
            '@id' => $appBaseUrl . '#organization',
        ],
    ] : null;
@endphp

<script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

@if ($websiteSchema)
<script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endif