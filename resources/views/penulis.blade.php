<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        @include('partials.theme-init')
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="google-adsense-account" content="ca-pub-9007848909516103">

        <title>{{ \App\Support\Seo::title($penulis->nama) }}</title>

        @php
            $authorProfileUrl = route('penulis.show', $penulis);
            $authorSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                '@id' => $authorProfileUrl . '#person',
                'name' => $penulis->nama,
                'url' => $authorProfileUrl,
                'description' => $penulis->bio,
                'image' => $penulis->avatar ? asset('storage/' . $penulis->avatar) : null,
                'worksFor' => [
                    '@id' => rtrim(config('app.url'), '/') . '#organization',
                ],
                'mainEntityOfPage' => [
                    '@id' => $authorProfileUrl,
                ],
            ];
            $authorSchema = array_filter($authorSchema, fn ($value) => $value !== null);
        @endphp

        @include('partials.seo', [
            'title' => $penulis->nama,
            'description' => \App\Support\Seo::description(
                $penulis->bio,
                "Baca kumpulan artikel sejarah karya {$penulis->nama} di Look at History. Temukan ulasan peristiwa, tokoh, dan peradaban masa lalu."
            ),
            'image' => $penulis->avatar ? asset('storage/' . $penulis->avatar) : asset('logo_LAH.jpg'),
            'url' => $authorProfileUrl,
            'noindex' => $artikels->isEmpty(),
            'section' => 'Penulis',
            'schema' => $authorSchema,
        ])
        @php
            $penulisBreadcrumb = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => rtrim(config('app.url'), '/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Artikel', 'item' => route('artikel.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $penulis->nama, 'item' => $authorProfileUrl],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($penulisBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

        <link rel="icon" href="{{ asset('favicon.ico') }}">

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-paper dark:bg-[#0f0f0e] text-ink dark:text-[#e5e5e3] font-sans antialiased">
        @include('partials.site-header')

        <main id="main" class="mx-auto max-w-[1400px] px-5 sm:px-8">
            {{-- Profile --}}
            <section class="pt-10 pb-8 sm:pt-14">
                <nav aria-label="Breadcrumb" class="mb-6">
                    <ol class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-stone-500 dark:text-stone-400">
                        <li>
                            <a href="/" class="transition hover:text-stone-900 dark:hover:text-white">Beranda</a>
                        </li>
                        <li aria-hidden="true" class="text-stone-300 dark:text-stone-600">
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </li>
                        <li>
                            <a href="{{ route('artikel.index') }}" class="transition hover:text-stone-900 dark:hover:text-white">Artikel</a>
                        </li>
                        <li aria-hidden="true" class="text-stone-300 dark:text-stone-600">
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </li>
                        <li class="font-semibold text-stone-900 dark:text-white" aria-current="page">
                            {{ $penulis->nama }}
                        </li>
                    </ol>
                </nav>
                <div class="mt-8 flex items-start gap-5">
                    @if ($penulis->avatar)
                        <img src="{{ asset('storage/' . $penulis->avatar) }}" alt="{{ $penulis->nama }}" class="h-20 w-20 flex-shrink-0 rounded-full object-cover ring-1 ring-stone-200 dark:ring-white/10 sm:h-24 sm:w-24">
                    @else
                        <div class="flex h-20 w-20 flex-shrink-0 items-center justify-center rounded-full bg-stone-100 font-serif text-2xl font-bold text-stone-500 dark:bg-white/[0.05] dark:text-stone-400 sm:h-24 sm:w-24">
                            {{ substr($penulis->nama, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">Penulis</p>
                        <h1 class="mt-2 font-serif text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl">{{ $penulis->nama }}</h1>
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-stone-400 dark:text-stone-500">
                            <span>{{ $penulis->artikel_count }} artikel</span>
                            @if ($penulis->website)
                                <a href="{{ $penulis->website }}" target="_blank" rel="noopener" class="font-semibold text-[#1e3a5f] transition hover:text-[#16304a] dark:text-stone-300 dark:hover:text-white">Website &nearr;</a>
                            @endif
                        </div>
                        @if ($penulis->bio)
                            <p class="mt-4 max-w-xl text-base leading-relaxed text-stone-500 dark:text-stone-400">{{ $penulis->bio }}</p>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Articles --}}
            @if ($artikels->isEmpty())
                <div class="rounded-2xl border border-dashed border-stone-200 bg-white p-12 text-center dark:border-white/[0.06] dark:bg-[#171716]">
                    <svg class="mx-auto h-12 w-12 text-stone-300 dark:text-stone-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                    <p class="mt-3 text-sm text-stone-500 dark:text-stone-400">Belum ada artikel dari penulis ini.</p>
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($artikels as $artikel)
                        <a href="{{ route('artikel.show', $artikel) }}" class="group overflow-hidden rounded-2xl border border-stone-200/60 bg-white dark:border-white/[0.06] dark:bg-[#171716]">
                            <div class="relative overflow-hidden bg-stone-100 dark:bg-stone-800/50">
                                @if ($artikel->gambar)
                                    <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="h-44 w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                @else
                                    <img src="{{ asset('placeholder.svg') }}" alt="{{ $artikel->judul }}" class="h-44 w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                @endif
                            </div>
                            <div class="p-5">
                                <div class="flex flex-wrap items-center gap-2 text-[13px] font-medium">
                                    <span class="text-[#1e3a5f] dark:text-stone-400">{{ $artikel->kategori->nama ?? 'Umum' }}</span>
                                    <span class="text-stone-300 dark:text-stone-600">&middot;</span>
                                    <span class="text-stone-500 dark:text-stone-400">{{ $artikel->created_at->copy()->locale('id')->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="mt-3 font-serif text-base font-bold leading-snug group-hover:text-[#1e3a5f] dark:group-hover:text-white">
                                    {{ $artikel->judul }}
                                </h3>
                                <p class="mt-2 text-xs leading-relaxed text-stone-500 dark:text-stone-400">
                                    {{ $artikel->ringkasan ?? Str::limit(strip_tags($artikel->konten), 120) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($artikels->hasPages())
                    <div class="mt-10 flex justify-center">
                        {{ $artikels->links() }}
                    </div>
                @endif
            @endif
        </main>

        @include('partials.site-footer')
    </body>
</html>