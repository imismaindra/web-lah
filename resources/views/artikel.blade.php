<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        @include('partials.theme-init')
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="google-adsense-account" content="ca-pub-9007848909516103">
        <link rel="dns-prefetch" href="https://pagead2.googlesyndication.com">

        @php $seoTitle = $artikel->meta_title ?: $artikel->judul; @endphp
        <title>{{ \App\Support\Seo::title($seoTitle) }}</title>

        @php
            $articleDescription = \App\Support\Seo::description(
                $artikel->meta_description ?: ($artikel->ringkasan ?: $artikel->konten),
                "Baca artikel sejarah lengkap tentang {$artikel->judul} di Look at History. Pelajari latar belakang, fakta penting, dan dampaknya."
            );
            $articleImage = $artikel->og_image
                ? asset('storage/' . $artikel->og_image)
                : ($artikel->gambar ? asset('storage/' . $artikel->gambar) : asset('logo_LAH.jpg'));
            $articleUrl = route('artikel.show', $artikel);
            $articleAuthor = $artikel->author->penulis->nama ?? $artikel->author->name ?? 'Look at History';

            $canonicalUrl = $artikel->canonical_url ?: $articleUrl;
            $articleKeywords = $artikel->meta_keywords
                ?: ($artikel->topiks?->isNotEmpty() ? $artikel->topiks->pluck('nama')->implode(', ') : $artikel->focus_keyword);
            $modifiedIso = ($artikel->content_updated_at ?? $artikel->updated_at)?->toIso8601String();

            $articleSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $artikel->judul,
                'description' => $articleDescription,
                'image' => $articleImage,
                'url' => $canonicalUrl,
                'datePublished' => ($artikel->published_at ?? $artikel->created_at)?->toIso8601String(),
                'dateModified' => $modifiedIso,
                'author' => array_filter([
                    '@type' => 'Person',
                    '@id' => $artikel->author?->penulis
                        ? route('penulis.show', $artikel->author->penulis) . '#person'
                        : $articleUrl . '#author',
                    'name' => $articleAuthor,
                    'url' => $artikel->author?->penulis
                        ? route('penulis.show', $artikel->author->penulis)
                        : $articleUrl,
                    'description' => $artikel->author?->penulis?->bio,
                ]),
                'publisher' => [
                    '@id' => rtrim(config('app.url'), '/') . '#organization',
                ],
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl,
                ],
                'inLanguage' => 'id',
                'keywords' => $articleKeywords,
            ];

            if ($artikel->kategori) {
                $articleSchema['articleSection'] = $artikel->kategori->nama;
            }

            if (! empty($artikel->references) && is_array($artikel->references)) {
                $articleSchema['citation'] = array_values(array_filter(array_map(function ($r) {
                    return $r['url'] ?? $r['title'] ?? null;
                }, $artikel->references)));
            }

            $faqSchema = null;
            if (!empty($artikel->faq) && is_array($artikel->faq)) {
                $faqSchema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f['question'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
                    ], $artikel->faq),
                ];
            }

            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_values(array_filter([
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'Beranda',
                        'item' => rtrim(config('app.url'), '/'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'Artikel',
                        'item' => route('artikel.index'),
                    ],
                    $artikel->kategori ? [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $artikel->kategori->nama,
                        'item' => route('kategori.show', $artikel->kategori),
                    ] : null,
                    [
                        '@type' => 'ListItem',
                        'position' => $artikel->kategori ? 4 : 3,
                        'name' => $artikel->judul,
                        'item' => $articleUrl,
                    ],
                ])),
            ];
        @endphp

        @include('partials.seo', [
            'title' => $seoTitle,
            'description' => $articleDescription,
            'image' => $articleImage,
            'url' => $canonicalUrl,
            'type' => 'article',
            'publishedTime' => ($artikel->published_at ?? $artikel->created_at)?->toIso8601String(),
            'modifiedTime' => $modifiedIso,
            'author' => $articleAuthor,
            'section' => $artikel->kategori->nama ?? 'Umum',
            'tags' => $artikel->topiks?->pluck('nama')->toArray() ?? [],
            'keywords' => $articleKeywords,
            'schemas' => array_values(array_filter([$articleSchema, $breadcrumbSchema, $faqSchema])),
            'noindex' => ($isPreview ?? false) || (bool) $artikel->noindex,
            'isPreview' => $isPreview ?? false,
        ])

        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

        @if ($artikel->gambar)
            <link rel="preload" as="image" href="{{ asset('storage/' . $artikel->gambar) }}" @if ($artikel->srcset) imagesrcset="{{ $artikel->srcset }}" imagesizes="100vw" @endif fetchpriority="high">
        @endif

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            .article-body {
                overflow-wrap: break-word;
                word-break: break-word;
            }

            .article-body p {
                text-indent: 0;
                margin-bottom: 1.35em;
            }

            .article-body p:last-child {
                margin-bottom: 0;
            }

            .reading-progress {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 3px;
                background: #1e3a5f;
                z-index: 50;
                transform-origin: left;
                transform: scaleX(0);
                animation: progress-fill linear;
                animation-timeline: scroll(root);
            }

            .dark .reading-progress {
                background: #d4a373;
            }

            @keyframes progress-fill {
                from { transform: scaleX(0); }
                to { transform: scaleX(1); }
            }

            @supports not (animation-timeline: scroll()) {
                .reading-progress { display: none; }
            }

            .toc-link {
                display: block;
                padding: 0.35rem 0.625rem;
                font-size: 0.8125rem;
                line-height: 1.5;
                color: #57534e;
                border-radius: 0.375rem;
                transition: all 0.15s ease;
                text-decoration: none;
            }

            .toc-link[data-level="3"] {
                padding-left: 1.25rem;
                font-size: 0.75rem;
            }

            .toc-link:hover {
                color: #1e3a5f;
                background: #1e3a5f08;
            }

            .toc-link.active {
                color: #1e3a5f;
                background: #1e3a5f0d;
                font-weight: 600;
            }


                .dark .toc-link {
                    color: #a8a29e;
                }

                .dark .toc-link:hover {
                    color: #d6d3d1;
                    background: rgba(255,255,255,0.05);
                }

                .dark .toc-link.active {
                    color: #e2e8f0;
                    background: rgba(255,255,255,0.06);
                    font-weight: 600;
                }

            .ad-slot {
                min-height: 250px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 1rem;
                background: rgba(0, 0, 0, 0.015);
            }

            .dark .ad-slot {
                background: rgba(255, 255, 255, 0.01);
            }

            .ad-slot-label {
                font-size: 10px;
                font-weight: 600;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: #a8a29e;
                opacity: 0.35;
            }

            .article-body img {
                border-radius: 1rem;
                max-width: 100%;
                height: auto;
                cursor: zoom-in;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .article-body img:hover {
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            }

            .article-body p.ql-align-center { text-align: center; }
            .article-body p.ql-align-center img,
            .article-body img.ql-align-center,
            .article-body .ql-align-center img {
                display: block;
                margin-left: auto;
                margin-right: auto;
            }
            .article-body figure img {
                display: block;
                margin-left: auto;
                margin-right: auto;
            }

            .article-body :is(h1, h2, h3) {
                font-family: var(--font-serif);
                scroll-margin-top: 6rem;
            }

            .article-body h1 {
                font-size: 1.875rem;
                font-weight: 800;
                margin-top: 2rem;
                margin-bottom: 0.75rem;
                color: #0c0a09;
                letter-spacing: -0.02em;
                line-height: 1.2;
            }

                .dark .article-body :is(h1, h2, h3) {
                font-family: var(--font-serif);
                scroll-margin-top: 6rem;
            }

            .article-body h1 {
                    color: #fafaf9;
                }

            .article-body h2 {
                font-size: clamp(1.55rem, 3vw, 1.875rem);
                font-weight: 700;
                margin-top: 2rem;
                margin-bottom: 0.75rem;
                color: #0c0a09;
                letter-spacing: -0.01em;
                line-height: 1.3;
            }

            .article-body h2:first-child {
                margin-top: 0;
            }


                .dark .article-body h2 {
                    color: #fafaf9;
                }

            .article-body h3 {
                font-size: 1.375rem;
                font-weight: 700;
                margin-top: 1.5rem;
                margin-bottom: 0.5rem;
                color: #1c1917;
                line-height: 1.4;
            }


                .dark .article-body h3 {
                    color: #e7e5e4;
                }

            .article-body h4 {
                font-size: 1.125rem;
                font-weight: 600;
                margin-top: 1.25rem;
                margin-bottom: 0.5rem;
                color: #1c1917;
                line-height: 1.5;
            }


                .dark .article-body h4 {
                    color: #e7e5e4;
                }

            .article-body blockquote {
                border-left: 3px solid #1e3a5f;
                background: rgb(30 58 95 / 0.05);
                padding: 1rem 1.5rem;
                margin: 1.5rem 0;
                border-radius: 0 0.75rem 0.75rem 0;
                font-style: italic;
                color: #57534e;
            }


            .dark .article-body blockquote {
                border-left-color: rgba(255, 255, 255, 0.3);
                background: rgba(255, 255, 255, 0.03);
                color: #d6d3d1;
            }

            .article-body figure {
                margin: 1.5rem 0;
            }

            .article-body figcaption {
                margin-top: 0.625rem;
                text-align: start;
                font-size: 0.875rem;
                line-height: 1.55;
                color: #605e58;
            }

            .dark .article-body figcaption {
                color: #bcb7af;
            }

            .article-body ul,
            .article-body ol {
                padding-left: 1.5rem;
                margin: 1rem 0;
            }

            .article-body li {
                margin: 0.25rem 0;
            }

            .article-body li p {
                margin-bottom: 0;
            }

            .article-body .ql-align-left { text-align: left; }
            .article-body .ql-align-center { text-align: center; }
            .article-body .ql-align-right { text-align: right; }
            .article-body .ql-align-justify { text-align: justify; }

            .article-body li.ql-indent-1 { padding-left: 2em; }
            .article-body li.ql-indent-2 { padding-left: 4em; }
            .article-body li.ql-indent-3 { padding-left: 6em; }

            .article-body .ql-font-serif { font-family: Georgia, 'Times New Roman', serif; }
            .article-body .ql-font-monospace { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
            .article-body .ql-size-small { font-size: 0.75em; }
            .article-body .ql-size-large { font-size: 1.5em; }
            .article-body .ql-size-huge { font-size: 2.5em; }

            .article-body pre {
                background: #f5f5f4;
                border: 1px solid #e7e5e4;
                border-radius: 0.75rem;
                padding: 1rem 1.25rem;
                margin: 1.5rem 0;
                overflow-x: auto;
                font-size: 0.875rem;
                line-height: 1.7;
            }


                .dark .article-body pre {
                    background: rgba(255, 255, 255, 0.03);
                    border-color: rgba(255, 255, 255, 0.08);
                    color: #e5e5e3;
                }

            .article-body iframe.ql-video {
                display: block;
                width: 100%;
                aspect-ratio: 16 / 9;
                border-radius: 1rem;
            }

            .article-body a {
                color: #1e3a5f;
                text-decoration: underline;
                text-underline-offset: 2px;
                word-break: break-word;
                overflow-wrap: anywhere;
            }

            .article-body a:hover {
                color: #16304a;
            }


            .dark .article-body a {
                color: #f5f5f4;
                text-decoration: underline;
                text-decoration-color: rgba(255, 255, 255, 0.35);
                text-underline-offset: 3px;
                font-weight: 500;
            }

            .dark .article-body a:hover {
                color: #ffffff;
                text-decoration-color: #ffffff;
            }

            .faq-item summary {
                cursor: pointer;
                list-style: none;
            }

            .faq-item summary::-webkit-details-marker {
                display: none;
            }

            .faq-item summary::marker {
                display: none;
                content: '';
            }

            .faq-item[open] .faq-chevron {
                transform: rotate(180deg);
            }

            .key-point {
                background: linear-gradient(135deg, #1e3a5f08 0%, #1e3a5f03 100%);
                border: 1px solid #1e3a5f15;
                border-left: 4px solid #1e3a5f;
                border-radius: 0 0.75rem 0.75rem 0;
                padding: 1.25rem 1.5rem;
                margin: 1.5rem 0;
            }

            .dark .key-point {
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-left: 4px solid rgba(255, 255, 255, 0.35);
            }

            .article-body .article-table-block {
                margin: 1.75rem 0;
            }

            .article-body .article-table-frame {
                position: relative;
                border: 1px solid #e7e5e4;
                border-radius: 0.875rem;
                background: #ffffff;
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
                overflow: hidden;
            }

            .dark .article-body .article-table-frame {
                border-color: rgba(255, 255, 255, 0.08);
                background: #171716;
                box-shadow: none;
            }

            .article-body .article-table-frame::after {
                content: '';
                position: absolute;
                top: 0;
                right: 0;
                bottom: 0;
                width: 2.5rem;
                pointer-events: none;
                background: linear-gradient(to right, rgba(255, 255, 255, 0), #ffffff);
                opacity: 0;
                transition: opacity 0.2s ease;
            }

            .dark .article-body .article-table-frame::after {
                background: linear-gradient(to right, rgba(23, 23, 22, 0), #171716);
            }

            .article-body .article-table-block.is-scrollable:not(.is-scrolled-end) .article-table-frame::after {
                opacity: 1;
            }

            .article-body .article-table-wrap {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
                scrollbar-color: rgba(120, 113, 108, 0.35) transparent;
            }

            .dark .article-body .article-table-wrap {
                scrollbar-color: rgba(255, 255, 255, 0.18) transparent;
            }

            .article-body table {
                width: 100%;
                border-collapse: collapse;
                border-spacing: 0;
                margin: 0;
                font-size: 0.9375rem;
                line-height: 1.6;
                text-align: left;
                color: #44403c;
            }

            .dark .article-body table {
                color: #d6d3d1;
            }

            .article-body th,
            .article-body td {
                padding: 0.875rem 1rem;
                vertical-align: top;
                border-bottom: 1px solid #eceae6;
                border-right: 1px solid #f0efec;
                overflow-wrap: break-word;
                word-break: normal;
            }

            .dark .article-body th,
            .dark .article-body td {
                border-bottom-color: rgba(255, 255, 255, 0.06);
                border-right-color: rgba(255, 255, 255, 0.05);
            }

            .article-body th:last-child,
            .article-body td:last-child {
                border-right: none;
            }

            .article-body tbody tr:last-child td,
            .article-body tbody tr:last-child th {
                border-bottom: none;
            }

            .article-body td:first-child,
            .article-body th:first-child {
                min-width: 7.5rem;
            }

            .article-body tbody tr:not(.article-table-head-row) td:first-child {
                font-weight: 500;
                color: #1c1917;
            }

            .dark .article-body tbody tr:not(.article-table-head-row) td:first-child {
                color: #f5f5f4;
            }

            .article-body td:not(:first-child),
            .article-body th:not(:first-child) {
                min-width: 9.5rem;
            }

            .article-body thead th,
            .article-body thead td,
            .article-body th,
            .article-body tr.article-table-head-row td,
            .article-body table:not(:has(thead)):not(:has(th)) > tbody > tr:first-child:has(td strong):not(:has(td:not(:has(strong)))) td {
                background: #f5f4f1;
                color: #1c1917;
                font-weight: 600;
                font-size: 0.875rem;
                letter-spacing: 0.01em;
                border-bottom: 1px solid #e2dfd9;
                vertical-align: bottom;
            }

            .dark .article-body thead th,
            .dark .article-body thead td,
            .dark .article-body th,
            .dark .article-body tr.article-table-head-row td,
            .dark .article-body table:not(:has(thead)):not(:has(th)) > tbody > tr:first-child:has(td strong):not(:has(td:not(:has(strong)))) td {
                background: rgba(255, 255, 255, 0.045);
                color: #fafaf9;
                border-bottom-color: rgba(255, 255, 255, 0.1);
            }

            .article-body tbody tr:nth-child(even):not(.article-table-head-row) {
                background: rgba(245, 245, 244, 0.45);
            }

            .dark .article-body tbody tr:nth-child(even):not(.article-table-head-row) {
                background: rgba(255, 255, 255, 0.015);
            }

            .article-body tbody tr.article-table-head-row ~ tr:nth-child(even),
            .article-body table:not(:has(thead)):not(:has(th)) > tbody > tr:first-child:has(td strong):not(:has(td:not(:has(strong)))) ~ tr:nth-child(even) {
                background: transparent;
            }

            .article-body tbody tr.article-table-head-row ~ tr:nth-child(odd),
            .article-body table:not(:has(thead)):not(:has(th)) > tbody > tr:first-child:has(td strong):not(:has(td:not(:has(strong)))) ~ tr:nth-child(odd) {
                background: rgba(245, 245, 244, 0.45);
            }

            .dark .article-body tbody tr.article-table-head-row ~ tr:nth-child(odd),
            .dark .article-body table:not(:has(thead)):not(:has(th)) > tbody > tr:first-child:has(td strong):not(:has(td:not(:has(strong)))) ~ tr:nth-child(odd) {
                background: rgba(255, 255, 255, 0.015);
            }

            .article-body tbody tr:not(.article-table-head-row):hover,
            .article-body tbody tr.article-table-head-row ~ tr:hover {
                background: rgba(30, 58, 95, 0.035);
            }

            .dark .article-body tbody tr:not(.article-table-head-row):hover,
            .dark .article-body tbody tr.article-table-head-row ~ tr:hover {
                background: rgba(255, 255, 255, 0.035);
            }

            .article-body td p,
            .article-body th p {
                margin: 0;
            }

            .article-body td p + p,
            .article-body th p + p {
                margin-top: 0.4rem;
            }

            .article-body td strong,
            .article-body th strong {
                font-weight: 600;
                color: #0c0a09;
            }

            .dark .article-body td strong,
            .dark .article-body th strong {
                color: #fafaf9;
            }

            .article-body td ul,
            .article-body td ol {
                margin: 0.25rem 0;
                padding-left: 1.15rem;
            }

            .article-body .article-table-hint {
                display: none;
                align-items: center;
                gap: 0.625rem;
                min-height: 2.75rem;
                margin-left: auto;
                font: 600 0.8125rem var(--font-sans);
                color: #203c53;
                cursor: pointer;
            }

            .dark .article-body .article-table-hint {
                color: #e2c991;
            }

            .article-body .is-scrollable > .article-table-hint {
                display: flex;
            }

            .article-body .article-table-hint::after {
                content: '\2192';
                font-size: 1.25rem;
            }

            .article-body .is-scrolled-end > .article-table-hint::after {
                transform: rotate(180deg);
            }

            .article-body .article-table-wrap:focus-visible {
                outline-offset: -3px;
            }

            @media (max-width: 640px) {
                .article-body .article-table-block {
                    margin: 1.5rem 0;
                }

                .article-body .article-table-frame {
                    border-radius: 0.75rem;
                }

                .article-body table {
                    font-size: 0.875rem;
                    line-height: 1.55;
                }

                .article-body th,
                .article-body td {
                    padding: 0.7rem 0.85rem;
                }

                .article-body thead th,
                .article-body thead td,
                .article-body th,
                .article-body tr.article-table-head-row td,
                .article-body table:not(:has(thead)):not(:has(th)) > tbody > tr:first-child:has(td strong):not(:has(td:not(:has(strong)))) td {
                    font-size: 0.8125rem;
                }

                .article-body tbody tr:not(.article-table-head-row) td:first-child {
                    min-width: 7.25rem;
                }

                .article-body td:not(:first-child),
                .article-body th:not(:first-child) {
                    min-width: 10.5rem;
                }
            }
        </style>
    </head>
    <body class="bg-paper dark:bg-[#0f0f0e] text-ink dark:text-[#e5e5e3] font-sans antialiased">
        <div class="reading-progress"></div>

        @if ($isPreview ?? false)
            <div class="sticky top-0 z-30">
                <div class="border-b border-amber-300/80 bg-amber-50/95 px-4 py-2 text-xs font-medium text-amber-950 backdrop-blur-md dark:border-amber-500/25 dark:bg-[#231a0d]/95 dark:text-amber-200 sm:px-8">
                    <div class="mx-auto flex max-w-[1400px] items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-2">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-amber-500 animate-pulse"></span>
                            <p class="truncate sm:whitespace-normal">
                                <strong>Mode Pratinjau:</strong>
                                <span class="hidden sm:inline">Artikel ini berstatus</span>
                                <strong class="uppercase font-semibold">{{ $artikel->status }}</strong>@if($artikel->status === 'scheduled' && $artikel->published_at) <span class="hidden md:inline">(dijadwalkan: {{ $artikel->published_at->format('d M Y H:i') }})</span>@endif<span class="hidden sm:inline"> dan belum terbit untuk publik.</span>
                            </p>
                        </div>
                        @auth
                            @if (auth()->user()->hasRole('admin') || auth()->id() === $artikel->user_id)
                                <a href="{{ route('admin.artikel.edit', $artikel) }}" class="inline-flex shrink-0 items-center gap-1 rounded-md bg-amber-900/10 px-2.5 py-1 text-[11px] font-semibold text-amber-950 transition hover:bg-amber-900/20 dark:bg-amber-400/15 dark:text-amber-100 dark:hover:bg-amber-400/25">
                                    <span>Kembali ke Editor</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                @include('partials.site-header', ['active' => 'artikel', 'sticky' => false])
            </div>
        @else
            @include('partials.site-header', ['active' => 'artikel'])
        @endif

        <main id="main">
            {{-- Hero --}}
            <section class="relative overflow-hidden bg-[#191a17] text-white">
                <div class="absolute inset-0">
                    @if ($artikel->gambar)
                        <img src="{{ asset('storage/' . $artikel->gambar) }}" @if ($artikel->srcset) srcset="{{ $artikel->srcset }}" sizes="100vw" @endif alt="{{ $artikel->cover_alt ?: $artikel->judul }}" width="1600" height="900" class="h-full w-full object-cover" loading="eager" fetchpriority="high" decoding="async">
                    @endif
                    <div class="absolute inset-0 bg-linear-to-b from-black/60 via-black/65 to-black/80 lg:bg-linear-to-r lg:from-black/85 lg:via-black/65 lg:to-black/10"></div>
                </div>

                <div class="relative mx-auto max-w-[1160px] px-5 py-7 sm:px-8 sm:py-12">
                    <nav aria-label="Breadcrumb">
                        <ol class="flex flex-wrap items-center gap-1.5 text-[13px] font-medium text-white/90">
                            <li>
                                <a href="/" class="transition hover:text-white">Beranda</a>
                            </li>
                            <li aria-hidden="true" class="flex items-center text-white/25">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </li>
                            <li>
                                <a href="{{ route('artikel.index') }}" class="transition hover:text-white">Artikel</a>
                            </li>
                            @if ($artikel->kategori)
                                <li aria-hidden="true" class="flex items-center text-white/25">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </li>
                                <li>
                                    <a href="{{ route('kategori.show', $artikel->kategori) }}" class="transition hover:text-white">{{ $artikel->kategori->nama }}</a>
                                </li>
                            @endif
                            <li aria-hidden="true" class="hidden items-center text-white/50 lg:flex">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </li>
                            <li class="hidden lg:block">
                                <a href="{{ $articleUrl }}" class="text-white/90" aria-current="page">{{ $artikel->judul }}</a>
                            </li>
                        </ol>
                    </nav>

                    <div class="mt-5 max-w-2xl sm:mt-8">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm font-medium text-white/90">
                            <span>{{ ($artikel->published_at ?? $artikel->created_at)->copy()->locale('id')->translatedFormat('d M Y') }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <span>{{ $artikel->reading_time ?? 1 }} menit baca</span>
                        </div>

                        <h1 class="mt-3 font-serif text-[clamp(1.625rem,7.3vw,2rem)] font-bold leading-[1.16] tracking-tight sm:text-4xl sm:leading-[1.12] lg:text-5xl">
                            {{ $artikel->judul }}
                        </h1>

                        @if ($artikel->ringkasan)
                            <p class="mt-4 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">
                                {{ $artikel->ringkasan }}
                            </p>
                        @endif

                        <div class="mt-5 flex items-center gap-3.5">
                            @if ($artikel->author->penulis)
                                <a href="{{ route('penulis.show', $artikel->author->penulis) }}" class="flex items-center gap-3.5 group">
                                    @if ($artikel->author->penulis->avatar)
                                        <img src="{{ asset('storage/' . $artikel->author->penulis->avatar) }}" alt="{{ $artikel->author->penulis->nama }}" width="44" height="44" decoding="async" class="h-11 w-11 rounded-full object-cover ring-1 ring-white/10">
                                    @else
                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 font-serif text-sm font-bold text-white ring-1 ring-white/10">
                                            {{ mb_substr($artikel->author->penulis?->nama ?? $artikel->author->name ?? 'A', 0, 1) }}
                                        </div>
                                    @endif
                                    <div class="text-sm">
                                        <p class="font-semibold text-white transition group-hover:text-white">{{ $artikel->author->penulis->nama }}</p>
                                        <p class="text-[13px] text-white/85">Penulis</p>
                                    </div>
                                </a>
                            @else
                                @if ($artikel->author->penulis?->avatar)
                                    <img src="{{ asset('storage/' . $artikel->author->penulis->avatar) }}" alt="{{ $artikel->author->name ?? 'Penulis' }}" width="44" height="44" decoding="async" class="h-11 w-11 rounded-full object-cover ring-1 ring-white/10">
                                @else
                                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 font-serif text-sm font-bold text-white ring-1 ring-white/10">
                                        {{ mb_substr($artikel->author->penulis?->nama ?? $artikel->author->name ?? 'A', 0, 1) }}
                                    </div>
                                @endif
                                <div class="text-sm">
                                    <p class="font-semibold text-white">{{ $artikel->author->name ?? 'Redaksi' }}</p>
                                    <p class="text-[13px] text-white/85">Penulis</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            {{-- Article Content + Sidebar --}}
            <div class="mx-auto max-w-[1160px] px-5 sm:px-8">
                @if ($artikel->gambar && $artikel->cover_caption)
                    <p class="mt-3 text-sm leading-relaxed text-stone-500 dark:text-stone-400">{{ $artikel->cover_caption }}</p>
                @endif
                <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_300px] lg:gap-14">
                    {{-- Article Body --}}
                    <article class="mx-auto w-full min-w-0 max-w-[42rem] py-6 sm:py-10 lg:mx-0">
                        {{-- Mobile Table of Contents --}}
                        <div id="toc-mobile-wrapper" class="mb-8 hidden rounded-2xl border border-stone-200/70 bg-stone-100/70 p-4 dark:border-white/[0.06] dark:bg-white/[0.03] lg:hidden">
                            <button type="button" id="toc-mobile-toggle" class="flex w-full items-center justify-between text-left" aria-expanded="false" aria-controls="toc-mobile">
                                <span class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-200">
                                    <svg class="h-4 w-4 text-[#1e3a5f] dark:text-stone-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h10M4 18h14"/></svg>
                                    Daftar Isi
                                </span>
                                <svg id="toc-mobile-chevron" class="h-4 w-4 text-stone-400 transition-transform duration-200 dark:text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <nav id="toc-mobile" class="hidden space-y-1 border-t border-stone-200/70 mt-3 pt-3 dark:border-white/[0.06]" aria-label="Daftar isi artikel">
                                {{-- Populated by JS --}}
                            </nav>
                        </div>

                        @php
                            // The article title is the page's single H1; normalize legacy body H1 tags to H2.
                            $articleContent = preg_replace_callback('/<\\/?h1(\\b[^>]*)>/i', function ($match) {
                                return str_ends_with(strtolower($match[0]), '</h1>')
                                    ? '</h2>'
                                    : '<h2' . $match[1] . '>';
                            }, $artikel->konten);

                            $articleContent = \App\Services\InternalLinker::link($articleContent, $artikel);
                            $articleContent = preg_replace(
                                '~</figure>\s*<p>\s*(?:<br\s*/?>)?\s*</p>~i',
                                '</figure>',
                                $articleContent
                            ) ?? $articleContent;

                            $articleContent = preg_replace_callback('/<img\b([^>]*)>/i', function ($match) {
                                $attrs = $match[1];
                                $isSelfClosing = str_ends_with(rtrim($attrs), '/');
                                if ($isSelfClosing) {
                                    $attrs = rtrim(substr(rtrim($attrs), 0, -1));
                                }

                                if (! preg_match('/\bloading\s*=/i', $attrs)) {
                                    $attrs .= ' loading="lazy"';
                                }
                                if (! preg_match('/\bdecoding\s*=/i', $attrs)) {
                                    $attrs .= ' decoding="async"';
                                }

                                if (! preg_match('/\bwidth\s*=/i', $attrs) && ! preg_match('/\bheight\s*=/i', $attrs)
                                    && preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $attrs, $srcMatch)) {
                                    $srcPath = parse_url($srcMatch[1], PHP_URL_PATH);
                                    if (is_string($srcPath) && str_starts_with($srcPath, '/storage/')) {
                                        $relativeStoragePath = substr($srcPath, strlen('/storage/'));
                                        $fullPath = storage_path('app/public/' . $relativeStoragePath);
                                        if (! is_file($fullPath)) {
                                            $fullPath = public_path(ltrim($srcPath, '/'));
                                        }
                                        if (is_file($fullPath)) {
                                            $dimensions = @getimagesize($fullPath);
                                            if (is_array($dimensions) && ! empty($dimensions[0]) && ! empty($dimensions[1])) {
                                                $attrs .= ' width="' . (int) $dimensions[0] . '" height="' . (int) $dimensions[1] . '"';
                                            }
                                        }
                                    }
                                }

                                return '<img' . $attrs . ($isSelfClosing ? ' />' : '>');
                            }, $articleContent);

                            $articleContent = preg_replace(
                                '/<table\b[^>]*>.*?<\/table>/is',
                                '<div class="article-table-block"><div class="article-table-frame"><div class="article-table-wrap">$0</div></div></div>',
                                $articleContent
                            ) ?? $articleContent;
                        @endphp
                        <div class="article-body text-[17px] leading-[1.8] text-[#393a36] sm:text-lg sm:leading-[1.8] dark:text-stone-200">
                            {!! $articleContent !!}
                        </div>

                        @if (!empty($artikel->faq))
                            <section class="mt-10" aria-label="FAQ">
                                <h2 class="font-serif text-xl font-bold tracking-tight">Pertanyaan Umum</h2>
                                <div class="mt-4 space-y-3">
                                    @foreach ($artikel->faq as $faq)
                                        <details class="faq-item group rounded-xl border border-stone-200/60 bg-white dark:border-white/[0.06] dark:bg-[#171716]">
                                            <summary class="flex items-center justify-between gap-4 px-5 py-4 text-sm font-semibold">
                                                <span>{{ $faq['question'] }}</span>
                                                <svg class="faq-chevron h-4 w-4 shrink-0 text-stone-400 transition-transform duration-200 dark:text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                            </summary>
                                            <div class="px-5 pb-4 text-sm leading-relaxed text-stone-600 dark:text-stone-300">
                                                {{ $faq['answer'] }}
                                            </div>
                                        </details>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        @if (!empty($artikel->references) && is_array($artikel->references))
                            <section class="mt-10" aria-label="Referensi">
                                <h2 class="font-serif text-xl font-bold tracking-tight">Referensi & Sumber Sejarah</h2>
                                <ol class="mt-4 list-decimal list-inside space-y-2 text-sm text-stone-600 dark:text-stone-300">
                                    @foreach ($artikel->references as $ref)
                                        <li class="leading-relaxed">
                                            @if (!empty($ref['url']))
                                                <a href="{{ $ref['url'] }}" target="_blank" rel="noopener noreferrer nofollow" class="underline decoration-stone-300 underline-offset-2 hover:text-[#1e3a5f] dark:decoration-stone-600 dark:hover:text-blue-400">
                                                    {{ $ref['title'] }}
                                                </a>
                                            @else
                                                <span>{{ $ref['title'] }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ol>
                            </section>
                        @endif

                        @if ($artikel->kategori || $artikel->era || $artikel->topiks->isNotEmpty())
                            <nav class="mt-10 border-y border-stone-200/70 py-5 dark:border-white/[0.06]" aria-label="Jelajahi kategori dan topik terkait">
                                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-stone-400 dark:text-stone-500">Jelajahi topik terkait</p>
                                <div class="flex flex-wrap gap-2">
                                    @if ($artikel->kategori)
                                        <a href="{{ route('kategori.show', $artikel->kategori) }}" class="rounded-full border border-stone-200 px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-[#1e3a5f] hover:text-[#1e3a5f] dark:border-white/10 dark:text-stone-300 dark:hover:border-white/20 dark:hover:bg-white/[0.06] dark:hover:text-white">{{ $artikel->kategori->nama }}</a>
                                    @endif
                                    @if ($artikel->era)
                                        <a href="{{ route('era.show', $artikel->era) }}" class="rounded-full border border-stone-200 px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-[#1e3a5f] hover:text-[#1e3a5f] dark:border-white/10 dark:text-stone-300 dark:hover:border-white/20 dark:hover:bg-white/[0.06] dark:hover:text-white">{{ $artikel->era->nama }}</a>
                                    @endif
                                    @foreach ($artikel->topiks as $topik)
                                        <a href="{{ route('topik.show', $topik) }}" class="rounded-full border border-stone-200 px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-[#1e3a5f] hover:text-[#1e3a5f] dark:border-white/10 dark:text-stone-300 dark:hover:border-white/20 dark:hover:bg-white/[0.06] dark:hover:text-white">{{ $topik->nama }}</a>
                                    @endforeach
                                </div>
                            </nav>
                        @endif

                        {{-- Author Bio --}}
                        <div class="mt-10 rounded-2xl border border-stone-200/60 bg-white p-6 sm:p-8 dark:border-white/[0.06] dark:bg-[#171716]">
                            <div class="flex items-start gap-4">
                                @if ($artikel->author->penulis)
                                    <a href="{{ route('penulis.show', $artikel->author->penulis) }}">
                                        @if ($artikel->author->penulis->avatar)
                                            <img src="{{ asset('storage/' . $artikel->author->penulis->avatar) }}" alt="{{ $artikel->author->penulis->nama }}" width="56" height="56" loading="lazy" decoding="async" class="h-14 w-14 flex-shrink-0 rounded-full object-cover">
                                        @else
                                            <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-stone-100 font-serif text-lg font-bold text-stone-500 dark:bg-white/[0.05] dark:text-stone-400">
                                                {{ mb_substr($artikel->author->penulis?->nama ?? $artikel->author->name ?? 'A', 0, 1) }}
                                            </div>
                                        @endif
                                    </a>
                                @else
                                    @if ($artikel->author->penulis?->avatar)
                                        <img src="{{ asset('storage/' . $artikel->author->penulis->avatar) }}" alt="{{ $artikel->author->name ?? 'Penulis' }}" width="56" height="56" loading="lazy" decoding="async" class="h-14 w-14 flex-shrink-0 rounded-full object-cover">
                                    @else
                                        <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-stone-100 font-serif text-lg font-bold text-stone-500 dark:bg-white/[0.05] dark:text-stone-400">
                                            {{ mb_substr($artikel->author->penulis?->nama ?? $artikel->author->name ?? 'A', 0, 1) }}
                                        </div>
                                    @endif
                                @endif
                                <div>
                                    <p class="font-semibold">{{ $artikel->author->penulis?->nama ?? $artikel->author->name ?? 'Redaksi' }}</p>
                                    <p class="mt-1 text-sm leading-relaxed text-stone-500 dark:text-stone-400">{{ $artikel->author->penulis?->bio ?? 'Menulis tentang sejarah dunia untuk pembaca yang ingin memahami masa lalu.' }}</p>
                                    @if ($artikel->author->penulis)
                                        <a href="{{ route('penulis.show', $artikel->author->penulis) }}" class="mt-3 inline-block text-sm font-semibold text-[#1e3a5f] transition hover:text-[#16304a] dark:text-stone-300 dark:hover:text-white">Lihat semua artikel &rarr;</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Share --}}
                        <div class="mt-10">
                            <p class="text-sm font-semibold text-stone-500 dark:text-stone-400 mb-3">Bagikan artikel ini</p>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($artikel->judul . ' ' . route('artikel.show', $artikel)) }}" target="_blank" rel="nofollow noopener noreferrer" aria-label="Bagikan artikel ke WhatsApp" data-ga4-event="share" data-ga4-method="WhatsApp" data-ga4-content-type="article" data-ga4-item-id="{{ $artikel->id }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-4 py-2 text-sm font-medium transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:hover:border-white/20 dark:hover:bg-white/[0.03]">
                                    <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    WhatsApp
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('artikel.show', $artikel)) }}" target="_blank" rel="nofollow noopener noreferrer" aria-label="Bagikan artikel ke Facebook" data-ga4-event="share" data-ga4-method="Facebook" data-ga4-content-type="article" data-ga4-item-id="{{ $artikel->id }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-4 py-2 text-sm font-medium transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:hover:border-white/20 dark:hover:bg-white/[0.03]">
                                    <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    Facebook
                                </a>
                                <a href="https://www.instagram.com/lookathistory/" target="_blank" rel="noopener" aria-label="Kunjungi profil Instagram Look at History" data-ga4-event="social_profile_click" data-ga4-method="Instagram" data-ga4-content-type="article" data-ga4-item-id="{{ $artikel->id }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-4 py-2 text-sm font-medium transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:hover:border-white/20 dark:hover:bg-white/[0.03]">
                                    <svg class="h-4 w-4 text-pink-600 dark:text-pink-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                    Instagram
                                </a>
                                <button type="button" onclick="copyLink(this)" data-url="{{ route('artikel.show', $artikel) }}" aria-label="Salin tautan artikel ke papan klip" data-ga4-event="share" data-ga4-method="copy_link" data-ga4-content-type="article" data-ga4-item-id="{{ $artikel->id }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-4 py-2 text-sm font-medium transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:hover:border-white/20 dark:hover:bg-white/[0.03]">
                                    <svg class="h-4 w-4 text-stone-500 dark:text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                    <span class="copy-label">Salin Link</span>
                                </button>
                            </div>
                        </div>

                        {{-- Reactions --}}
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            @auth
                                <button type="button" id="btn-suka" data-url="{{ route('reaksi.toggle', $artikel) }}" data-active="{{ $isLiked ? 'true' : 'false' }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-5 py-2.5 text-sm font-semibold transition hover:border-stone-300 dark:border-white/10 dark:hover:border-white/20" aria-pressed="{{ $isLiked ? 'true' : 'false' }}">
                                    <svg id="suka-icon" class="h-4 w-4 transition" viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                                    <span>Suka</span>
                                    <span id="suka-count" class="text-stone-500 dark:text-stone-400">{{ $reaksiCount }}</span>
                                </button>
                                <button type="button" id="btn-bookmark" data-url="{{ route('bookmark.toggle', $artikel) }}" data-active="{{ $isBookmarked ? 'true' : 'false' }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-5 py-2.5 text-sm font-semibold transition hover:border-stone-300 dark:border-white/10 dark:hover:border-white/20" aria-pressed="{{ $isBookmarked ? 'true' : 'false' }}">
                                    <svg id="bookmark-icon" class="h-4 w-4 transition" viewBox="0 0 24 24" fill="{{ $isBookmarked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                                    <span id="bookmark-label">{{ $isBookmarked ? 'Tersimpan' : 'Simpan' }}</span>
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-5 py-2.5 text-sm font-semibold text-stone-700 transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:text-stone-300 dark:hover:border-white/20 dark:hover:bg-white/[0.04]" title="Masuk untuk menyukai artikel ini">
                                    <svg class="h-4 w-4 text-stone-400 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                                    <span>Suka</span>
                                    <span class="text-stone-500 dark:text-stone-400">{{ $reaksiCount }}</span>
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-5 py-2.5 text-sm font-semibold text-stone-700 transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:text-stone-300 dark:hover:border-white/20 dark:hover:bg-white/[0.04]" title="Masuk untuk menyimpan artikel ini">
                                    <svg class="h-4 w-4 text-stone-400 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                                    <span>Simpan</span>
                                </a>
                            @endauth
                        </div>

                        {{-- Comments --}}
                        <section id="komentar" class="mt-12">
                            <h2 class="font-serif text-2xl font-bold tracking-tight">Komentar <span class="text-stone-300 dark:text-stone-600">({{ $komentarCount }})</span></h2>

                            @if (session('success'))
                                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900/30 dark:bg-red-900/10 dark:text-red-300">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Form --}}
                            <form method="POST" action="{{ route('komentar.store', $artikel) }}" class="mt-6 rounded-2xl border border-stone-200/60 bg-white p-6 dark:border-white/[0.06] dark:bg-[#171716]">
                                @csrf
                                <div class="hidden" aria-hidden="true">
                                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                                </div>
                                @if (! auth()->check())
                                    <input
                                        type="text"
                                        name="nama"
                                        value="{{ old('nama') }}"
                                        required
                                        placeholder="Nama Anda"
                                        class="mb-3 block w-full rounded-lg border border-stone-200 bg-white px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-[#1e3a5f] focus:outline-none focus:ring-1 focus:ring-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-[#e5e5e3] dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20"
                                    >
                                @endif
                                <textarea
                                    name="isi"
                                    rows="4"
                                    required
                                    placeholder="Tulis komentar Anda..."
                                    class="block w-full rounded-lg border border-stone-200 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-[#1e3a5f] focus:outline-none focus:ring-1 focus:ring-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-[#e5e5e3] dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20"
                                >{{ old('isi') }}</textarea>
                                <div class="mt-4 flex items-center justify-between gap-3">
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400">Komentar sopan dan relevan sangat dihargai.</p>
                                    <button type="submit" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800 active:scale-[0.98] dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">
                                        Kirim Komentar
                                    </button>
                                </div>
                            </form>

                            {{-- List --}}
                            <div class="mt-8 space-y-6">
                                @forelse ($komentars as $komentar)
                                    <div class="rounded-2xl border border-stone-200/60 bg-white p-5 dark:border-white/[0.06] dark:bg-[#171716]">
                                        <div class="flex items-start gap-3.5">
                                            <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-stone-100 font-serif text-sm font-bold text-stone-500 dark:bg-white/[0.05] dark:text-stone-400">
                                                {{ substr($komentar->displayName(), 0, 1) }}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                                    <p class="text-sm font-semibold">{{ $komentar->displayName() }}</p>
                                                    <span class="text-[11px] text-stone-500 dark:text-stone-400">{{ $komentar->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="mt-1.5 text-sm leading-relaxed text-stone-600 dark:text-stone-300">{{ $komentar->isi }}</p>
                                                <button type="button" class="mt-2 text-xs font-semibold text-[#1e3a5f] transition hover:text-[#16304a] dark:text-stone-300 dark:hover:text-white" data-reply-toggle>Balas</button>
                                            </div>
                                        </div>

                                        {{-- Replies --}}
                                        @if ($komentar->replies->isNotEmpty())
                                            <div class="mt-4 space-y-4 border-l-2 border-stone-100 pl-4 dark:border-white/[0.06]">
                                                @foreach ($komentar->replies as $reply)
                                                    <div class="flex items-start gap-3">
                                                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-stone-100 font-serif text-xs font-bold text-stone-500 dark:bg-white/[0.05] dark:text-stone-400">
                                                            {{ substr($reply->displayName(), 0, 1) }}
                                                        </div>
                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                                                <p class="text-sm font-semibold">{{ $reply->displayName() }}</p>
                                                                <span class="text-[11px] text-stone-500 dark:text-stone-400">{{ $reply->created_at->diffForHumans() }}</span>
                                                            </div>
                                                            <p class="mt-1 text-sm leading-relaxed text-stone-600 dark:text-stone-300">{{ $reply->isi }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- Reply form --}}
                                        <form method="POST" action="{{ route('komentar.store', $artikel) }}" class="mt-3 hidden" data-reply-form>
                                            @csrf
                                            <div class="hidden" aria-hidden="true">
                                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                                            </div>
                                            <input type="hidden" name="parent_id" value="{{ $komentar->id }}">
                                            @if (! auth()->check())
                                                <input type="text" name="nama" required placeholder="Nama Anda" class="mb-2 block w-full rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-[#1e3a5f] focus:outline-none focus:ring-1 focus:ring-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-[#e5e5e3] dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                                            @endif
                                            <div class="flex items-center gap-2">
                                                <textarea name="isi" rows="2" required placeholder="Tulis balasan..." class="flex-1 rounded-lg border border-stone-200 bg-white px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-[#1e3a5f] focus:outline-none focus:ring-1 focus:ring-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-[#e5e5e3] dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20"></textarea>
                                                <button type="submit" class="rounded-lg bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-stone-800 dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">Balas</button>
                                            </div>
                                        </form>
                                    </div>
                                @empty
                                    <p class="rounded-2xl border border-dashed border-stone-200 p-8 text-center text-sm text-stone-400 dark:border-white/[0.06] dark:text-stone-500">
                                        Belum ada komentar. Jadilah yang pertama.
                                    </p>
                                @endforelse
                            </div>
                        </section>
                    </article>

                    {{-- Sidebar --}}
                    <aside class="hidden pt-10 lg:block">
                        <div class="sticky {{ ($isPreview ?? false) ? 'top-36' : 'top-24' }} space-y-8">
                            {{-- Table of Contents --}}
                            <div class="border-t-2 border-ink pt-4 dark:border-stone-300" id="toc-wrapper">
                                <button type="button" id="toc-toggle" class="flex w-full items-center justify-between text-left" aria-expanded="true" aria-controls="toc">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">Daftar Isi</span>
                                    <svg id="toc-chevron" class="h-3.5 w-3.5 rotate-180 text-stone-400 transition-transform duration-200 dark:text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </button>
                                <nav id="toc" class="space-y-0.5 border-t border-stone-100 mt-3 pt-3 dark:border-white/[0.06]" aria-label="Daftar isi">
                                    {{-- Populated by JS --}}
                                </nav>
                            </div>

                            {{-- Sidebar Ad --}}
                            <div>
                                <div class="ad-slot" style="min-height: 250px;">
                                    <span class="ad-slot-label">Iklan</span>
                                </div>
                            </div>

                            {{-- Newsletter --}}
                            <div class="rounded-2xl border border-stone-200/60 bg-white p-5 dark:border-white/[0.06] dark:bg-[#171716]">
                                <p class="font-serif text-base font-bold">Tidak Ketinggalan Cerita</p>
                                <p class="mt-2 text-sm leading-relaxed text-stone-500 dark:text-stone-400">
                                    Artikel sejarah terbaru langsung di inbox kamu.
                                </p>
                                <form id="newsletter-form-sidebar" action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-4 space-y-2.5">
                                    @csrf
                                    <input type="email" name="email" placeholder="email@kamu.com" class="w-full rounded-lg border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm placeholder:text-stone-400 focus:border-[#1e3a5f] focus:outline-none focus:ring-1 focus:ring-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                                    <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800 dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">Berlangganan</button>
                                </form>
                                <p class="mt-2 text-[11px] text-stone-400 dark:text-stone-500">Kami hormati privasi kamu.</p>
                            </div>
                        </div>
                    </aside>
                </div>

                {{-- Multiplex Ad --}}
                <div class="my-10">
                    <div class="ad-slot" style="min-height: 250px;">
                        <span class="ad-slot-label">Iklan</span>
                    </div>
                </div>

                {{-- Related Articles --}}
                @if ($relatedArtikels->isNotEmpty())
                    <section class="border-t border-stone-200/80 py-12 dark:border-white/[0.06] sm:py-16">
                        <h2 class="font-serif text-2xl font-bold tracking-tight">Baca Juga</h2>
                        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($relatedArtikels as $related)
                                <a href="{{ route('artikel.show', $related) }}" class="group overflow-hidden rounded-2xl border border-stone-200/60 bg-white dark:border-white/[0.06] dark:bg-[#171716]">
                                    <div class="relative overflow-hidden bg-stone-100 dark:bg-stone-800/50">
                                        @if ($related->gambar)
                                            <img src="{{ asset('storage/' . $related->gambar) }}" @if ($related->srcset) srcset="{{ $related->srcset }}" sizes="(max-width: 768px) 100vw, 33vw" @endif alt="{{ $related->judul }}" width="400" height="176" class="h-44 w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy" decoding="async">
                                        @else
                                            <img src="{{ asset('placeholder.svg') }}" alt="{{ $related->judul }}" width="400" height="176" class="h-44 w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy" decoding="async">
                                        @endif
                                    </div>
                                    <div class="p-5">
                                        <div class="flex flex-wrap items-center gap-2 text-[13px] font-medium">
                                            <span class="text-[#1e3a5f] dark:text-stone-400">{{ $related->kategori->nama ?? 'Umum' }}</span>
                                            <span class="text-stone-300 dark:text-stone-600">&middot;</span>
                                            <span class="text-stone-500 dark:text-stone-400">{{ $related->created_at->copy()->locale('id')->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <h3 class="mt-3 font-serif text-base font-bold leading-snug group-hover:text-[#1e3a5f] dark:group-hover:text-white">
                                            {{ $related->judul }}
                                        </h3>
                                        <p class="mt-2 text-xs leading-relaxed text-stone-500 dark:text-stone-400">
                                            {{ $related->ringkasan ?? Str::limit(strip_tags($related->konten), 120) }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Lightbox Modal --}}
            <div id="image-lightbox" class="fixed inset-0 z-50 hidden flex-col items-center justify-center bg-black/90 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Pratinjau Gambar">
                <button type="button" id="lightbox-close" class="absolute right-4 top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20" aria-label="Tutup pratinjau">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
                <div class="relative flex max-h-[88vh] max-w-[92vw] flex-col items-center justify-center">
                    <img id="lightbox-img" alt="" class="max-h-[82vh] max-w-full rounded-lg object-contain shadow-2xl cursor-zoom-out">
                    <p id="lightbox-caption" class="mt-3 text-center text-xs font-medium text-white/80 max-w-2xl"></p>
                </div>
            </div>
        </main>

        @include('partials.site-footer')

        <script>
            function initNewsletterForm(formId) {
                const form = document.getElementById(formId);
                if (!form) return;
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const btn = form.querySelector('button[type="submit"]');
                    const originalBtnText = btn.textContent;
                    btn.disabled = true;
                    btn.textContent = 'Mendaftar...';

                    try {
                        const formData = new FormData(form);
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                            },
                            body: formData,
                        });
                        const data = await res.json();
                        if (data.success) {
                            form.reset();
                            window.trackGa4Event?.('sign_up', { method: 'newsletter' });
                            showToast(data.message, 'success');
                        } else {
                            showToast(data.message || 'Terjadi kesalahan', 'error');
                        }
                    } catch {
                        showToast('Terjadi kesalahan jaringan', 'error');
                    } finally {
                        btn.disabled = false;
                        btn.textContent = originalBtnText;
                    }
                });
            }

            function showToast(message, type = 'success') {
                const toast = document.createElement('div');
                toast.className = `fixed bottom-6 right-6 z-50 px-4 py-3 rounded-lg text-sm font-medium shadow-lg transition-all duration-300 ${
                    type === 'success'
                        ? 'bg-emerald-500 text-white'
                        : 'bg-red-500 text-white'
                }`;
                toast.textContent = message;
                document.body.appendChild(toast);
                setTimeout(() => toast.style.opacity = '0', 3000);
                setTimeout(() => toast.remove(), 3500);
            }

            function initToggleButton(button, onSuccess) {
                if (!button) return;
                button.addEventListener('click', async () => {
                    const active = button.dataset.active === 'true';
                    button.disabled = true;

                    try {
                        const res = await fetch(button.dataset.url, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                        });

                        if (!res.ok) throw new Error('Gagal');

                        const data = await res.json();
                        button.dataset.active = data.active === undefined ? String(data.bookmarked) : String(data.active);
                        button.setAttribute('aria-pressed', button.dataset.active);
                        onSuccess(data);
                    } catch {
                        showToast('Terjadi kesalahan, silakan coba lagi.', 'error');
                    } finally {
                        button.disabled = false;
                    }
                });
            }

            function copyLink(button) {
                const url = button.dataset.url;
                navigator.clipboard.writeText(url).then(() => {
                    const label = button.querySelector('.copy-label');
                    label.textContent = 'Tersalin!';
                    setTimeout(() => { label.textContent = 'Salin Link'; }, 2000);
                });
            }

            function initReplyToggles() {
                document.querySelectorAll('[data-reply-toggle]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const form = btn.closest('.rounded-2xl')?.querySelector('[data-reply-form]');
                        if (form) form.classList.toggle('hidden');
                    });
                });
            }

            function initMetaCsrf() {
                if (!document.querySelector('meta[name="csrf-token"]')) {
                    const meta = document.createElement('meta');
                    meta.name = 'csrf-token';
                    meta.content = document.querySelector('[name="_token"]')?.value || '';
                    document.head.appendChild(meta);
                }
            }

            function initTableOfContents() {
                const tocNav = document.getElementById('toc');
                const tocWrapper = document.getElementById('toc-wrapper');
                const tocToggle = document.getElementById('toc-toggle');
                const tocChevron = document.getElementById('toc-chevron');

                const tocMobileNav = document.getElementById('toc-mobile');
                const tocMobileWrapper = document.getElementById('toc-mobile-wrapper');
                const tocMobileToggle = document.getElementById('toc-mobile-toggle');
                const tocMobileChevron = document.getElementById('toc-mobile-chevron');

                const headings = document.querySelectorAll('.article-body h2, .article-body h3');
                if (headings.length < 2) {
                    if (tocWrapper) tocWrapper.style.display = 'none';
                    if (tocMobileWrapper) tocMobileWrapper.style.display = 'none';
                    return;
                }

                if (tocMobileWrapper) tocMobileWrapper.classList.remove('hidden');

                function createTocLink(heading, isMobile) {
                    const level = heading.tagName.replace('H', '');
                    const link = document.createElement('a');
                    link.href = '#' + heading.id;
                    link.className = 'toc-link';
                    link.dataset.level = level;
                    link.textContent = heading.textContent;
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        const target = document.getElementById(heading.id);
                        if (target) {
                            const headerEl = document.querySelector('header');
                            const topBar = headerEl?.closest('.sticky') || headerEl;
                            const offset = (topBar ? topBar.offsetHeight : 80) + 24;
                            const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                            window.scrollTo({ top, behavior: 'smooth' });
                            if (isMobile && tocMobileNav && !tocMobileNav.classList.contains('hidden')) {
                                tocMobileNav.classList.add('hidden');
                                if (tocMobileToggle) tocMobileToggle.setAttribute('aria-expanded', 'false');
                                if (tocMobileChevron) tocMobileChevron.style.transform = '';
                            }
                        }
                    });
                    return link;
                }

                headings.forEach((heading, index) => {
                    if (!heading.id) {
                        heading.id = 'section-' + index;
                    }
                    if (tocNav) tocNav.appendChild(createTocLink(heading, false));
                    if (tocMobileNav) tocMobileNav.appendChild(createTocLink(heading, true));
                });

                if (tocToggle && tocNav && tocChevron) {
                    tocToggle.addEventListener('click', () => {
                        const isHidden = tocNav.classList.contains('hidden');
                        tocNav.classList.toggle('hidden');
                        tocToggle.setAttribute('aria-expanded', isHidden);
                        tocChevron.style.transform = isHidden ? 'rotate(180deg)' : '';
                    });
                }

                if (tocMobileToggle && tocMobileNav && tocMobileChevron) {
                    tocMobileToggle.addEventListener('click', () => {
                        const isHidden = tocMobileNav.classList.contains('hidden');
                        tocMobileNav.classList.toggle('hidden');
                        tocMobileToggle.setAttribute('aria-expanded', isHidden);
                        tocMobileChevron.style.transform = isHidden ? 'rotate(180deg)' : '';
                    });
                }

                const allTocLinks = document.querySelectorAll('.toc-link');

                function updateActiveTocLink() {
                    const scrollPos = window.scrollY + 120;
                    let currentId = '';

                    headings.forEach((heading) => {
                        if (heading.offsetTop <= scrollPos) {
                            currentId = heading.id;
                        }
                    });

                    allTocLinks.forEach((link) => {
                        link.classList.toggle('active', link.getAttribute('href') === '#' + currentId);
                    });
                }

                let ticking = false;
                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        window.requestAnimationFrame(() => {
                            updateActiveTocLink();
                            ticking = false;
                        });
                        ticking = true;
                    }
                });

                updateActiveTocLink();
            }

            function initImageLightbox() {
                const lightbox = document.getElementById('image-lightbox');
                const lightboxImg = document.getElementById('lightbox-img');
                const lightboxCaption = document.getElementById('lightbox-caption');
                const lightboxClose = document.getElementById('lightbox-close');
                if (!lightbox || !lightboxImg || !lightboxClose) return;

                function openLightbox(src, alt) {
                    lightboxImg.src = src;
                    lightboxImg.alt = alt || '';
                    lightboxCaption.textContent = alt || '';
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                }

                function closeLightbox() {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                    lightboxImg.removeAttribute('src');
                    document.body.style.overflow = '';
                }

                document.querySelectorAll('.article-body img').forEach((img) => {
                    img.addEventListener('click', () => {
                        openLightbox(img.currentSrc || img.src, img.alt);
                    });
                });

                lightboxClose.addEventListener('click', closeLightbox);
                lightboxImg.addEventListener('click', closeLightbox);
                lightbox.addEventListener('click', (e) => {
                    if (e.target === lightbox) closeLightbox();
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                        closeLightbox();
                    }
                });
            }

            function initResponsiveTables() {
                document.querySelectorAll('.article-body .article-table-block').forEach((block) => {
                    const wrap = block.querySelector('.article-table-wrap');
                    const table = wrap?.querySelector('table');
                    if (!wrap || !table) return;

                    if (!table.querySelector('thead') && !table.querySelector('th')) {
                        const firstRow = table.querySelector('tbody > tr:first-child, tr:first-child');
                        if (firstRow) {
                            const cells = Array.from(firstRow.children).filter((el) => el.tagName === 'TD');
                            const nonEmpty = cells.filter((td) => td.textContent.trim().length > 0);
                            const allBold = nonEmpty.length > 0 && nonEmpty.every((td) => {
                                const bolds = td.querySelectorAll('strong, b');
                                if (!bolds.length) return false;
                                const boldText = Array.from(bolds).map((el) => el.textContent.trim()).join('');
                                return boldText.length >= td.textContent.trim().length * 0.9;
                            });
                            if (allBold) {
                                firstRow.classList.add('article-table-head-row');
                            }
                        }
                    }

                    const hint = document.createElement('button');
                    hint.type = 'button';
                    hint.className = 'article-table-hint';
                    hint.addEventListener('click', () => {
                        const left = block.classList.contains('is-scrolled-end')
                            ? 0
                            : wrap.scrollLeft + wrap.clientWidth * 0.8;
                        wrap.scrollTo({ left, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
                    });
                    block.prepend(hint);

                    const updateScrollState = () => {
                        const scrollable = wrap.scrollWidth > wrap.clientWidth + 4;
                        const atEnd = wrap.scrollLeft + wrap.clientWidth >= wrap.scrollWidth - 4;
                        block.classList.toggle('is-scrollable', scrollable);
                        block.classList.toggle('is-scrolled-end', atEnd);
                        wrap.tabIndex = scrollable ? 0 : -1;
                        const label = atEnd ? 'Kembali ke awal tabel' : 'Geser untuk melihat kolom lain';
                        if (hint.textContent !== label) hint.textContent = label;
                    };

                    wrap.addEventListener('scroll', updateScrollState, { passive: true });
                    const observer = new ResizeObserver(updateScrollState);
                    observer.observe(wrap);
                    observer.observe(table);
                    updateScrollState();
                });
            }

            document.addEventListener('DOMContentLoaded', () => {
                initNewsletterForm('newsletter-form');
                initNewsletterForm('newsletter-form-sidebar');
                initMetaCsrf();
                initReplyToggles();
                initTableOfContents();
                initImageLightbox();
                initResponsiveTables();

                initToggleButton(document.getElementById('btn-suka'), (data) => {
                    const icon = document.getElementById('suka-icon');
                    if (icon) {
                        icon.setAttribute('fill', data.active ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', data.active);
                    }
                    const count = document.getElementById('suka-count');
                    if (count) count.textContent = data.count;
                });

                initToggleButton(document.getElementById('btn-bookmark'), (data) => {
                    const icon = document.getElementById('bookmark-icon');
                    if (icon) icon.setAttribute('fill', data.bookmarked ? 'currentColor' : 'none');
                    const label = document.getElementById('bookmark-label');
                    if (label) label.textContent = data.bookmarked ? 'Tersimpan' : 'Simpan';
                });
            });
        </script>
        <script>
            (function () {
                var adsLoaded = false;
                function loadAds() {
                    if (adsLoaded) return;
                    adsLoaded = true;
                    var s = document.createElement('script');
                    s.src = "https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9007848909516103";
                    s.async = true;
                    s.crossOrigin = "anonymous";
                    document.head.appendChild(s);
                }
                var events = ['scroll', 'touchstart', 'mousemove', 'click', 'keydown'];
                var onUserEvent = function () {
                    loadAds();
                    events.forEach(function (e) {
                        window.removeEventListener(e, onUserEvent, { passive: true });
                    });
                };
                events.forEach(function (e) {
                    window.addEventListener(e, onUserEvent, { passive: true, once: true });
                });
                window.addEventListener('load', function () {
                    if ('requestIdleCallback' in window) {
                        requestIdleCallback(function () { setTimeout(loadAds, 8000); });
                    } else {
                        setTimeout(loadAds, 8000);
                    }
                }, { once: true });
            })();
        </script>
    </body>
</html>
