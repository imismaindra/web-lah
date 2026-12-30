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
            'schemas' => [[
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
                ], $faq),
            ]],
        ])

        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

        @php
            $spotlight = $featuredArtikel ?? $latestArtikels->first();
            $heroImageUrl = $spotlight?->gambar ? asset('storage/' . $spotlight->gambar) : null;
        @endphp
        @if ($heroImageUrl)
            <link rel="preload" as="image" href="{{ $heroImageUrl }}" fetchpriority="high">
        @endif

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#f7f7f6] text-[#222221] antialiased dark:bg-[#171716] dark:text-[#f1f1ef]">
        @include('partials.site-header', ['active' => 'beranda'])

        <main id="main" class="mx-auto max-w-[1280px] px-4 sm:px-8">
            <section aria-labelledby="home-title" class="grid gap-5 pt-7 sm:gap-9 sm:pt-10 lg:items-center lg:gap-12 lg:pt-12 {{ $spotlight ? 'lg:grid-cols-[0.95fr_1.05fr]' : '' }}">
                <div class="min-w-0 py-1 lg:py-3">
                    <h1 id="home-title" class="max-w-[12ch] text-[clamp(2.5rem,5.7vw,4.5rem)] font-extrabold leading-[1.04] tracking-[-0.06em]">Jelajahi sejarah dunia</h1>
                    <p class="mt-4 max-w-[42ch] text-sm leading-relaxed text-neutral-600 sm:text-base dark:text-neutral-300">Dari peradaban kuno hingga peristiwa yang membentuk dunia hari ini.</p>

                    <form action="{{ route('search') }}" method="GET" role="search" aria-label="Cari di arsip sejarah" data-ga4-search class="mt-6 flex max-w-lg items-center gap-2 rounded-xl border border-neutral-300 bg-white p-1.5 focus-within:border-neutral-500 dark:border-neutral-700 dark:bg-[#222221]">
                        <svg class="ml-2 size-5 shrink-0 text-neutral-500 dark:text-neutral-400" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input type="search" name="q" aria-label="Cari tokoh atau peristiwa" placeholder="Cari tokoh atau peristiwa" required class="min-h-11 min-w-0 flex-1 bg-transparent px-1 text-sm placeholder:text-neutral-500 dark:placeholder:text-neutral-400">
                        <button type="submit" class="min-h-11 rounded-lg bg-[#9d3f31] px-4 text-sm font-bold text-white transition-colors hover:bg-[#86362a]">Cari</button>
                    </form>

                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm font-semibold">
                        @if ($eras->isNotEmpty())
                            <a href="#perjalanan-waktu" class="inline-flex min-h-11 items-center gap-2 text-neutral-700 hover:underline dark:text-neutral-200">Jelajahi era <span aria-hidden="true">&darr;</span></a>
                        @endif
                        @if ($kategoris->isNotEmpty() || $topiks->isNotEmpty())
                            <a href="#kategori" class="inline-flex min-h-11 items-center gap-2 text-neutral-700 hover:underline dark:text-neutral-200">Jelajahi topik <span aria-hidden="true">&darr;</span></a>
                        @endif
                    </div>
                </div>

                @if ($spotlight)
                    <article class="min-w-0">
                        <a href="{{ route('artikel.show', $spotlight) }}" class="group relative isolate flex min-h-52 flex-col justify-end overflow-hidden rounded-2xl bg-[#252524] text-white sm:min-h-72">
                            @if ($heroImageUrl)
                                <img src="{{ $heroImageUrl }}" alt="{{ $spotlight->cover_alt ?: $spotlight->judul }}" width="1200" height="780" class="aspect-[2.35/1] w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-[1.035] sm:absolute sm:inset-0 sm:h-full" loading="eager" fetchpriority="high" decoding="async">
                                <div class="pointer-events-none absolute inset-0 hidden bg-[linear-gradient(180deg,transparent_12%,rgba(25,25,24,.78)_61%,#191918_100%)] sm:block" aria-hidden="true"></div>
                            @endif
                            <div class="relative p-5 sm:p-7 lg:p-8">
                                <p class="text-xs font-bold text-[#efad9e]">Artikel sorotan <span aria-hidden="true" class="mx-1">&middot;</span> {{ $spotlight->kategori->nama ?? 'Umum' }}</p>
                                <h2 class="mt-2 max-w-[25ch] text-xl font-extrabold leading-tight tracking-tight sm:text-3xl">{{ $spotlight->judul }}</h2>
                                <span class="mt-3 inline-flex items-center gap-2 text-sm font-semibold group-hover:underline">Baca artikel <span aria-hidden="true">&rarr;</span></span>
                            </div>
                        </a>
                    </article>
                @endif
            </section>

            <section id="perjalanan-waktu" aria-labelledby="era-title" class="mt-7 scroll-mt-24 sm:mt-10">
                <div class="mb-4">
                    <h2 id="era-title" class="text-2xl font-extrabold tracking-tight sm:text-3xl">Jelajahi era</h2>
                    <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-300">Pilih periode untuk menemukan peristiwa dan tokohnya.</p>
                </div>

                <ul class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3 lg:grid-cols-[repeat(auto-fit,minmax(8.5rem,1fr))]">
                    @forelse ($eras as $era)
                        <li class="min-w-0">
                            <a href="{{ route('era.show', $era) }}" class="group flex h-full min-h-28 flex-col rounded-xl border border-neutral-200 bg-white p-3.5 transition-colors hover:border-[#b8786a] hover:bg-[#f9efec] sm:p-4 dark:border-neutral-700 dark:bg-[#222221] dark:hover:border-[#efad9e] dark:hover:bg-[#2c2c2b]">
                                <span class="text-xs font-semibold text-neutral-600 dark:text-neutral-300">{{ $era->periode }}</span>
                                <span class="mt-1.5 break-words text-sm font-extrabold leading-snug sm:text-base">{{ $era->nama }}</span>
                                <span class="mt-auto flex items-center justify-between gap-1 pt-2.5 text-xs text-neutral-600 dark:text-neutral-300">{{ $era->artikel_count }} artikel <span aria-hidden="true" class="text-base leading-none text-neutral-700 group-hover:text-[#9d3f31] dark:text-[#efad9e]">&rarr;</span></span>
                            </a>
                        </li>
                    @empty
                        <li class="col-span-full rounded-xl border border-dashed border-neutral-300 p-4 text-sm text-neutral-600 dark:border-neutral-700 dark:text-neutral-300">Belum ada era yang memuat artikel.</li>
                    @endforelse
                </ul>
            </section>

            <div class="mt-10 grid gap-8 sm:mt-12 lg:grid-cols-[minmax(0,1fr)_minmax(15rem,.35fr)]">
                <section id="artikel" aria-labelledby="latest-title" class="min-w-0 scroll-mt-24">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-x-3">
                        <h2 id="latest-title" class="text-2xl font-extrabold tracking-tight sm:text-3xl">Artikel terbaru</h2>
                        <a href="{{ route('artikel.index') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-neutral-700 hover:underline dark:text-neutral-200">{{ $totalArtikels > 0 ? 'Lihat ' . number_format($totalArtikels, 0, ',', '.') . ' artikel' : 'Buka arsip' }} <span aria-hidden="true">&rarr;</span></a>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 sm:gap-4">
                        @forelse ($latestArtikels as $artikel)
                            @php($publishedAt = $artikel->published_at ?? $artikel->created_at)
                            <article class="min-w-0">
                                <a href="{{ route('artikel.show', $artikel) }}" class="group grid h-full gap-3.5 rounded-xl border border-neutral-200 bg-white p-3 transition-colors hover:border-neutral-400 sm:content-start {{ $artikel->gambar ? 'grid-cols-[5rem_minmax(0,1fr)] sm:grid-cols-1' : '' }} dark:border-neutral-700 dark:bg-[#222221] dark:hover:border-neutral-500">
                                    @if ($artikel->gambar)
                                        <div class="overflow-hidden rounded-lg bg-neutral-200 dark:bg-neutral-800">
                                            <img src="{{ asset('storage/' . $artikel->gambar) }}" @if ($artikel->srcset) srcset="{{ $artikel->srcset }}" sizes="(min-width: 1024px) 32vw, (min-width: 640px) 45vw, 80px" @endif alt="{{ $artikel->cover_alt ?: $artikel->judul }}" width="600" height="400" class="aspect-square w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105 sm:aspect-[2.2/1]" loading="lazy" decoding="async">
                                        </div>
                                    @endif
                                    <div class="min-w-0 sm:px-1 sm:pb-1.5">
                                        <p class="text-xs font-bold text-[#9d3f31] dark:text-[#efad9e]">{{ $artikel->kategori->nama ?? 'Umum' }}</p>
                                        <h3 class="mt-1.5 font-extrabold leading-snug tracking-tight group-hover:underline sm:text-lg">{{ $artikel->judul }}</h3>
                                        <p class="mt-2 text-sm leading-relaxed text-neutral-600 dark:text-neutral-300 {{ $artikel->gambar ? 'hidden sm:line-clamp-2' : 'line-clamp-2' }}">{{ $artikel->ringkasan ?? Str::limit(strip_tags(str_replace('</p>', ' ', $artikel->konten)), 120) }}</p>
                                        <time datetime="{{ $publishedAt->toDateString() }}" class="mt-2 block text-xs text-neutral-500 dark:text-neutral-400">{{ $publishedAt->copy()->locale('id')->translatedFormat('d M Y') }}</time>
                                    </div>
                                </a>
                            </article>
                        @empty
                            <p class="rounded-xl border border-dashed border-neutral-300 p-5 text-sm text-neutral-600 sm:col-span-2 dark:border-neutral-700 dark:text-neutral-300">Belum ada artikel lain yang dipublikasikan.</p>
                        @endforelse
                    </div>
                </section>

                <aside aria-labelledby="popular-title" class="min-w-0">
                    <h2 id="popular-title" class="mb-4 flex min-h-11 items-center text-xl font-extrabold tracking-tight">Paling banyak dibaca</h2>
                    <ul class="divide-y divide-neutral-200 overflow-hidden rounded-xl border border-neutral-200 bg-white dark:divide-neutral-700 dark:border-neutral-700 dark:bg-[#222221]">
                        @forelse ($popularArtikels->take(4) as $artikel)
                            <li>
                                <a href="{{ route('artikel.show', $artikel) }}" class="group flex items-start gap-3 px-4 py-3.5 transition-colors hover:bg-neutral-50 dark:hover:bg-[#2c2c2b]">
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-sm font-bold leading-snug group-hover:underline">{{ $artikel->judul }}</h3>
                                        <p class="mt-1 text-xs text-neutral-600 dark:text-neutral-300">{{ number_format($artikel->views, 0, ',', '.') }} dibaca</p>
                                    </div>
                                    <span aria-hidden="true" class="shrink-0 text-neutral-500 dark:text-neutral-300">&rarr;</span>
                                </a>
                            </li>
                        @empty
                            <li class="p-4 text-sm text-neutral-600 dark:text-neutral-300">Belum ada artikel populer.</li>
                        @endforelse
                    </ul>
                </aside>
            </div>

            <section id="kategori" aria-labelledby="topics-title" class="mt-10 scroll-mt-24 rounded-2xl bg-[#eeeeec] p-5 sm:mt-12 sm:p-8 dark:bg-[#222221]">
                <div class="flex flex-wrap items-center justify-between gap-x-3">
                    <h2 id="topics-title" class="text-2xl font-extrabold tracking-tight sm:text-3xl">Jelajahi topik</h2>
                    <a href="{{ route('kategori.index') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-neutral-700 hover:underline dark:text-neutral-200">Semua kategori <span aria-hidden="true">&rarr;</span></a>
                </div>

                @if ($topiks->isNotEmpty())
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($topiks as $topik)
                            <li class="min-w-0 max-w-full">
                                <a href="{{ route('topik.show', $topik) }}" class="inline-flex min-h-11 items-center gap-2 break-words rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm font-semibold transition-colors hover:border-[#b8786a] hover:bg-[#f9efec] dark:border-neutral-600 dark:bg-[#171716] dark:hover:border-[#efad9e]">
                                    <span class="min-w-0">{{ $topik->nama }}</span>
                                    <span class="shrink-0 text-xs text-neutral-600 dark:text-neutral-300" aria-label="{{ $topik->artikel_count }} artikel">{{ $topik->artikel_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($kategoriSorotan->isNotEmpty())
                    <div class="mt-5 grid gap-3 md:grid-cols-3">
                        @foreach ($kategoriSorotan as $kategori)
                            <section class="min-w-0 rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-[#171716]">
                                <h3>
                                    <a href="{{ route('kategori.show', $kategori) }}" class="flex min-h-11 items-center justify-between gap-2 font-extrabold hover:underline">
                                        {{ $kategori->nama }} <span aria-hidden="true" class="shrink-0">&rarr;</span>
                                    </a>
                                </h3>
                                <ul class="divide-y divide-neutral-200 dark:divide-neutral-700">
                                    @foreach ($kategori->artikel as $artikel)
                                        <li><a href="{{ route('artikel.show', $artikel) }}" class="flex min-h-11 items-center py-2 text-sm leading-snug text-neutral-700 hover:underline dark:text-neutral-200">{{ $artikel->judul }}</a></li>
                                    @endforeach
                                </ul>
                            </section>
                        @endforeach
                    </div>
                @elseif ($topiks->isEmpty())
                    <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-300">Belum ada topik yang memuat artikel.</p>
                @endif

                @php($kategoriLain = $kategoris->whereNotIn('id', $kategoriSorotan->pluck('id')))
                @if ($kategoriLain->isNotEmpty())
                    <ul class="mt-4 flex flex-wrap gap-x-5">
                        @foreach ($kategoriLain as $kategori)
                            <li><a href="{{ route('kategori.show', $kategori) }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold hover:underline">{{ $kategori->nama }} <span class="text-xs text-neutral-600 dark:text-neutral-300">({{ $kategori->artikel_count }})</span></a></li>
                        @endforeach
                    </ul>
                @endif
            </section>


            <section class="mt-10 overflow-hidden rounded-2xl bg-[#252524] px-6 py-10 sm:mt-12 sm:px-10 sm:py-12">
                <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
                    <div>
                        <p class="text-xs font-bold text-[#efad9e]">Newsletter</p>
                        <h2 class="mt-2 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl">Artikel pilihan setiap pekan</h2>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-neutral-200">
                            Terima artikel terbaru lewat email. Berhenti berlangganan kapan saja.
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
                                <input type="email" name="email" aria-label="Alamat email" required value="{{ old('email') }}" placeholder="email@kamu.com" class="min-w-0 flex-1 rounded-xl border border-white/30 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-neutral-300 focus:border-white/20 focus:outline-none focus:ring-1 focus:ring-white/20">
                                <button type="submit" class="shrink-0 rounded-xl bg-[#9d3f31] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#86362a] active:scale-[0.98]">Berlangganan</button>
                            </div>
                            <p class="text-[11px] leading-relaxed text-neutral-300">Kami hormati privasi kamu. Satu klik berhenti.</p>
                        </form>
                    </div>
                </div>
            </section>
            <section aria-labelledby="home-faq-title" class="mx-auto my-12 max-w-3xl border-t border-neutral-200 pt-6 dark:border-white/10">
                <h2 id="home-faq-title" class="text-2xl font-extrabold tracking-tight">Pertanyaan umum</h2>
                <div class="mt-3 divide-y divide-neutral-200 dark:divide-white/10">
                    @foreach ($faq as $item)
                        <details class="py-3">
                            <summary class="cursor-pointer text-sm font-semibold">{{ $item['question'] }}</summary>
                            <p class="mt-2 text-sm leading-relaxed text-neutral-600 dark:text-neutral-300">{{ $item['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        </main>

        @include('partials.site-footer')

        <script>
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
