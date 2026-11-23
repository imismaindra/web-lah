@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
    <style>
        .ql-toolbar.ql-snow {
            border: 1px solid #e7e5e4;
            border-radius: 0.75rem 0.75rem 0 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #f5f5f4;
            position: sticky;
            top: 7.25rem;
            z-index: 15;
            transition: top 0.2s;
        }
        .ql-container.ql-snow {
            border: 1px solid #e7e5e4;
            border-top: none;
            border-radius: 0 0 0.75rem 0.75rem;
            background: #fff;
            font-size: 1rem;
        }
        .ql-container.ql-snow:focus-within {
            border-color: rgb(91 155 213 / 0.5);
            box-shadow: 0 0 0 3px rgb(91 155 213 / 0.1);
        }
        .ql-editor {
            min-height: 480px;
            line-height: 1.8;
            padding: 1.5rem;
            color: #292524;
        }
        .ql-editor.ql-blank::before {
            color: #a8a29e;
            font-style: normal;
        }
        .ql-editor h2 { font-size: 1.5rem; font-weight: 700; margin-top: 1.5rem; margin-bottom: 0.5rem; }
        .ql-editor h3 { font-size: 1.25rem; font-weight: 600; margin-top: 1.25rem; margin-bottom: 0.5rem; }
        .ql-editor blockquote {
            border-left: 3px solid #1e3a5f;
            padding-left: 1rem;
            color: #78716c;
            font-style: italic;
        }
        .ql-editor img {
            border-radius: 0.75rem;
            max-width: 100%;
            height: auto;
        }
        .ql-editor figure {
            margin: 1.5rem 0;
            text-align: center;
            position: relative;
        }
        .ql-editor figure img {
            display: block;
            margin: 0 auto;
            border-radius: 0.75rem;
            max-width: 100%;
        }
        .ql-editor figcaption {
            margin-top: 0.5rem;
            font-size: 0.8125rem;
            color: #78716c;
            font-style: italic;
            outline: none;
            cursor: pointer;
        }
        .ql-editor figure.ql-figure-selected {
            outline: 2px solid #1e3a5f;
            outline-offset: 2px;
            border-radius: 0.5rem;
        }
        .ql-editor .ql-resize-handle {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #1e3a5f;
            border: 2px solid #fff;
            border-radius: 2px;
            right: -6px;
            bottom: 18px;
            cursor: nwse-resize;
            display: none;
            box-shadow: 0 1px 4px rgba(0,0,0,.2);
        }
        .ql-editor figure.ql-figure-selected .ql-resize-handle { display: block; }
        .ql-editor a { color: #1e3a5f; text-decoration: underline; text-underline-offset: 2px; }

        .dark .ql-toolbar.ql-snow {
            background: rgba(23, 23, 22, 0.95);
            border-color: rgba(255, 255, 255, 0.08);
            border-bottom-color: rgba(255, 255, 255, 0.05);
            color: #e2e8f0;
        }
        .dark .ql-toolbar.ql-snow .ql-stroke { stroke: #e2e8f0; }
        .dark .ql-toolbar.ql-snow .ql-fill { fill: #e2e8f0; }
        .dark .ql-toolbar.ql-snow .ql-picker { color: #e2e8f0; }
        .dark .ql-toolbar.ql-snow .ql-picker-options {
            background: #171716;
            border-color: rgba(255, 255, 255, 0.1);
        }
        .dark .ql-toolbar.ql-snow .ql-picker-item,
        .dark .ql-toolbar.ql-snow .ql-picker-label { color: #e2e8f0; }
        .dark .ql-container.ql-snow {
            background: #171716;
            border-color: rgba(255, 255, 255, 0.08);
        }
        .dark .ql-editor { color: #e5e5e3; }
        .dark .ql-editor blockquote { color: #a8a29e; border-left-color: #f5f5f4; }
        .dark .ql-editor a { color: #93c5fd; }
        .dark .ql-tooltip.ql-snow {
            background: #1f1f1e;
            border-color: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
        }
        .dark .ql-tooltip.ql-snow input[type="text"] {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
        }

        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.25em 1.25em;
            padding-right: 2.25rem;
        }
    </style>
@endpush

@section('content')
    <form method="POST" action="{{ route('admin.artikel.update', $artikel) }}" enctype="multipart/form-data" id="artikel-form">
        @csrf
        @method('PUT')

        {{-- Sticky Action Header Bar --}}
        <div class="sticky top-16 z-20 -mx-5 -mt-5 sm:-mx-8 sm:-mt-8 mb-6 border-b border-stone-200/80 bg-white/95 px-4 py-2.5 backdrop-blur-md dark:border-white/[0.06] dark:bg-[#171716]/95 sm:px-8">
            <div class="flex items-center justify-between gap-3">
                {{-- Left Side: Back & Live Counters --}}
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <a href="{{ route('admin.artikel.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-stone-200 bg-white px-2.5 py-1.5 text-xs font-medium text-stone-600 transition hover:bg-stone-50 hover:text-stone-900 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:hover:bg-white/[0.08]" title="Kembali ke Daftar">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                        <span class="hidden sm:inline">Kembali</span>
                    </a>

                    <div class="hidden sm:block h-4 w-px bg-stone-200 dark:bg-white/10"></div>

                    {{-- Dynamic Status Pill --}}
                    <span id="header-status-badge" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        <span id="header-status-text">Draft</span>
                    </span>

                    {{-- Word & Reading Time Counter --}}
                    <div class="hidden md:flex items-center gap-2 text-xs text-stone-400 dark:text-stone-500">
                        <span id="live-word-count">0 kata</span>
                        <span>&middot;</span>
                        <span id="live-reading-time">~1 mnt baca</span>
                    </div>
                </div>

                {{-- Right Side: Mobile Switcher, Preview, Focus Mode & Save Button --}}
                <div class="flex items-center gap-2">
                    {{-- Mobile View Switcher (Visible only on < lg) --}}
                    <div class="flex lg:hidden rounded-lg bg-stone-100 p-0.5 dark:bg-white/[0.06]" role="tablist">
                        <button type="button" id="btn-view-editor" class="rounded-md px-2.5 py-1 text-xs font-semibold transition bg-white text-stone-900 shadow-2xs dark:bg-[#20201e] dark:text-white">
                            Editor
                        </button>
                        <button type="button" id="btn-view-settings" class="relative rounded-md px-2.5 py-1 text-xs font-semibold transition text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white">
                            <span>Pengaturan</span>
                            <span id="mobile-settings-dot" class="absolute top-1 right-1 h-1.5 w-1.5 rounded-full bg-[#1e3a5f] dark:bg-amber-400 hidden"></span>
                        </button>
                    </div>

                    {{-- Pratinjau Artikel Button --}}
                    <a href="{{ route('admin.artikel.preview', $artikel) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg border border-stone-200 bg-white px-2.5 sm:px-3 py-1.5 text-xs font-semibold text-stone-700 transition hover:bg-stone-50 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:hover:bg-white/[0.08]" title="Pratinjau Artikel di Tab Baru">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span class="hidden sm:inline">Pratinjau</span>
                    </a>

                    {{-- Desktop Focus Mode Toggle --}}
                    <button type="button" id="btn-toggle-focus" class="hidden lg:inline-flex items-center gap-1.5 rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-medium text-stone-600 transition hover:bg-stone-50 hover:text-stone-900 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:hover:bg-white/[0.08]" title="Mode Fokus Menulis">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M21 8V5a2 2 0 0 0-2-2h-3"/><path d="M3 16v3a2 2 0 0 0 2 2h3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/></svg>
                        <span id="btn-focus-label">Fokus</span>
                    </button>

                    {{-- Primary Save Button --}}
                    <button type="submit" id="btn-submit-form" class="inline-flex items-center gap-2 rounded-xl bg-[#1e3a5f] px-3.5 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-semibold text-white shadow-sm transition hover:bg-[#16304a] active:scale-[0.98] dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <span>Perbarui Artikel</span>
                        <kbd class="hidden md:inline-block rounded bg-black/20 dark:bg-black/10 px-1 py-0.2 text-[10px] text-white/90 dark:text-stone-700">Ctrl+S</kbd>
                    </button>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6 lg:flex-row lg:items-start">
            {{-- Main Writing Canvas --}}
            <div id="panel-editor" class="flex-1 min-w-0 transition-all duration-200">
                {{-- Cover Image Top Banner Quick Preview --}}
                <div id="canvas-cover-container" class="mb-4 {{ $artikel->gambar ? '' : 'hidden' }}">
                    <div class="group relative overflow-hidden rounded-2xl border border-stone-200 bg-stone-100 dark:border-white/10 dark:bg-stone-900">
                        <img id="canvas-cover-img" src="{{ $artikel->gambar ? asset('storage/' . $artikel->gambar) : '' }}" class="h-44 sm:h-64 w-full object-cover" alt="{{ $artikel->judul }}">
                        <div class="absolute inset-0 flex items-center justify-center gap-2 bg-black/40 opacity-0 transition group-hover:opacity-100">
                            <button type="button" id="btn-canvas-cover-change" class="rounded-lg bg-white/90 px-3 py-1.5 text-xs font-semibold text-stone-800 shadow hover:bg-white">
                                Ganti Gambar
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Title Field --}}
                <div class="mb-2">
                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul', $artikel->judul) }}"
                        required
                        placeholder="Judul artikel sejarah..."
                        class="w-full border-none bg-transparent font-serif text-2xl font-bold tracking-tight text-stone-900 outline-none placeholder:text-stone-300 focus:ring-0 dark:text-stone-100 dark:placeholder:text-stone-600 sm:text-3xl lg:text-4xl"
                    >
                    @error('judul')
                        <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug / Permalink Bar --}}
                <div class="mb-4 flex flex-wrap items-center gap-1.5 text-xs text-stone-400 dark:text-stone-500">
                    <span class="font-medium text-stone-500 dark:text-stone-400">URL:</span>
                    <span class="font-mono text-stone-400">{{ url('/artikel') }}/</span>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug', $artikel->slug) }}"
                        placeholder="otomatis-dari-judul"
                        class="min-w-[180px] flex-1 rounded-md border border-stone-200 bg-white px-2 py-1 font-mono text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] focus:ring-1 focus:ring-[#1e3a5f]/20 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:focus:border-stone-400"
                    >
                    <button type="button" id="btn-sync-slug" class="rounded px-2 py-1 text-[11px] font-medium text-stone-500 hover:bg-stone-100 hover:text-stone-700 dark:text-stone-400 dark:hover:bg-white/[0.05] dark:hover:text-stone-200" title="Sinkronkan dengan judul">
                        Reset dari Judul
                    </button>
                    <span class="w-full text-[11px] text-stone-400 dark:text-stone-500">Jika diubah, URL lama otomatis dialihkan (301 redirect) ke URL baru.</span>
                    @error('slug')
                        <p class="w-full mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Content Editor --}}
                <div>
                    <input id="konten" type="hidden" name="konten" value="{{ old('konten', $artikel->konten) }}">
                    <div id="editor"></div>
                    <div class="mt-2.5 flex items-center justify-between text-xs text-stone-400 dark:text-stone-500">
                        <div class="flex items-center gap-2">
                            <button type="button" id="btn-wrap-caption" class="inline-flex items-center gap-1.5 rounded-md border border-stone-200 bg-white px-2.5 py-1 text-xs font-medium text-stone-600 transition hover:bg-stone-50 dark:border-white/10 dark:bg-white/[0.04] dark:text-stone-300">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="15" x2="21" y2="15"/></svg>
                                <span>Tambah caption gambar</span>
                            </button>
                            <span class="hidden sm:inline text-[11px]">Klik gambar dulu, lalu tombol caption</span>
                        </div>
                        <div class="flex items-center gap-3 md:hidden">
                            <span id="live-word-count-mobile">0 kata</span>
                        </div>
                    </div>
                    @error('konten')
                        <p class="mt-1.5 text-xs text-red-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Inspector Panel (Right Column) --}}
            <div id="panel-settings" class="hidden lg:block w-full lg:w-80 xl:w-96 lg:sticky lg:top-28 lg:max-h-[calc(100dvh-8rem)] lg:overflow-y-auto lg:self-start space-y-4 lg:pr-1">
                {{-- Inspector Tab Navigation --}}
                <div class="flex items-center rounded-xl bg-stone-100 p-1 dark:bg-white/[0.04]" role="tablist">
                    <button type="button" data-tab-target="tab-pengaturan" class="inspector-tab-btn flex-1 rounded-lg py-1.5 text-center text-xs font-semibold transition text-stone-900 bg-white shadow-2xs dark:bg-[#20201e] dark:text-white">
                        Pengaturan
                    </button>
                    <button type="button" data-tab-target="tab-seo" class="inspector-tab-btn flex-1 rounded-lg py-1.5 text-center text-xs font-semibold transition text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white">
                        SEO & Kluster
                    </button>
                    <button type="button" data-tab-target="tab-faq" class="inspector-tab-btn flex-1 rounded-lg py-1.5 text-center text-xs font-semibold transition text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white">
                        FAQ & Referensi
                    </button>
                </div>

                {{-- TAB 1: PENGATURAN (Publikasi, Sampul, Taksonomi, Info) --}}
                <div id="tab-pengaturan" class="inspector-tab-content space-y-5">
                    {{-- Status & Publikasi Card --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Status Publikasi</h4>
                        <div>
                            <select id="status" name="status" class="custom-select w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-700 outline-none transition focus:border-[#1e3a5f] focus:ring-1 focus:ring-[#1e3a5f]/20 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200 dark:focus:border-stone-400">
                                <option value="draft" {{ old('status', $artikel->status) === 'draft' ? 'selected' : '' }}>Draft (Konsep)</option>
                                <option value="published" {{ old('status', $artikel->status) === 'published' ? 'selected' : '' }}>Published (Terbit)</option>
                                <option value="scheduled" {{ old('status', $artikel->status) === 'scheduled' ? 'selected' : '' }}>Scheduled (Terjadwal)</option>
                                <option value="archived" {{ old('status', $artikel->status) === 'archived' ? 'selected' : '' }}>Archived (Arsip)</option>
                            </select>
                        </div>

                        <div id="scheduled-at-container" class="{{ old('status', $artikel->status) === 'scheduled' ? '' : 'hidden' }} space-y-1.5 pt-1 border-t border-stone-100 dark:border-white/[0.06]">
                            <label for="published_at" class="block text-xs font-medium text-stone-600 dark:text-stone-300">Waktu Publikasi Terjadwal</label>
                            <input
                                type="datetime-local"
                                id="published_at"
                                name="published_at"
                                value="{{ old('published_at', $artikel->published_at ? $artikel->published_at->format('Y-m-d\TH:i') : '') }}"
                                class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200"
                            >
                            @error('published_at')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            <p class="text-[11px] text-stone-400">Artikel otomatis tayang saat waktu tiba.</p>
                        </div>
                    </div>

                    {{-- Gambar Sampul Card --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Gambar Sampul</h4>
                            <span class="text-[11px] text-stone-400">Maks 2MB</span>
                        </div>

                        @if ($artikel->gambar)
                            <div id="current-image" class="overflow-hidden rounded-xl border border-stone-200 dark:border-white/10">
                                <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="h-32 w-full object-cover">
                            </div>
                        @endif

                        <div id="dropzone" class="relative cursor-pointer rounded-xl border-2 border-dashed border-stone-200 bg-stone-50/50 p-4 text-center transition hover:border-[#1e3a5f]/40 hover:bg-[#1e3a5f]/5 dark:border-white/10 dark:bg-white/[0.02] dark:hover:border-white/20">
                            <input type="file" id="gambar" name="gambar" accept="image/*" class="absolute inset-0 cursor-pointer opacity-0">
                            <div class="flex flex-col items-center">
                                <svg class="h-6 w-6 text-stone-400 dark:text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                <p class="mt-1.5 text-xs font-medium text-stone-700 dark:text-stone-300">Pilih atau seret gambar baru</p>
                                <p class="text-[11px] text-stone-400">JPEG, PNG, WebP</p>
                            </div>
                        </div>

                        <div id="preview" class="hidden overflow-hidden rounded-xl border border-stone-200 dark:border-white/10">
                            <img id="preview-img" class="h-36 w-full object-cover" alt="Preview Baru">
                        </div>
                        @error('gambar')
                            <p class="text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror

                        <div class="space-y-2 pt-1 border-t border-stone-100 dark:border-white/[0.06]">
                            <div>
                                <label for="cover_alt" class="block text-xs font-medium text-stone-600 dark:text-stone-300">Alt Text <span class="font-normal text-stone-400">(Aksesibilitas)</span></label>
                                <input type="text" id="cover_alt" name="cover_alt" value="{{ old('cover_alt', $artikel->cover_alt) }}" maxlength="150" placeholder="Deskripsikan gambar sampul" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                @error('cover_alt')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="cover_caption" class="block text-xs font-medium text-stone-600 dark:text-stone-300">Caption Sampul <span class="font-normal text-stone-400">(opsional)</span></label>
                                <input type="text" id="cover_caption" name="cover_caption" value="{{ old('cover_caption', $artikel->cover_caption) }}" maxlength="255" placeholder="Kredit fotografer / sumber ilustrasi" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                @error('cover_caption')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Taksonomi (Kategori, Era, Topik) Card --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-3.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Taksonomi & Klasifikasi</h4>

                        {{-- Kategori --}}
                        <div>
                            <label for="kategori_id" class="mb-1 block text-xs font-medium text-stone-600 dark:text-stone-300">Kategori <span class="text-red-500">*</span></label>
                            <select id="kategori_id" name="kategori_id" required class="custom-select w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                <option value="">Pilih kategori artikel</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $artikel->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Era --}}
                        <div>
                            <label for="era_id" class="mb-1 block text-xs font-medium text-stone-600 dark:text-stone-300">Era Sejarah</label>
                            <select id="era_id" name="era_id" class="custom-select w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                <option value="">Pilih era (zaman)</option>
                                @foreach ($eras as $era)
                                    <option value="{{ $era->id }}" {{ old('era_id', $artikel->era_id) == $era->id ? 'selected' : '' }}>{{ $era->nama }} ({{ $era->periode }})</option>
                                @endforeach
                            </select>
                            @error('era_id')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Topik dengan Pencarian Cepat --}}
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-medium text-stone-600 dark:text-stone-300">Topik Terkait</label>
                                <span id="topik-selected-count" class="text-[11px] font-semibold text-[#1e3a5f] dark:text-blue-400">0 dipilih</span>
                            </div>

                            <div class="relative mb-2">
                                <input
                                    type="text"
                                    id="topik-search"
                                    placeholder="Filter topik..."
                                    autocomplete="off"
                                    class="w-full rounded-lg border border-stone-200 bg-white py-1.5 pl-8 pr-2.5 text-xs text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300"
                                >
                                <svg class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            </div>

                            <div id="topik-container" class="max-h-44 overflow-y-auto space-y-1 pr-1">
                                <div class="flex flex-wrap gap-1.5">
                                    @php $selectedTopiks = old('topik_ids', $artikel->topiks->pluck('id')->all()); @endphp
                                    @foreach ($topiks as $topik)
                                        <label class="topik-chip inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-stone-200 bg-white px-2.5 py-1 text-xs text-stone-600 transition hover:bg-stone-50 has-checked:border-[#1e3a5f] has-checked:bg-[#1e3a5f] has-checked:text-white dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:hover:bg-white/[0.06] dark:has-checked:border-white dark:has-checked:bg-white dark:has-checked:text-stone-900" data-name="{{ strtolower($topik->nama) }}">
                                            <input type="checkbox" name="topik_ids[]" value="{{ $topik->id }}" class="sr-only topik-checkbox" {{ in_array($topik->id, $selectedTopiks) ? 'checked' : '' }}>
                                            <span class="truncate">{{ $topik->nama }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @error('topik_ids')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Informasi Artikel Card --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-2 text-xs">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Informasi Tulisan</h4>
                        <div class="space-y-1.5 text-stone-500 dark:text-stone-400">
                            <div class="flex justify-between">
                                <span>Waktu Baca:</span>
                                <span class="font-semibold text-stone-700 dark:text-stone-200">{{ $artikel->reading_time ?? 1 }} menit</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Total Pembaca:</span>
                                <span class="font-semibold text-stone-700 dark:text-stone-200">{{ number_format($artikel->views ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Dibuat:</span>
                                <span class="text-stone-700 dark:text-stone-200">{{ $artikel->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Terakhir Diubah:</span>
                                <span class="text-stone-700 dark:text-stone-200">{{ $artikel->updated_at?->diffForHumans() ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 2: SEO & KLUSTER --}}
                <div id="tab-seo" class="inspector-tab-content hidden space-y-5">
                    {{-- Kluster & Internal Link Assistant --}}
                    @include('admin.artikel.partials.cluster-assistant')

                    {{-- Audit SEO (dari Backend Service) --}}
                    @if (! empty($seoAudit))
                        <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Audit SEO</h4>
                                <span class="text-[11px] font-semibold text-stone-400">{{ count($seoAudit) }} Pemeriksaan</span>
                            </div>
                            <div class="space-y-2 text-xs">
                                @foreach ($seoAudit as $check)
                                    <div class="flex items-start gap-2">
                                        @if ($check['level'] === 'ok')
                                            <svg class="h-4 w-4 shrink-0 text-emerald-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            <span class="text-stone-700 dark:text-stone-300">{{ $check['msg'] }}</span>
                                        @elseif ($check['level'] === 'error')
                                            <svg class="h-4 w-4 shrink-0 text-red-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                            <span class="text-red-600 dark:text-red-400 font-medium">{{ $check['msg'] }}</span>
                                        @elseif ($check['level'] === 'warn')
                                            <svg class="h-4 w-4 shrink-0 text-amber-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            <span class="text-amber-700 dark:text-amber-400">{{ $check['msg'] }}</span>
                                        @else
                                            <svg class="h-4 w-4 shrink-0 text-sky-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                            <span class="text-stone-500 dark:text-stone-400">{{ $check['msg'] }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Google SERP Live Preview --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-2.5">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Pratinjau Hasil Google</h4>
                            <div class="flex items-center gap-1 rounded-md bg-stone-100 p-0.5 dark:bg-white/[0.05]">
                                <button type="button" id="serp-view-desktop" class="rounded px-1.5 py-0.5 text-[10px] font-semibold bg-white text-stone-800 shadow-2xs dark:bg-stone-800 dark:text-stone-200">Desktop</button>
                                <button type="button" id="serp-view-mobile" class="rounded px-1.5 py-0.5 text-[10px] font-semibold text-stone-500 hover:text-stone-800 dark:text-stone-400 dark:hover:text-white">Mobile</button>
                            </div>
                        </div>

                        <div id="serp-preview-box" class="rounded-xl border border-stone-200/90 bg-stone-50/50 p-3 text-left dark:border-white/10 dark:bg-black/20">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="flex h-5 w-5 items-center justify-center rounded-full bg-stone-200 text-[9px] font-bold text-stone-700 dark:bg-stone-700 dark:text-stone-300">LH</div>
                                <div class="overflow-hidden leading-none">
                                    <span class="text-[11px] font-medium text-stone-800 dark:text-stone-200">Look at History</span>
                                    <p id="serp-url-preview" class="truncate font-mono text-[10px] text-stone-500 dark:text-stone-400">https://lookathistory.web.id/artikel/{{ $artikel->slug }}</p>
                                </div>
                            </div>
                            <h5 id="serp-title-preview" class="text-sm font-medium text-[#1a0dab] line-clamp-1 dark:text-[#8ab4f8]">
                                {{ $artikel->meta_title ?: $artikel->judul }}
                            </h5>
                            <p id="serp-desc-preview" class="mt-1 text-xs text-[#4d5156] line-clamp-2 leading-relaxed dark:text-[#bdc1c6]">
                                {{ $artikel->meta_description ?: ($artikel->ringkasan ?: 'Deskripsi artikel...') }}
                            </p>
                        </div>
                    </div>

                    {{-- Ringkasan Artikel --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="ringkasan" class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Ringkasan Artikel</label>
                            <span class="text-[10px] text-stone-400"><span id="ringkasan-count">{{ strlen(old('ringkasan', $artikel->ringkasan ?? '')) }}</span>/1000</span>
                        </div>
                        <textarea
                            id="ringkasan"
                            name="ringkasan"
                            rows="3"
                            maxlength="1000"
                            placeholder="Ringkasan singkat untuk preview dan kutipan SEO..."
                            class="w-full resize-none rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs text-stone-700 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300"
                        >{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
                        @error('ringkasan')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Detail Form SEO --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Parameter SEO</h4>

                        {{-- Fokus Keyword --}}
                        <div>
                            <label for="focus_keyword" class="mb-1 block text-xs font-medium text-stone-600 dark:text-stone-300">Kata Kunci Utama <span class="font-normal text-stone-400">(Focus Keyword)</span></label>
                            <input type="text" id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword', $artikel->focus_keyword) }}" maxlength="100" placeholder="Contoh: revolusi industri inggris" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300">
                            @error('focus_keyword')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Meta Title --}}
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label for="meta_title" class="block text-xs font-medium text-stone-600 dark:text-stone-300">Meta Title</label>
                                <span id="meta-title-count" class="text-[10px] text-stone-400 font-mono">0/60 ideal</span>
                            </div>
                            <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $artikel->meta_title) }}" maxlength="255" placeholder="Kosongkan = otomatis gunakan judul artikel" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300">
                            @error('meta_title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Meta Description --}}
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label for="meta_description" class="block text-xs font-medium text-stone-600 dark:text-stone-300">Meta Description</label>
                                <span id="meta-desc-count" class="text-[10px] text-stone-400 font-mono">0/160 ideal</span>
                            </div>
                            <textarea id="meta_description" name="meta_description" rows="3" maxlength="300" placeholder="Kosongkan = otomatis gunakan ringkasan artikel" class="w-full resize-none rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300">{{ old('meta_description', $artikel->meta_description) }}</textarea>
                            @error('meta_description')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Meta Keywords --}}
                        <div>
                            <label for="meta_keywords" class="mb-1 block text-xs font-medium text-stone-600 dark:text-stone-300">Meta Keywords <span class="font-normal text-stone-400">(koma)</span></label>
                            <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $artikel->meta_keywords) }}" maxlength="255" placeholder="sejarah, revolusi, inggris" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300">
                        </div>

                        {{-- Canonical URL --}}
                        <div>
                            <label for="canonical_url" class="mb-1 block text-xs font-medium text-stone-600 dark:text-stone-300">Canonical URL <span class="font-normal text-stone-400">(opsional)</span></label>
                            <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $artikel->canonical_url) }}" placeholder="https://..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300">
                        </div>

                        {{-- Noindex --}}
                        <label class="flex items-center gap-2 cursor-pointer pt-1 border-t border-stone-100 dark:border-white/[0.06]">
                            <input type="checkbox" name="noindex" value="1" {{ old('noindex', $artikel->noindex) ? 'checked' : '' }} class="h-4 w-4 rounded border-stone-300 text-[#1e3a5f] focus:ring-[#1e3a5f]/20">
                            <span class="text-xs text-stone-600 dark:text-stone-300">Noindex (cegah halaman diindeks Google)</span>
                        </label>
                    </div>
                </div>

                {{-- TAB 3: FAQ --}}
                <div id="tab-faq" class="inspector-tab-content hidden space-y-4">
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">FAQ Schema</h4>
                                <p class="text-[11px] text-stone-400">Tampil sebagai accordion & skema FAQ Google</p>
                            </div>
                            <button type="button" id="faq-add" class="inline-flex items-center gap-1 rounded-lg bg-[#1e3a5f]/10 px-2.5 py-1 text-xs font-semibold text-[#1e3a5f] hover:bg-[#1e3a5f]/20 dark:bg-white/10 dark:text-white dark:hover:bg-white/20">
                                + Tambah FAQ
                            </button>
                        </div>

                        <div id="faq-list" class="space-y-3">
                            @php $oldFaq = old('faq', $artikel->faq ?? []); @endphp
                            @forelse ($oldFaq as $i => $f)
                                <div class="faq-row rounded-xl border border-stone-200 bg-stone-50/50 p-3 dark:border-white/10 dark:bg-white/[0.02] space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-stone-500">FAQ #{{ $i + 1 }}</span>
                                        <button type="button" class="faq-remove text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                                    </div>
                                    <input type="text" name="faq[{{ $i }}][question]" value="{{ $f['question'] ?? '' }}" placeholder="Pertanyaan..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                    <textarea name="faq[{{ $i }}][answer]" rows="2" placeholder="Jawaban..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">{{ $f['answer'] ?? '' }}</textarea>
                                </div>
                            @empty
                                <div id="faq-empty-state" class="py-8 text-center text-xs text-stone-400">
                                    Belum ada FAQ. Klik "+ Tambah FAQ" di atas jika diperlukan.
                                </div>
                            @endforelse
                        </div>

                        @error('faq')<p class="text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        @error('faq.*.question')<p class="text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        @error('faq.*.answer')<p class="text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                    </div>

                    {{-- Card Referensi --}}
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-2xs dark:border-white/[0.06] dark:bg-[#171716] space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Daftar Referensi</h4>
                                <p class="text-[11px] text-stone-400">Sumber rujukan akademis / sejarah & schema citation</p>
                            </div>
                            <button type="button" id="ref-add" class="inline-flex items-center gap-1 rounded-lg bg-[#1e3a5f]/10 px-2.5 py-1 text-xs font-semibold text-[#1e3a5f] hover:bg-[#1e3a5f]/20 dark:bg-white/10 dark:text-white dark:hover:bg-white/20">
                                + Tambah Referensi
                            </button>
                        </div>

                        <div id="ref-list" class="space-y-3">
                            @php $oldRefs = old('references', $artikel->references ?? []); @endphp
                            @forelse ($oldRefs as $i => $r)
                                <div class="ref-row rounded-xl border border-stone-200 bg-stone-50/50 p-3 dark:border-white/10 dark:bg-white/[0.02] space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-stone-500">Referensi #{{ $i + 1 }}</span>
                                        <button type="button" class="ref-remove text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                                    </div>
                                    <input type="text" name="references[{{ $i }}][title]" value="{{ $r['title'] ?? '' }}" placeholder="Judul buku, jurnal, atau arsip..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                    <input type="url" name="references[{{ $i }}][url]" value="{{ $r['url'] ?? '' }}" placeholder="URL rujukan (opsional)..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                </div>
                            @empty
                                <div id="ref-empty-state" class="py-8 text-center text-xs text-stone-400">
                                    Belum ada referensi. Klik "+ Tambah Referensi" di atas jika ada sumber rujukan.
                                </div>
                            @endforelse
                        </div>

                        @error('references')<p class="text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        @error('references.*.title')<p class="text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        @error('references.*.url')<p class="text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>
    </form>

    @include('admin.artikel.partials.smart-link-modal')
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Quill Custom Blot for Figures & Images
            const BlockEmbed = Quill.import('blots/block/embed');
            class FigureBlot extends BlockEmbed {
                static create(value) {
                    const node = super.create();
                    const img = document.createElement('img');
                    img.setAttribute('src', value.src);
                    if (value.caption) img.setAttribute('alt', value.caption);
                    if (value.width) img.style.width = value.width;
                    node.appendChild(img);
                    const cap = document.createElement('figcaption');
                    cap.innerText = value.caption || '';
                    node.appendChild(cap);
                    return node;
                }
                static value(node) {
                    const img = node.querySelector('img');
                    return {
                        src: img?.getAttribute('src') || '',
                        caption: node.querySelector('figcaption')?.innerText || '',
                        width: img?.style.width || ''
                    };
                }
            }
            FigureBlot.blotName = 'figure';
            FigureBlot.tagName = 'figure';
            Quill.register(FigureBlot);

            // 2. Initialize Quill
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Mulai menulis artikel sejarah yang mendalam...',
                modules: {
                    toolbar: [
                        [{ header: [2, 3, 4, false] }],
                        [{ font: [] }],
                        [{ size: ['small', false, 'large', 'huge'] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ color: [] }, { background: [] }],
                        ['blockquote', 'code-block'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{ script: 'sub' }, { script: 'super' }],
                        [{ indent: '-1' }, { indent: '+1' }],
                        [{ align: [false, 'center', 'right', 'justify'] }],
                        ['link', 'image', 'video'],
                        ['clean'],
                    ],
                },
            });
            window.quill = quill;

            const konten = document.getElementById('konten');
            if (konten && konten.value) {
                quill.setContents(quill.clipboard.convert({ html: konten.value }));
            }

            // Word Count & Reading Time Tracker
            function updateWordCount() {
                const text = quill.getText().trim();
                const words = text ? text.split(/\s+/).filter(Boolean).length : 0;
                const minutes = Math.max(1, Math.ceil(words / 200));

                const wordText = words.toLocaleString('id-ID') + ' kata';
                const timeText = '~' + minutes + ' mnt baca';

                const wcEl = document.getElementById('live-word-count');
                const rtEl = document.getElementById('live-reading-time');
                const wcMobile = document.getElementById('live-word-count-mobile');

                if (wcEl) wcEl.textContent = wordText;
                if (rtEl) rtEl.textContent = timeText;
                if (wcMobile) wcMobile.textContent = wordText;
            }

            quill.on('text-change', function() {
                konten.value = quill.root.innerHTML;
                updateWordCount();
            });
            updateWordCount();

            // Submit sync
            const artikelForm = document.getElementById('artikel-form');
            artikelForm.addEventListener('submit', function() {
                konten.value = quill.root.innerHTML;
            });

            // Global Ctrl+S / Cmd+S Listener
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
                    e.preventDefault();
                    konten.value = quill.root.innerHTML;
                    if (artikelForm.requestSubmit) {
                        artikelForm.requestSubmit();
                    } else {
                        artikelForm.submit();
                    }
                }
            });

            // Click figcaption to edit caption directly
            quill.root.addEventListener('click', function(e) {
                const cap = e.target.closest('figcaption');
                if (cap && cap.closest('figure')) {
                    e.preventDefault();
                    e.stopPropagation();
                    const fig = cap.closest('figure');
                    const img = fig.querySelector('img');
                    const oldCap = cap.innerText;
                    const nextCap = prompt('Edit caption gambar:', oldCap);
                    if (nextCap === null) return;
                    cap.innerText = nextCap;
                    if (img) img.setAttribute('alt', nextCap);
                    konten.value = quill.root.innerHTML;
                }
            });

            // Resize handle for figures
            let selFig = null, startX = 0, startW = 0;
            function ensureHandle(fig) {
                if (!fig.querySelector('.ql-resize-handle')) {
                    const h = document.createElement('span');
                    h.className = 'ql-resize-handle';
                    fig.appendChild(h);
                    h.addEventListener('mousedown', function(ev) {
                        ev.preventDefault();
                        const img = fig.querySelector('img');
                        startX = ev.clientX;
                        startW = img.offsetWidth;
                        selFig = fig;
                        document.addEventListener('mousemove', onDrag);
                        document.addEventListener('mouseup', stopDrag);
                    });
                }
            }
            function onDrag(ev) {
                if (!selFig) return;
                const img = selFig.querySelector('img');
                const dx = ev.clientX - startX;
                const maxW = selFig.parentElement.offsetWidth;
                const newW = Math.max(120, Math.min(maxW, startW + dx));
                img.style.width = newW + 'px';
            }
            function stopDrag() {
                document.removeEventListener('mousemove', onDrag);
                document.removeEventListener('mouseup', stopDrag);
                konten.value = quill.root.innerHTML;
                selFig = null;
            }
            quill.root.addEventListener('click', function(e) {
                const fig = e.target.closest('figure');
                if (fig && e.target.tagName === 'IMG') {
                    document.querySelectorAll('.ql-editor figure.ql-figure-selected').forEach(f => f.classList.remove('ql-figure-selected'));
                    fig.classList.add('ql-figure-selected');
                    ensureHandle(fig);
                } else if (!e.target.closest('figure')) {
                    document.querySelectorAll('.ql-editor figure.ql-figure-selected').forEach(f => f.classList.remove('ql-figure-selected'));
                }
            });

            // Upload & Insert Image helper
            function uploadAndInsertImage(file) {
                const range = quill.getSelection(true) || { index: quill.getLength(), length: 0 };
                const form = new FormData();
                form.append('file', file);
                form.append('_token', '{{ csrf_token() }}');

                fetch('{{ route("admin.upload.store") }}', {
                    method: 'POST',
                    body: form,
                })
                .then(res => res.json())
                .then(data => {
                    const caption = prompt('Caption gambar (opsional):', '') || '';
                    quill.insertEmbed(range.index, 'figure', { src: data.url, caption: caption });
                    quill.setSelection(range.index + 1, 0);
                    konten.value = quill.root.innerHTML;
                })
                .catch(() => alert('Gagal mengunggah gambar.'));
            }

            quill.getModule('toolbar').addHandler('image', function() {
                const input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/*';
                input.onchange = function() {
                    if (input.files && input.files[0]) {
                        uploadAndInsertImage(input.files[0]);
                    }
                };
                input.click();
            });

            quill.root.addEventListener('paste', function(e) {
                const clipboardData = e.clipboardData || window.clipboardData;
                if (!clipboardData || !clipboardData.items) return;
                for (let i = 0; i < clipboardData.items.length; i++) {
                    const item = clipboardData.items[i];
                    if (item.type.indexOf('image') !== -1) {
                        e.preventDefault();
                        const file = item.getAsFile();
                        if (file) uploadAndInsertImage(file);
                        break;
                    }
                }
            });

            quill.root.addEventListener('drop', function(e) {
                if (!e.dataTransfer || !e.dataTransfer.files || !e.dataTransfer.files.length) return;
                const file = e.dataTransfer.files[0];
                if (file && file.type.indexOf('image') !== -1) {
                    e.preventDefault();
                    uploadAndInsertImage(file);
                }
            });

            // Caption wrap button helper
            function wrapCaption() {
                const sel = window.getSelection();
                let img = null;
                if (sel && sel.anchorNode) {
                    const el = sel.anchorNode.nodeType === 1 ? sel.anchorNode : sel.anchorNode.parentElement;
                    img = el?.closest?.('.ql-editor')?.querySelector('img:focus') || el?.querySelector?.('img') || (document.activeElement?.tagName === 'IMG' ? document.activeElement : null);
                    if (!img) img = sel.anchorNode.parentElement?.closest?.('.ql-editor')?.querySelector('img');
                }
                if (!img) img = quill.root.querySelector('img:not(figure img)');
                if (!img) return alert('Klik gambar yang ingin diberi caption terlebih dahulu.');
                if (img.closest('figure')) return alert('Gambar ini sudah memiliki caption. Klik caption langsung untuk mengedit.');

                const oldAlt = img.getAttribute('alt') || '';
                const caption = prompt('Tulis caption:', oldAlt);
                if (caption === null) return;
                const range = quill.getSelection(true);
                const src = img.getAttribute('src');
                try {
                    const blot = Quill.find(img);
                    const idx = blot ? quill.getIndex(blot) : range.index;
                    quill.deleteText(idx, 1);
                    quill.insertEmbed(idx, 'figure', { src: src, caption: caption });
                    quill.setSelection(idx + 1, 0);
                } catch (err) {
                    const fig = document.createElement('figure');
                    fig.innerHTML = '<img src="' + src + '" alt="' + caption.replaceAll('"', '&quot;') + '"><figcaption>' + caption + '</figcaption>';
                    img.replaceWith(fig);
                    konten.value = quill.root.innerHTML;
                }
            }
            document.getElementById('btn-wrap-caption')?.addEventListener('click', wrapCaption);

            // 3. Tab Switching in Inspector Panel
            const tabButtons = document.querySelectorAll('.inspector-tab-btn');
            const tabContents = document.querySelectorAll('.inspector-tab-content');

            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.dataset.tabTarget;

                    tabButtons.forEach(b => {
                        b.classList.remove('bg-white', 'text-stone-900', 'shadow-2xs', 'dark:bg-[#20201e]', 'dark:text-white');
                        b.classList.add('text-stone-600', 'dark:text-stone-400');
                    });
                    this.classList.add('bg-white', 'text-stone-900', 'shadow-2xs', 'dark:bg-[#20201e]', 'dark:text-white');
                    this.classList.remove('text-stone-600', 'dark:text-stone-400');

                    tabContents.forEach(content => {
                        content.classList.toggle('hidden', content.id !== targetId);
                    });
                });
            });

            // 4. Mobile View Switcher (Editor vs Pengaturan)
            const btnViewEditor = document.getElementById('btn-view-editor');
            const btnViewSettings = document.getElementById('btn-view-settings');
            const panelEditor = document.getElementById('panel-editor');
            const panelSettings = document.getElementById('panel-settings');

            if (btnViewEditor && btnViewSettings) {
                btnViewEditor.addEventListener('click', function() {
                    panelEditor.classList.remove('hidden');
                    panelSettings.classList.add('hidden');
                    panelSettings.classList.remove('block');

                    btnViewEditor.classList.add('bg-white', 'text-stone-900', 'shadow-2xs', 'dark:bg-[#20201e]', 'dark:text-white');
                    btnViewEditor.classList.remove('text-stone-600', 'dark:text-stone-400');
                    btnViewSettings.classList.remove('bg-white', 'text-stone-900', 'shadow-2xs', 'dark:bg-[#20201e]', 'dark:text-white');
                    btnViewSettings.classList.add('text-stone-600', 'dark:text-stone-400');
                });

                btnViewSettings.addEventListener('click', function() {
                    panelEditor.classList.add('hidden');
                    panelSettings.classList.remove('hidden');
                    panelSettings.classList.add('block');

                    btnViewSettings.classList.add('bg-white', 'text-stone-900', 'shadow-2xs', 'dark:bg-[#20201e]', 'dark:text-white');
                    btnViewSettings.classList.remove('text-stone-600', 'dark:text-stone-400');
                    btnViewEditor.classList.remove('bg-white', 'text-stone-900', 'shadow-2xs', 'dark:bg-[#20201e]', 'dark:text-white');
                    btnViewEditor.classList.add('text-stone-600', 'dark:text-stone-400');
                });
            }

            // 5. Desktop Focus Mode Toggle
            const btnToggleFocus = document.getElementById('btn-toggle-focus');
            const btnFocusLabel = document.getElementById('btn-focus-label');
            let isFocusMode = false;

            if (btnToggleFocus) {
                btnToggleFocus.addEventListener('click', function() {
                    isFocusMode = !isFocusMode;
                    if (isFocusMode) {
                        panelSettings.classList.add('lg:hidden');
                        btnFocusLabel.textContent = 'Keluar Fokus';
                        btnToggleFocus.classList.add('bg-[#1e3a5f]/10', 'text-[#1e3a5f]', 'dark:bg-white/10', 'dark:text-white');
                    } else {
                        panelSettings.classList.remove('lg:hidden');
                        btnFocusLabel.textContent = 'Fokus';
                        btnToggleFocus.classList.remove('bg-[#1e3a5f]/10', 'text-[#1e3a5f]', 'dark:bg-white/10', 'dark:text-white');
                    }
                });
            }

            // 6. Dynamic Header Status Badge
            const statusSelect = document.getElementById('status');
            const headerBadge = document.getElementById('header-status-badge');
            const headerText = document.getElementById('header-status-text');
            const scheduleContainer = document.getElementById('scheduled-at-container');

            function updateStatusBadge() {
                const val = statusSelect ? statusSelect.value : 'draft';
                if (!headerBadge || !headerText) return;

                if (val === 'published') {
                    headerBadge.className = 'inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300';
                    headerText.textContent = 'Terbit';
                } else if (val === 'scheduled') {
                    headerBadge.className = 'inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-700 dark:bg-sky-950/40 dark:text-sky-300';
                    headerText.textContent = 'Terjadwal';
                } else if (val === 'archived') {
                    headerBadge.className = 'inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-semibold text-stone-600 dark:bg-stone-800 dark:text-stone-300';
                    headerText.textContent = 'Arsip';
                } else {
                    headerBadge.className = 'inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-950/40 dark:text-amber-300';
                    headerText.textContent = 'Draft';
                }

                if (scheduleContainer) {
                    scheduleContainer.classList.toggle('hidden', val !== 'scheduled');
                }
            }
            statusSelect?.addEventListener('change', updateStatusBadge);
            updateStatusBadge();

            // 7. Cover Image Drag & Drop and Preview Sync
            const gambarInput = document.getElementById('gambar');
            const preview = document.getElementById('preview');
            const previewImg = document.getElementById('preview-img');
            const canvasContainer = document.getElementById('canvas-cover-container');
            const canvasImg = document.getElementById('canvas-cover-img');
            const btnCanvasChange = document.getElementById('btn-canvas-cover-change');

            function handleCoverFile(file) {
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImg) previewImg.src = e.target.result;
                    if (preview) preview.classList.remove('hidden');
                    if (canvasImg) canvasImg.src = e.target.result;
                    if (canvasContainer) canvasContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }

            gambarInput?.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) handleCoverFile(e.target.files[0]);
            });

            btnCanvasChange?.addEventListener('click', () => gambarInput?.click());

            // 8. Slug Generator & Synchronization
            const judulInput = document.getElementById('judul');
            const slugInput = document.getElementById('slug');
            const btnSyncSlug = document.getElementById('btn-sync-slug');
            let isSlugEditedManually = Boolean(slugInput && slugInput.value.trim() !== '');

            function slugify(text) {
                return text.toString().toLowerCase().trim()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }

            judulInput?.addEventListener('input', function() {
                if (!isSlugEditedManually && slugInput) {
                    slugInput.value = slugify(this.value);
                }
                updateSerpPreview();
            });

            slugInput?.addEventListener('input', function() {
                isSlugEditedManually = this.value.trim() !== '';
                updateSerpPreview();
            });

            btnSyncSlug?.addEventListener('click', function() {
                if (judulInput && slugInput) {
                    slugInput.value = slugify(judulInput.value);
                    isSlugEditedManually = false;
                    updateSerpPreview();
                }
            });

            // 9. Topic Search Filter & Selected Counter
            const topikSearch = document.getElementById('topik-search');
            const topikChips = document.querySelectorAll('.topik-chip');
            const topikCheckboxes = document.querySelectorAll('.topik-checkbox');
            const topikCountEl = document.getElementById('topik-selected-count');

            function updateTopicCount() {
                const checkedCount = document.querySelectorAll('.topik-checkbox:checked').length;
                if (topikCountEl) topikCountEl.textContent = checkedCount + ' dipilih';
            }

            topikCheckboxes.forEach(cb => cb.addEventListener('change', updateTopicCount));
            updateTopicCount();

            topikSearch?.addEventListener('input', function() {
                const q = this.value.toLowerCase().trim();
                topikChips.forEach(chip => {
                    const name = chip.dataset.name || '';
                    chip.style.display = name.includes(q) ? 'inline-flex' : 'none';
                });
            });

            // 10. Live SERP Preview & SEO Counters
            const ringkasanInput = document.getElementById('ringkasan');
            const ringkasanCount = document.getElementById('ringkasan-count');
            const metaTitleInput = document.getElementById('meta_title');
            const metaTitleCount = document.getElementById('meta-title-count');
            const metaDescInput = document.getElementById('meta_description');
            const metaDescCount = document.getElementById('meta-desc-count');

            const serpTitlePreview = document.getElementById('serp-title-preview');
            const serpDescPreview = document.getElementById('serp-desc-preview');
            const serpUrlPreview = document.getElementById('serp-url-preview');

            function updateSerpPreview() {
                const title = (metaTitleInput?.value.trim() || judulInput?.value.trim() || 'Judul artikel');
                const desc = (metaDescInput?.value.trim() || ringkasanInput?.value.trim() || 'Deskripsi atau ringkasan artikel akan tampil di sini.');
                const slug = slugInput?.value.trim() || '{{ $artikel->slug }}';

                if (serpTitlePreview) serpTitlePreview.textContent = title;
                if (serpDescPreview) serpDescPreview.textContent = desc;
                if (serpUrlPreview) serpUrlPreview.textContent = 'https://lookathistory.web.id/artikel/' + slug;
            }

            function setCounter(el, countEl, min, max) {
                if (!el || !countEl) return;
                const n = el.value.length;
                countEl.textContent = `${n}/${max} ideal`;
                if (n === 0) {
                    countEl.style.color = '';
                } else if (n < min || n > max) {
                    countEl.style.color = '#d97706';
                } else {
                    countEl.style.color = '#16a34a';
                }
            }

            ringkasanInput?.addEventListener('input', function() {
                if (ringkasanCount) ringkasanCount.textContent = this.value.length;
                updateSerpPreview();
            });
            metaTitleInput?.addEventListener('input', function() {
                setCounter(metaTitleInput, metaTitleCount, 30, 60);
                updateSerpPreview();
            });
            metaDescInput?.addEventListener('input', function() {
                setCounter(metaDescInput, metaDescCount, 120, 160);
                updateSerpPreview();
            });

            setCounter(metaTitleInput, metaTitleCount, 30, 60);
            setCounter(metaDescInput, metaDescCount, 120, 160);
            updateSerpPreview();

            // SERP Desktop vs Mobile toggle
            const serpViewDesktop = document.getElementById('serp-view-desktop');
            const serpViewMobile = document.getElementById('serp-view-mobile');
            const serpBox = document.getElementById('serp-preview-box');

            serpViewDesktop?.addEventListener('click', function() {
                serpBox.className = 'rounded-xl border border-stone-200/90 bg-stone-50/50 p-3 text-left dark:border-white/10 dark:bg-black/20';
                this.classList.add('bg-white', 'text-stone-800', 'shadow-2xs', 'dark:bg-stone-800', 'dark:text-stone-200');
                this.classList.remove('text-stone-500', 'dark:text-stone-400');
                serpViewMobile.classList.remove('bg-white', 'text-stone-800', 'shadow-2xs', 'dark:bg-stone-800', 'dark:text-stone-200');
                serpViewMobile.classList.add('text-stone-500', 'dark:text-stone-400');
            });

            serpViewMobile?.addEventListener('click', function() {
                serpBox.className = 'rounded-xl border border-stone-200/90 bg-white p-3 text-left shadow-sm max-w-[280px] mx-auto dark:border-white/10 dark:bg-black/40';
                this.classList.add('bg-white', 'text-stone-800', 'shadow-2xs', 'dark:bg-stone-800', 'dark:text-stone-200');
                this.classList.remove('text-stone-500', 'dark:text-stone-400');
                serpViewDesktop.classList.remove('bg-white', 'text-stone-800', 'shadow-2xs', 'dark:bg-stone-800', 'dark:text-stone-200');
                serpViewDesktop.classList.add('text-stone-500', 'dark:text-stone-400');
            });

            // 11. FAQ Builder
            const faqList = document.getElementById('faq-list');
            const faqAdd = document.getElementById('faq-add');
            const faqEmptyState = document.getElementById('faq-empty-state');

            function getFaqCount() {
                return faqList ? faqList.querySelectorAll('.faq-row').length : 0;
            }

            function addFaqRow(q = '', a = '') {
                if (!faqList) return;
                const i = getFaqCount();
                if (i >= 20) return alert('Maksimal 20 item FAQ.');

                if (faqEmptyState) faqEmptyState.remove();

                const div = document.createElement('div');
                div.className = 'faq-row rounded-xl border border-stone-200 bg-stone-50/50 p-3 dark:border-white/10 dark:bg-white/[0.02] space-y-2';
                div.innerHTML = `
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-stone-500">FAQ #${i + 1}</span>
                        <button type="button" class="faq-remove text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                    </div>
                    <input type="text" name="faq[${i}][question]" value="${q.replaceAll('"', '&quot;')}" placeholder="Pertanyaan..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                    <textarea name="faq[${i}][answer]" rows="2" placeholder="Jawaban..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">${a}</textarea>
                `;
                faqList.appendChild(div);
            }

            faqAdd?.addEventListener('click', () => addFaqRow());
            faqList?.addEventListener('click', function(e) {
                if (e.target.classList.contains('faq-remove')) {
                    e.target.closest('.faq-row').remove();
                    if (getFaqCount() === 0 && faqList) {
                        faqList.innerHTML = '<div id="faq-empty-state" class="py-8 text-center text-xs text-stone-400">Belum ada FAQ. Klik "+ Tambah FAQ" di atas jika diperlukan.</div>';
                    }
                }
            });

            // 12. References Builder
            const refList = document.getElementById('ref-list');
            const refAdd = document.getElementById('ref-add');
            const refEmptyState = document.getElementById('ref-empty-state');

            function getRefCount() {
                return refList ? refList.querySelectorAll('.ref-row').length : 0;
            }

            function addRefRow(t = '', u = '') {
                if (!refList) return;
                const i = getRefCount();
                if (i >= 20) return alert('Maksimal 20 item referensi.');

                if (refEmptyState) refEmptyState.remove();

                const div = document.createElement('div');
                div.className = 'ref-row rounded-xl border border-stone-200 bg-stone-50/50 p-3 dark:border-white/10 dark:bg-white/[0.02] space-y-2';
                div.innerHTML = `
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-stone-500">Referensi #${i + 1}</span>
                        <button type="button" class="ref-remove text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                    </div>
                    <input type="text" name="references[${i}][title]" value="${t.replaceAll('"', '&quot;')}" placeholder="Judul buku, jurnal, atau arsip..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                    <input type="url" name="references[${i}][url]" value="${u.replaceAll('"', '&quot;')}" placeholder="URL rujukan (opsional)..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs text-stone-700 outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                `;
                refList.appendChild(div);
            }

            refAdd?.addEventListener('click', () => addRefRow());
            refList?.addEventListener('click', function(e) {
                if (e.target.classList.contains('ref-remove')) {
                    e.target.closest('.ref-row').remove();
                    if (getRefCount() === 0 && refList) {
                        refList.innerHTML = '<div id="ref-empty-state" class="py-8 text-center text-xs text-stone-400">Belum ada referensi. Klik "+ Tambah Referensi" di atas jika ada sumber rujukan.</div>';
                    }
                }
            });
        });
    </script>

    @include('admin.artikel.partials.cluster-scripts')
@endpush
