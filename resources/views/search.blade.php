<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        @include('partials.theme-init')
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="google-adsense-account" content="ca-pub-9007848909516103">
        <title>{{ \App\Support\Seo::title('Hasil Pencarian: ' . ($query ?? '')) }}</title>
        @include('partials.seo', [
            'title' => 'Hasil Pencarian: ' . ($query ?? ''),
            'description' => \App\Support\Seo::description(
                $query ? ($total > 0 ? "Ditemukan {$total} artikel sejarah untuk \"{$query}\"." : "Tidak ada hasil untuk \"{$query}\".") : '',
                'Cari artikel sejarah dunia dan Nusantara berdasarkan tokoh, peristiwa, era, dan topik di arsip Look at History.'
            ),
            'noindex' => true,
            'section' => 'Pencarian',
        ])
        <link rel="icon" href="{{ asset('favicon.ico') }}">
        @fonts
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#faf9f7] dark:bg-[#0f0f0e] text-[#171717] dark:text-[#e5e5e3] font-sans antialiased">
        @include('partials.site-header')

        <main id="main" class="mx-auto max-w-[1400px] px-5 sm:px-8">
            {{-- Masthead + Search --}}
            <section class="border-b border-stone-200/80 dark:border-white/[0.06] pb-8 pt-10 sm:pt-12">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">
                        Pencarian Arsip
                    </p>
                    @if($query)
                        <p class="text-xs font-medium text-stone-400 dark:text-stone-500">
                            {{ $total > 0 ? number_format($total).' artikel ditemukan' : 'Tidak ada hasil' }}
                        </p>
                    @else
                        <p class="text-xs font-medium text-stone-400 dark:text-stone-500">{{ \App\Models\Artikel::published()->count() }} artikel terindeks</p>
                    @endif
                </div>

                <div class="mt-6 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        @if($query)
                            <h1 class="font-serif text-3xl font-bold leading-[0.95] tracking-tight sm:text-4xl">
                                <span class="text-stone-400 dark:text-stone-500 font-normal text-xl sm:text-2xl block mb-2">Hasil untuk</span>
                                <span class="text-balance">“{{ $query }}”</span>
                            </h1>
                            <p class="mt-3 text-sm leading-relaxed text-stone-500 dark:text-stone-400 max-w-xl">
                                @if($total > 0)
                                    Ditemukan <span class="font-semibold text-stone-700 dark:text-stone-200">{{ $total }}</span> artikel. Diurutkan terbaru, klik untuk membaca lengkap.
                                @else
                                    Tidak ada artikel cocok. Coba kata kunci lain atau telusuri kategori.
                                @endif
                            </p>
                        @else
                            <h1 class="font-serif text-3xl font-bold leading-[0.95] tracking-tight sm:text-4xl text-balance">Cari di arsip sejarah</h1>
                            <p class="mt-3 text-sm leading-relaxed text-stone-500 dark:text-stone-400 max-w-xl">Ketik tokoh, peristiwa, era, atau topik. Minimal 2 karakter.</p>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('search') }}" data-ga4-search class="w-full lg:w-[420px] shrink-0">
                        <label for="q" class="sr-only">Kata kunci</label>
                        <div class="relative">
                            <input
                                id="q"
                                type="text"
                                name="q"
                                value="{{ $query ?? '' }}"
                                placeholder="Mis. Perang Dunia, Majapahit, Revolusi..."
                                autofocus
                                class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3.5 pl-11 pr-24 text-sm placeholder:text-stone-400 focus:border-[#1e3a5f] focus:outline-none focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20"
                            >
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-stone-800 active:scale-[0.98] dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">Cari</button>
                        </div>
                        <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                            <span class="text-[11px] font-semibold text-stone-400 dark:text-stone-500 mr-1">Coba:</span>
                            @foreach(['Perang Dunia','Majapahit','Kolonial','Revolusi'] as $s)
                                <a href="{{ route('search', ['q' => $s]) }}" class="rounded-full border border-stone-200 bg-white px-2.5 py-1 text-xs font-medium text-stone-600 transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:hover:bg-white/[0.06]">{{ $s }}</a>
                            @endforeach
                        </div>
                    </form>
                </div>

                @if($query)
                    {{-- Faceted Filters --}}
                    <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-stone-200/60 pt-4 dark:border-white/[0.06]">
                        <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">Filter:</span>

                        <form method="GET" action="{{ route('search') }}" class="flex flex-wrap items-center gap-2">
                            <input type="hidden" name="q" value="{{ $query }}">

                            {{-- Kategori --}}
                            <select name="kategori" onchange="this.form.submit()" class="rounded-lg border border-stone-200 bg-white px-2.5 py-1 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-[#171716] dark:text-stone-300">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategoris as $k)
                                    <option value="{{ $k->slug }}" {{ request('kategori') === $k->slug ? 'selected' : '' }}>{{ $k->nama }}</option>
                                @endforeach
                            </select>

                            {{-- Era --}}
                            <select name="era" onchange="this.form.submit()" class="rounded-lg border border-stone-200 bg-white px-2.5 py-1 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-[#171716] dark:text-stone-300">
                                <option value="">Semua Era</option>
                                @foreach ($eras as $e)
                                    <option value="{{ $e->slug }}" {{ request('era') === $e->slug ? 'selected' : '' }}>{{ $e->nama }}</option>
                                @endforeach
                            </select>

                            {{-- Urutan --}}
                            <select name="urut" onchange="this.form.submit()" class="rounded-lg border border-stone-200 bg-white px-2.5 py-1 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-[#171716] dark:text-stone-300">
                                <option value="">Terbaru</option>
                                <option value="populer" {{ request('urut') === 'populer' ? 'selected' : '' }}>Paling Populer</option>
                            </select>

                            @if(request('kategori') || request('era') || request('urut'))
                                <a href="{{ route('search', ['q' => $query]) }}" class="text-xs font-medium text-red-500 hover:text-red-700 dark:hover:text-red-400">
                                    Reset Filter
                                </a>
                            @endif
                        </form>
                    </div>
                @endif
            </section>

            @if($query)
                @if($artikels->isNotEmpty())
                    @php $featured = $artikels->first(); $rest = $artikels->slice(1); @endphp
                    <div class="grid gap-10 py-8 lg:grid-cols-[1fr_300px] lg:gap-8">
                        <div>
                            {{-- Featured result --}}
                            <a href="{{ route('artikel.show', $featured) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200/60 bg-white dark:border-white/[0.06] dark:bg-[#171716] sm:flex-row">
                                <div class="relative w-full shrink-0 overflow-hidden bg-stone-100 dark:bg-stone-800/50 sm:w-[46%]">
                                    @if($featured->gambar)
                                        <img src="{{ asset('storage/'.$featured->gambar) }}" alt="{{ $featured->judul }}" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.03] sm:aspect-[4/3] sm:h-full" loading="eager">
                                    @else
                                        <img src="{{ asset('placeholder.svg') }}" alt="{{ $featured->judul }}" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.03] sm:aspect-[4/3] sm:h-full" loading="eager">
                                    @endif
                                    <span class="absolute left-3 top-3 rounded-full bg-[#1e3a5f] px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-white dark:bg-white/20 dark:text-white dark:backdrop-blur-sm">Paling relevan</span>
                                </div>
                                <div class="flex flex-1 flex-col p-6 sm:p-7">
                                    <div class="flex items-center gap-2 text-xs font-semibold">
                                        <span class="text-[#1e3a5f] dark:text-stone-300">{{ $featured->kategori->nama ?? 'Umum' }}</span>
                                        <span class="text-stone-300 dark:text-stone-600">&middot;</span>
                                        <span class="font-normal text-stone-400 dark:text-stone-500">{{ ($featured->published_at ?? $featured->created_at)->translatedFormat('d M Y') }}</span>
                                        <span class="text-stone-300 dark:text-stone-600">&middot;</span>
                                        <span class="font-normal text-stone-400 dark:text-stone-500">{{ $featured->reading_time ?? 1 }} menit</span>
                                    </div>
                                    <h2 class="mt-3 font-serif text-xl font-bold leading-tight tracking-tight group-hover:text-[#1e3a5f] dark:group-hover:text-white sm:text-2xl">{{ $featured->judul }}</h2>
                                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-stone-500 dark:text-stone-400">{{ $featured->ringkasan ?? Str::limit(strip_tags($featured->konten), 160) }}</p>
                                    <p class="mt-auto pt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-[#1e3a5f] dark:text-stone-300 dark:group-hover:text-white">Baca artikel <span class="transition-transform duration-300 group-hover:translate-x-0.5">&rarr;</span></p>
                                </div>
                            </a>

                            {{-- Rest as list --}}
                            <div class="mt-6 divide-y divide-stone-200/70 dark:divide-white/[0.06] overflow-hidden rounded-2xl border border-stone-200/60 bg-white dark:border-white/[0.06] dark:bg-[#171716]">
                                @foreach($rest as $artikel)
                                    <a href="{{ route('artikel.show', $artikel) }}" class="group flex gap-4 p-4 transition hover:bg-stone-50/70 dark:hover:bg-white/[0.03] sm:p-5">
                                        <div class="hidden h-20 w-28 shrink-0 overflow-hidden rounded-xl bg-stone-100 dark:bg-stone-800/50 sm:block">
                                            @if($artikel->gambar)
                                                <img src="{{ asset('storage/'.$artikel->gambar) }}" alt="{{ $artikel->judul }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                            @else
                                                <img src="{{ asset('placeholder.svg') }}" alt="{{ $artikel->judul }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] font-semibold">
                                                <span class="rounded-full bg-stone-900 px-2 py-0.5 text-white dark:bg-white dark:text-stone-900">{{ $artikel->kategori->nama ?? 'Umum' }}</span>
                                                <span class="font-normal text-stone-500 dark:text-stone-400">{{ $artikel->created_at->translatedFormat('d M Y') }}</span>
                                            </div>
                                            <h3 class="mt-2 line-clamp-2 font-serif text-[15px] font-bold leading-snug group-hover:text-[#1e3a5f] dark:group-hover:text-white">{{ $artikel->judul }}</h3>
                                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-stone-500 dark:text-stone-400">{{ $artikel->ringkasan ?? Str::limit(strip_tags($artikel->konten), 120) }}</p>
                                        </div>
                                        <span class="hidden self-center text-stone-300 transition group-hover:translate-x-0.5 group-hover:text-stone-500 dark:text-stone-600 sm:block">&rarr;</span>
                                    </a>
                                @endforeach
                            </div>

                            @if($artikels->hasPages())
                                <div class="mt-8 flex justify-center">
                                    {{ $artikels->links() }}
                                </div>
                            @endif
                        </div>

                        <aside class="space-y-5">
                            <div class="rounded-2xl border border-stone-200/60 bg-white p-5 dark:border-white/[0.06] dark:bg-[#171716]">
                                <h3 class="font-serif text-sm font-bold">Saring pencarian</h3>
                                <p class="mt-1 text-xs leading-relaxed text-stone-500 dark:text-stone-400">Hasil diurutkan terbaru. Gunakan kata kunci lebih spesifik untuk mempersempit.</p>
                                <div class="mt-4 space-y-2 text-xs">
                                    <a href="{{ route('artikel.index') }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 transition hover:bg-stone-50 dark:hover:bg-white/[0.03]"><span class="font-medium text-stone-700 dark:text-stone-300">Lihat semua artikel</span><span class="text-stone-400">&rarr;</span></a>
                                    <a href="/#kategori" class="flex items-center justify-between rounded-lg px-3 py-2.5 transition hover:bg-stone-50 dark:hover:bg-white/[0.03]"><span class="font-medium text-stone-700 dark:text-stone-300">Telusuri kategori</span><span class="text-stone-400">&rarr;</span></a>
                                </div>
                            </div>
                            <div class="rounded-2xl bg-stone-900 p-6 text-white dark:bg-white/[0.04] dark:ring-1 dark:ring-white/10">
                                <h3 class="font-serif text-base font-bold dark:text-[#e5e5e3]">Tidak menemukan yang dicari?</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white/60 dark:text-stone-400">Coba ejaan berbeda atau kata yang lebih umum. Hubungi redaksi jika butuh bantuan.</p>
                                <a href="{{ route('kontak') }}" class="mt-4 inline-flex rounded-lg bg-white px-4 py-2 text-sm font-semibold text-stone-900 transition hover:bg-stone-100 dark:bg-white dark:text-stone-900">Hubungi kami</a>
                            </div>
                        </aside>
                    </div>
                @else
                    <div class="grid gap-10 py-10 lg:grid-cols-[1fr_300px]">
                        <div class="rounded-2xl border border-dashed border-stone-200 bg-white p-10 text-center dark:border-white/[0.06] dark:bg-[#171716] sm:p-14">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-stone-100 dark:bg-white/[0.06]">
                                <svg class="h-5 w-5 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M8 11h6"/></svg>
                            </div>
                            <h3 class="mt-4 font-serif text-lg font-bold">Tidak ada hasil untuk “{{ $query }}”</h3>
                            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-stone-500 dark:text-stone-400">Periksa ejaan atau coba kata kunci lebih umum. Misalnya “Majapahit” bukan “kerajaan Majapahit kuno”.</p>
                            <div class="mt-6 flex flex-wrap justify-center gap-2">
                                @foreach(['Sejarah Indonesia','Perang Dunia II','Kerajaan Nusantara','Revolusi'] as $s)
                                    <a href="{{ route('search',['q'=>$s]) }}" class="rounded-full bg-stone-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-stone-800 dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">{{ $s }}</a>
                                @endforeach
                            </div>
                        </div>
                        <aside class="rounded-2xl border border-stone-200/60 bg-white p-6 dark:border-white/[0.06] dark:bg-[#171716]">
                            <h3 class="font-serif text-sm font-bold">Tips pencarian</h3>
                            <ul class="mt-3 space-y-2 text-sm leading-relaxed text-stone-500 dark:text-stone-400">
                                <li class="flex gap-2"><span class="text-stone-300 dark:text-stone-600">&bull;</span> Minimal 2 karakter, tanpa tanda baca khusus.</li>
                                <li class="flex gap-2"><span class="text-stone-300 dark:text-stone-600">&bull;</span> Gunakan satu kata kunci inti terlebih dahulu.</li>
                                <li class="flex gap-2"><span class="text-stone-300 dark:text-stone-600">&bull;</span> Coba sinonim: “kolonial” / “penjajahan”.</li>
                            </ul>
                        </aside>
                    </div>
                @endif
            @else
                <div class="grid gap-8 py-10 lg:grid-cols-[1fr_340px]">
                    <div class="rounded-2xl border border-dashed border-stone-200 bg-white p-10 text-center dark:border-white/[0.06] dark:bg-[#171716] sm:p-14">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-stone-900 text-white dark:bg-white dark:text-stone-900">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </div>
                        <h3 class="mt-4 font-serif text-lg font-bold">Mulai pencarian</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-stone-500 dark:text-stone-400">Masukkan kata kunci di atas untuk menelusuri {{ \App\Models\Artikel::published()->count() }} artikel sejarah yang sudah terkurasi.</p>
                        <div class="mt-8 grid gap-3 text-left sm:grid-cols-3">
                            @foreach([
                                ['label'=>'Topik populer','items'=>['Kolonial','Kemerdekaan','Kerajaan']],
                                ['label'=>'Era','items'=>['Orde Baru','Masa Kuno','Reformasi']],
                                ['label'=>'Tokoh','items'=>['Soekarno','Kartini','Diponegoro']],
                            ] as $group)
                                <div class="rounded-xl border border-stone-100 bg-stone-50 p-4 dark:border-white/[0.06] dark:bg-white/[0.03]">
                                    <p class="text-[11px] font-bold uppercase tracking-widest text-stone-400 dark:text-stone-500">{{ $group['label'] }}</p>
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @foreach($group['items'] as $it)
                                            <a href="{{ route('search',['q'=>$it]) }}" class="rounded-full bg-white px-2.5 py-1 text-xs font-medium text-stone-700 ring-1 ring-stone-200 transition hover:bg-stone-900 hover:text-white hover:ring-stone-900 dark:bg-white/5 dark:text-stone-300 dark:ring-white/10 dark:hover:bg-white dark:hover:text-stone-900">{{ $it }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <aside class="space-y-5">
                        <div class="overflow-hidden rounded-2xl border border-stone-200/60 bg-white dark:border-white/[0.06] dark:bg-[#171716]">
                            <img src="{{ asset('placeholder.svg') }}" alt="" class="h-40 w-full object-cover" loading="lazy">
                            <div class="p-6">
                                <h3 class="font-serif text-sm font-bold">Jelajahi tanpa kata kunci</h3>
                                <p class="mt-1 text-xs leading-relaxed text-stone-500 dark:text-stone-400">Telusuri kategori atau baca artikel terbaru.</p>
                                <a href="{{ route('artikel.index') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800 dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">Lihat semua artikel</a>
                            </div>
                        </div>
                    </aside>
                </div>
            @endif
        </main>

        @include('partials.site-footer')
    </body>
</html>
