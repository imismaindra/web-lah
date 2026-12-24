<a href="{{ route('artikel.show', $artikel) }}" class="group min-w-0">
    @if ($artikel->gambar)
        <div class="overflow-hidden rounded-md bg-stone-100 dark:bg-stone-800/50">
            <img src="{{ asset('storage/' . $artikel->gambar) }}" @if ($artikel->srcset) srcset="{{ $artikel->srcset }}" sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw" @endif alt="{{ $artikel->cover_alt ?: $artikel->judul }}" width="400" height="176" class="aspect-[16/9] w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-[1.025]" loading="lazy" decoding="async">
        </div>
    @endif
    <div class="pt-4 {{ $artikel->gambar ? '' : 'border-t border-stone-300 dark:border-white/20' }}">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] font-medium sm:text-sm">
            <span class="whitespace-nowrap text-stone-500 dark:text-stone-400">{{ ($artikel->published_at ?? $artikel->created_at)->copy()->locale('id')->translatedFormat('d M Y') }}</span>
            @if ($showDetails)
                <span class="text-stone-300 dark:text-stone-600">&middot;</span>
                <span class="whitespace-nowrap text-stone-500 dark:text-stone-400">{{ $artikel->reading_time ?? 1 }} menit</span>
                @if ($artikel->kategori)
                    <span class="text-stone-300 dark:text-stone-600">&middot;</span>
                    <span class="text-[#1e3a5f] dark:text-stone-400">{{ $artikel->kategori->nama }}</span>
                @endif
            @endif
        </div>
        <h3 class="mt-2 font-serif text-2xl font-bold leading-tight group-hover:text-[#1e3a5f] dark:group-hover:text-white">
            {{ $artikel->judul }}
        </h3>
        <p class="mt-2 line-clamp-3 text-[15px] leading-relaxed text-stone-600 dark:text-stone-300">
            {{ $artikel->ringkasan ?? Str::limit(strip_tags(str_replace('</p>', ' ', $artikel->konten)), 120) }}
        </p>
    </div>
</a>
