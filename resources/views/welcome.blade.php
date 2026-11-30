<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        @include('partials.theme-init')
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="google-adsense-account" content="ca-pub-9007848909516103">
        <link rel="dns-prefetch" href="https://pagead2.googlesyndication.com">

        <title>Look at History — Belajar Sejarah Dunia, Peradaban & Tokoh</title>

        @include('partials.seo', [
            'title' => 'Look at History — Belajar Sejarah Dunia, Peradaban & Tokoh',
            'description' => 'Blog sejarah dunia ringkas & terpercaya. Temukan artikel peradaban kuno, perang dunia, tokoh sejarah, dan peristiwa penting masa lalu.',
            'url' => url('/'),
            'keywords' => 'sejarah dunia, artikel sejarah, peradaban kuno, perang dunia, tokoh sejarah, sejarah indonesia, belajar sejarah',
            'isHomepage' => true,
        ])

        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

        @php
            $spotlight = $featuredArtikel ?? $latestArtikels->first();
            $heroImageUrl = $spotlight?->gambar ? asset('storage/' . $spotlight->gambar) : ($spotlight ? asset('placeholder.svg') : null);
        @endphp
        @if ($heroImageUrl)
            <link rel="preload" as="image" href="{{ $heroImageUrl }}" fetchpriority="high">
        @endif

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#faf9f7] dark:bg-[#0f0f0e] text-[#171717] dark:text-[#e5e5e3] font-sans antialiased">
        @include('partials.site-header', ['active' => 'beranda'])

        <main id="main" class="mx-auto max-w-[1400px] px-5 sm:px-8">
            <h1 class="sr-only">Look at History — Belajar Sejarah Dunia</h1>
            <section class="pt-10 pb-2 sm:pt-14">
                @php
                    $spotlight = $featuredArtikel ?? $latestArtikels->first();
                    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][now()->month - 1];
                    $edisi = $bulan . ' ' . now()->year;
                @endphp

                <div class="hero-rise flex flex-wrap items-center justify-between gap-3 border-b border-stone-200/80 pb-4 dark:border-white/[0.06]">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">
                        Blog Sejarah Dunia
                    </p>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">{{ $edisi }}</p>
                </div>

                <div class="mt-8 grid gap-12 lg:grid-cols-[1.15fr_0.85fr] lg:gap-14">
                    <article class="hero-rise group relative overflow-hidden rounded-2xl border border-stone-200/60 bg-stone-100 dark:border-white/[0.06] dark:bg-stone-800/50" style="animation-delay: 140ms">
                        @if ($spotlight)
                            <a href="{{ route('artikel.show', $spotlight) }}" class="block">
                                <img src="{{ $heroImageUrl }}" alt="{{ $spotlight->judul }}" width="1200" height="900" class="min-h-[420px] sm:min-h-0 aspect-[4/5] sm:aspect-[16/9] lg:aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.03]" loading="eager" fetchpriority="high" decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0f0f0e]/95 via-[#0f0f0e]/40 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
                                        <span class="rounded-full bg-[#1e3a5f] px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-white dark:bg-white/20 dark:text-white dark:backdrop-blur-sm">{{ $spotlight->kategori->nama ?? 'Umum' }}</span>
                                        <span class="text-[11px] font-semibold text-white/70">{{ ($spotlight->published_at ?? $spotlight->created_at)->format('d M Y') }}</span>
                                    </div>
                                    <h2 class="mt-3 sm:mt-4 line-clamp-2 font-serif text-xl sm:text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-white">{{ $spotlight->judul }}</h2>
                                    <p class="mt-2 sm:mt-3 line-clamp-2 max-w-xl text-xs sm:text-sm leading-relaxed text-white/70">{{ $spotlight->ringkasan ?? Str::limit(strip_tags($spotlight->konten), 140) }}</p>
                                    <p class="mt-4 sm:mt-5 inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-white">
                                        Baca selengkapnya
                                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                                    </p>
                                </div>
                            </a>
                            <span class="absolute top-4 left-4 rounded-sm bg-[#0f0f0e]/55 px-2.5 py-1 font-mono text-[10px] font-bold tracking-widest text-white/85 backdrop-blur-sm">UNGGULAN</span>
                        @else
                            <div class="flex aspect-[16/9] items-center justify-center">
                                <div class="text-center">
                                    <p class="font-serif text-lg font-bold text-stone-500 dark:text-stone-400">Belum ada artikel</p>
                                    <p class="mt-1 text-sm text-stone-400 dark:text-stone-500">Mulai publikasikan artikel sejarah pertamamu.</p>
                                </div>
                            </div>
                        @endif
                    </article>

                    <aside class="flex flex-col">
                        <div class="hero-rise flex items-baseline justify-between border-b border-stone-200/80 pb-4 dark:border-white/[0.06]" style="animation-delay: 220ms">
                            <h2 class="font-serif text-lg font-bold tracking-tight">Populer</h2>
                            <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">Paling dibaca</span>
                        </div>
                        <ol class="mt-1 divide-y divide-stone-200/70 dark:divide-white/[0.06]">
                            @forelse ($popularArtikels->take(4) as $index => $artikel)
                                <li class="hero-rise" style="animation-delay: {{ 300 + $index * 80 }}ms">
                                    <a href="{{ route('artikel.show', $artikel) }}" class="group flex items-center gap-4 py-3.5">
                                        <span class="w-8 shrink-0 font-serif text-2xl font-bold text-stone-200 transition group-hover:text-[#1e3a5f] dark:text-white/10 dark:group-hover:text-stone-300">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="min-w-0 flex-1">
                                            <p class="line-clamp-2 font-serif text-[15px] font-bold leading-snug text-stone-800 transition group-hover:text-[#1e3a5f] dark:text-stone-200 dark:group-hover:text-white">{{ $artikel->judul }}</p>
                                            <p class="mt-1 text-[11px] font-semibold text-stone-500 dark:text-stone-400">{{ number_format($artikel->views) }} dibaca</p>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="py-8 text-center text-sm text-stone-400 dark:text-stone-500">Belum ada data</li>
                            @endforelse
                        </ol>
                        <a href="#artikel" class="hero-rise group mt-3 inline-flex items-center gap-2 text-sm font-semibold text-[#1e3a5f] transition hover:text-[#16304a] dark:text-stone-300 dark:hover:text-white" style="animation-delay: 640ms">
                            Semua artikel
                            <span class="transition-transform duration-300 group-hover:translate-x-0.5">&rarr;</span>
                        </a>
                    </aside>
                </div>
            </section>

            <section id="perjalanan-waktu" class="scroll-mt-24 border-y border-stone-200/60 py-10 dark:border-white/[0.06] sm:py-12">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">Linimasa</p>
                        <h2 class="mt-2 font-serif text-2xl font-bold tracking-tight sm:text-3xl">Perjalanan Waktu</h2>
                    </div>
                    <div class="flex items-center gap-4">
                        <p class="hidden max-w-sm text-sm leading-relaxed text-stone-500 dark:text-stone-400 sm:block">Telusuri era dari masa kuno hingga modern.</p>
                        @if ($eras->count() > 1)
                            <div class="hidden items-center gap-1.5 sm:flex">
                                <button type="button" id="era-scroll-prev" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-stone-200 bg-white text-stone-600 transition hover:border-stone-300 hover:text-stone-900 active:scale-95 dark:border-white/10 dark:bg-white/[0.04] dark:text-stone-300 dark:hover:border-white/20 dark:hover:text-white" aria-label="Geser linimasa ke kiri">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                </button>
                                <button type="button" id="era-scroll-next" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-stone-200 bg-white text-stone-600 transition hover:border-stone-300 hover:text-stone-900 active:scale-95 dark:border-white/10 dark:bg-white/[0.04] dark:text-stone-300 dark:hover:border-white/20 dark:hover:text-white" aria-label="Geser linimasa ke kanan">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="relative mt-8">
                    <div class="pointer-events-none absolute left-0 right-0 top-[22px] hidden h-px bg-stone-200 dark:bg-white/10 lg:block"></div>
                    <div id="era-track" class="flex gap-4 overflow-x-auto pb-4 snap-x snap-mandatory scroll-smooth scrollbar-hide">
                        @forelse ($eras as $i => $era)
                            <a href="{{ route('era.show', $era) }}" class="group relative w-[260px] shrink-0 snap-start sm:w-[280px] {{ $i === 0 ? 'sm:w-[300px]' : '' }}">
                                <span class="absolute left-1/2 top-[16px] hidden h-3 w-3 -translate-x-1/2 rounded-full border-4 border-[#faf9f7] bg-stone-900 dark:border-[#0f0f0e] dark:bg-white lg:block"></span>
                                <div class="mt-8 rounded-[1.25rem] border border-stone-200 bg-white p-5 transition hover:border-stone-300 hover:shadow-[0_8px_24px_rgba(0,0,0,0.04)] dark:border-white/[0.06] dark:bg-[#171716] dark:hover:border-white/10">
                                    <div class="flex items-start justify-between gap-3">
                                        <span class="font-serif text-3xl font-bold leading-none text-stone-200 dark:text-white/15">0{{ $i + 1 }}</span>
                                        <span class="rounded-full bg-stone-900 px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-white dark:bg-white dark:text-stone-900">{{ $era->periode }}</span>
                                    </div>
                                    <h3 class="mt-4 font-serif text-lg font-bold leading-tight tracking-tight group-hover:text-[#1e3a5f] dark:group-hover:text-white">{{ $era->nama }}</h3>
                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-stone-500 dark:text-stone-400">{{ Str::limit($era->deskripsi ?? 'Jelajahi arsip periode ini.', 80) }}</p>
                                    <p class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-stone-900 dark:text-white">{{ $era->artikel_count }} artikel <span class="transition group-hover:translate-x-0.5">&rarr;</span></p>
                                </div>
                            </a>
                        @empty
                            <div class="flex h-32 w-full items-center justify-center rounded-2xl border border-dashed border-stone-200 text-sm text-stone-400 dark:border-white/[0.06] dark:text-stone-500">Belum ada era</div>
                        @endforelse
                    </div>
                </div>
            </section>

            <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
                <div>
                    <div id="artikel" class="scroll-mt-24">
                        <div class="flex flex-wrap items-baseline justify-between gap-3">
                            <h2 class="font-serif text-xl font-bold tracking-tight">Artikel Terbaru</h2>
                            <a href="{{ route('artikel.index') }}" class="text-xs font-semibold text-stone-500 transition hover:text-stone-700 dark:text-stone-400 dark:hover:text-stone-200">Lihat semua {{ $totalArtikels ?? $latestArtikels->count() }} &rarr;</a>
                        </div>
                        <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">Menampilkan 6 artikel terbaru dari koleksi terkurasi</p>

                        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                            @forelse ($latestArtikels as $i => $artikel)
                                @php $isHero = $i === 0; @endphp
                                <a href="{{ route('artikel.show', $artikel) }}" class="group flex flex-col overflow-hidden rounded-[1.25rem] border border-stone-200/60 bg-white transition hover:border-stone-300/60 hover:shadow-[0_8px_24px_rgba(0,0,0,0.06)] dark:border-white/[0.06] dark:bg-[#171716] dark:hover:border-white/[0.10] {{ $isHero ? 'lg:col-span-2 lg:row-span-2' : '' }}">
                                    <div class="relative overflow-hidden bg-stone-100 dark:bg-stone-800/50 {{ $isHero ? 'h-48 lg:h-[22rem]' : 'h-48' }}">
                                        @if ($artikel->gambar)
                                            <img src="{{ asset('storage/' . $artikel->gambar) }}" @if ($artikel->srcset) srcset="{{ $artikel->srcset }}" sizes="{{ $isHero ? '(max-width: 1024px) 100vw, 66vw' : '(max-width: 768px) 100vw, 33vw' }}" @endif alt="{{ $artikel->judul }}" width="600" height="400" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy" decoding="async">
                                        @else
                                            <img src="{{ asset('placeholder.svg') }}" alt="{{ $artikel->judul }}" width="600" height="400" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy" decoding="async">
                                        @endif
                                        @if ($isHero)
                                            <span class="absolute left-4 top-4 hidden rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-stone-900 backdrop-blur lg:inline-block dark:bg-white dark:text-stone-900">{{ $artikel->kategori->nama ?? 'Umum' }}</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-1 flex-col p-5">
                                        <div class="flex items-center gap-2 text-xs font-semibold">
                                            <span class="text-[#1e3a5f] dark:text-stone-300 {{ $isHero ? 'lg:hidden' : '' }}">{{ $artikel->kategori->nama ?? 'Umum' }}</span>
                                            <span class="text-stone-300 dark:text-stone-600 {{ $isHero ? 'lg:hidden' : '' }}">&middot;</span>
                                            <span class="text-stone-500 dark:text-stone-400">{{ ($artikel->published_at ?? $artikel->created_at)->format('d M Y') }}</span>
                                        </div>
                                        <h3 class="mt-2 line-clamp-2 font-serif font-bold leading-snug group-hover:text-[#1e3a5f] dark:group-hover:text-white {{ $isHero ? 'text-[15px] lg:text-2xl' : 'text-[15px]' }}">
                                            {{ $artikel->judul }}
                                        </h3>
                                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-stone-500 dark:text-stone-400 {{ $isHero ? 'lg:text-sm' : '' }}">
                                            {{ $artikel->ringkasan ?? Str::limit(strip_tags($artikel->konten), $isHero ? 140 : 90) }}
                                        </p>
                                        @if ($isHero)
                                            <span class="mt-4 hidden items-center gap-1.5 text-xs font-semibold text-[#1e3a5f] lg:inline-flex dark:text-stone-300 dark:group-hover:text-white">Baca &rarr;</span>
                                        @endif
                                    </div>
                                </a>
                            @empty
                                <div class="col-span-full rounded-2xl border border-dashed border-stone-200 bg-white p-8 text-center dark:border-white/[0.06] dark:bg-[#171716]">
                                    <p class="text-sm text-stone-400 dark:text-stone-500">Belum ada artikel yang dipublikasikan.</p>
                                </div>
                            @endforelse
                        </div>
                        @if (($totalArtikels ?? 0) > 6)
                            <a href="{{ route('artikel.index') }}" class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50 dark:border-white/10 dark:bg-white/[0.04] dark:text-stone-200 dark:hover:bg-white/[0.07]">Jelajahi {{ $totalArtikels }} artikel &rarr;</a>
                        @endif
                    </div>
                </div>

                <aside class="space-y-6 lg:sticky lg:top-20 lg:self-start">
                    <div class="rounded-2xl border border-stone-200/60 bg-white p-6 dark:border-white/[0.06] dark:bg-[#171716]">
                        <div id="kategori" class="mb-4 scroll-mt-24">
                            <h2 class="font-serif text-base font-bold">Kategori</h2>
                        </div>
                        <ul class="space-y-0.5 text-sm">
                            @forelse ($kategoris as $kategori)
                                <li>
                                    <a href="{{ route('kategori.show', $kategori) }}" class="flex items-center justify-between rounded-lg px-3 py-2 transition hover:bg-stone-50 dark:hover:bg-white/[0.03]">
                                        <span class="text-stone-600 dark:text-stone-300">{{ $kategori->nama }}</span>
                                        <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">{{ $kategori->artikel_count }}</span>
                                    </a>
                                </li>
                            @empty
                                <li class="px-3 py-2 text-xs text-stone-400 dark:text-stone-500">Belum ada kategori</li>
                            @endforelse
                        </ul>
                    </div>

                    <div id="tentang" class="scroll-mt-24 rounded-2xl border border-stone-200/60 bg-white p-6 dark:border-white/[0.06] dark:bg-[#171716]">
                        <h2 class="font-serif text-base font-bold">Tentang Blog Ini</h2>
                        <p class="mt-2 text-sm leading-relaxed text-stone-500 dark:text-stone-400">
                            Look at History menyajikan artikel sejarah dunia secara ringkas dan terpercaya,
                            dari peradaban kuno hingga konflik modern.
                        </p>
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-lg bg-stone-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-stone-800 dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">
                                    Mulai Belajar
                                </a>
                            @endif
                            <a href="{{ route('tentang') }}" class="text-xs font-semibold text-[#1e3a5f] transition hover:text-[#16304a] dark:text-stone-300 dark:hover:text-white">Tentang kami &rarr;</a>
                        </div>
                    </div>
                </aside>
            </div>

            @if (($kategoriSorotan ?? collect())->isNotEmpty())
            <section class="border-t border-stone-200/60 py-12 dark:border-white/[0.06] sm:py-16">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">Indeks Kategori</p>
                    <h2 class="mt-2 font-serif text-3xl font-bold tracking-tight sm:text-4xl">Sorotan Kategori</h2>
                </div>
                <div class="mt-8 grid gap-10 lg:grid-cols-3">
                    @foreach ($kategoriSorotan as $kat)
                        <div class="border-t-2 border-stone-900 pt-5 dark:border-white">
                            <div class="flex items-baseline justify-between gap-3">
                                <a href="{{ route('kategori.show', $kat) }}" class="font-serif text-lg font-bold tracking-tight hover:text-[#1e3a5f] dark:hover:text-white">{{ $kat->nama }}</a>
                                <span class="font-mono text-xs font-semibold text-stone-500 dark:text-stone-400">{{ $kat->artikel_count }} arsip</span>
                            </div>
                            <ol class="mt-5 space-y-4">
                                @foreach ($kat->artikel as $idx => $art)
                                    <li class="group flex gap-4">
                                        <span class="shrink-0 font-serif text-sm font-bold text-stone-300 dark:text-stone-600">0{{ $idx + 1 }}</span>
                                        <div class="min-w-0 flex-1">
                                            <a href="{{ route('artikel.show', $art) }}" class="line-clamp-2 font-serif text-[15px] font-bold leading-snug text-stone-800 transition group-hover:text-[#1e3a5f] dark:text-stone-100 dark:group-hover:text-white">{{ $art->judul }}</a>
                                            <p class="mt-1 text-[11px] font-medium text-stone-500 dark:text-stone-400">{{ ($art->published_at ?? $art->created_at)->format('d M Y') }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                            <a href="{{ route('kategori.show', $kat) }}" class="mt-6 inline-flex items-center gap-1.5 border-t border-stone-200 pt-4 text-xs font-semibold uppercase tracking-widest text-stone-500 transition hover:text-stone-900 dark:border-white/10 dark:text-stone-400 dark:hover:text-white">Lihat arsip <span class="transition group-hover:translate-x-0.5">&rarr;</span></a>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <section class="border-t border-stone-200/60 py-10 dark:border-white/[0.06] sm:py-14">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">Tagar Sejarah</p>
                        <h2 class="mt-2 font-serif text-2xl font-bold tracking-tight sm:text-3xl">Jelajahi Topik</h2>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed text-stone-500 dark:text-stone-400">Loncat ke topik kurasi, semua terhubung ke arsip.</p>
                </div>
                @if ($topiks->isNotEmpty())
                    <div class="mt-6 flex flex-wrap gap-2.5">
                        @foreach ($topiks as $topik)
                            <a href="{{ route('topik.show', $topik) }}" class="group inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-[#1e3a5f]/20 hover:bg-[#1e3a5f]/5 hover:text-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.04] dark:text-stone-300 dark:hover:border-white/20 dark:hover:bg-white/[0.08] dark:hover:text-white">
                                <span>{{ $topik->nama }}</span>
                                <span class="rounded-full bg-stone-100 px-1.5 py-0.5 text-xs font-semibold text-stone-500 group-hover:bg-[#1e3a5f]/10 dark:bg-white/10 dark:text-stone-400">{{ $topik->artikel_count }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6 flex h-24 items-center justify-center rounded-2xl border border-dashed border-stone-200 text-sm text-stone-400 dark:border-white/[0.06] dark:text-stone-500">Belum ada topik</div>
                @endif
            </section>

            <section class="overflow-hidden rounded-[1.5rem] border border-stone-900 bg-stone-900 px-6 py-10 dark:border-white/[0.06] dark:bg-[#171716] sm:px-10 sm:py-12">
                <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-white/50">Newsletter</p>
                        <h2 class="mt-2 font-serif text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl">Tidak Ketinggalan<br>Cerita</h2>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-white/60">
                            Artikel sejarah terbaru, sekali seminggu. Tanpa spam, berhenti kapan saja.
                        </p>
                    </div>
                    <div>
                        @if (session('success'))
                            <div class="mb-4 rounded-xl border border-emerald-400/20 bg-emerald-400/10 p-3 text-sm font-medium text-emerald-200">{{ session('success') }}</div>
                        @endif
                        @if ($errors->has('email'))
                            <div class="mb-4 rounded-xl border border-red-400/20 bg-red-400/10 p-3 text-sm font-medium text-red-200">{{ $errors->first('email') }}</div>
                        @endif
                        <form id="newsletter-form" method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col gap-3">
                            @csrf
                            <div class="flex flex-col gap-3 sm:flex-row">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@kamu.com" class="flex-1 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-white/40 focus:border-white/20 focus:outline-none focus:ring-1 focus:ring-white/20">
                                <button type="submit" class="shrink-0 rounded-xl bg-white px-6 py-3 text-sm font-semibold text-stone-900 transition hover:bg-stone-100 active:scale-[0.98]">Berlangganan</button>
                            </div>
                            <p class="text-[11px] leading-relaxed text-white/40">Kami hormati privasi kamu. Satu klik berhenti.</p>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        @include('partials.site-footer')

        <script>
            (function () {
                const eraTrack = document.getElementById('era-track');
                document.getElementById('era-scroll-prev')?.addEventListener('click', () => {
                    eraTrack?.scrollBy({ left: -320, behavior: 'smooth' });
                });
                document.getElementById('era-scroll-next')?.addEventListener('click', () => {
                    eraTrack?.scrollBy({ left: 320, behavior: 'smooth' });
                });
            })();

            document.getElementById('newsletter-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const form = e.target;
                const btn = form.querySelector('button[type="submit"]');
                const originalBtnText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Mendaftar...';

                try {
                    const formData = new FormData(form);
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value },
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
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(function () { setTimeout(loadAds, 3500); });
                } else {
                    setTimeout(loadAds, 3500);
                }
            })();
        </script>
    </body>
</html>