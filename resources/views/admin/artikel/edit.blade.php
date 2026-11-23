@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
    <style>
        /* Quill - Editor */
        .ql-toolbar.ql-snow {
            border: 1px solid #e7e5e4;
            border-radius: 0.75rem 0.75rem 0 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: none;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .ql-toolbar.ql-snow::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -4px;
            height: 4px;
            background: linear-gradient(to bottom, rgba(0,0,0,0.04), transparent);
            pointer-events: none;
        }
        .ql-container.ql-snow {
            border: 1px solid #e7e5e4;
            border-radius: 0 0 0.75rem 0.75rem;
            background: #fff;
            font-size: 0.9375rem;
        }
        .ql-container.ql-snow:focus-within {
            border-color: rgb(91 155 213 / 0.5);
            box-shadow: 0 0 0 3px rgb(91 155 213 / 0.1);
        }
        .ql-editor {
            min-height: 400px;
            line-height: 1.75;
            padding: 1.25rem 1.5rem;
            color: #44403c;
        }
        .ql-editor.ql-blank::before {
            color: #a8a29e;
            font-style: normal;
        }
        .ql-editor h1 { font-size: 1.5rem; font-weight: 700; }
        .ql-editor h2 { font-size: 1.25rem; font-weight: 700; }
        .ql-editor h3 { font-size: 1.125rem; font-weight: 600; }
        .ql-editor blockquote {
            border-left: 3px solid rgb(91 155 213 / 0.3);
            padding-left: 1rem;
            color: #78716c;
            font-style: italic;
        }
        .ql-editor img {
            border-radius: 0.75rem;
            max-width: 100%;
            height: auto;
        }
        .ql-editor .ql-align-center img,
        .ql-editor img.ql-align-center { display: block; margin-left: auto; margin-right: auto; }
        .ql-editor p.ql-align-center { text-align: center; }
        .ql-editor figure {
            margin: 1.5rem 0;
            text-align: center;
        }
        .ql-editor figure img {
            display: block;
            margin: 0 auto;
            border-radius: 0.75rem;
            max-width: 100%;
        }
        .ql-editor figcaption {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: #78716c;
            font-style: italic;
            outline: none;
            min-height: 1em;
            cursor: pointer;
        }
        .ql-editor figure figcaption:empty::before {
            content: 'Klik untuk tulis caption...';
            color: #a8a29e;
        }
        .ql-editor figure { position: relative; }
        .ql-editor figure.ql-figure-selected { outline: 2px solid #a8a29e; outline-offset: 2px; border-radius: 0.5rem; }
        .ql-editor .ql-resize-handle {
            position: absolute; width: 12px; height: 12px; background: #a8a29e; border: 2px solid #fff; border-radius: 2px;
            right: -6px; bottom: 18px; cursor: nwse-resize; display: none; box-shadow: 0 1px 4px rgba(0,0,0,.2);
        }
        .ql-editor figure.ql-figure-selected .ql-resize-handle { display: block; }
        .ql-editor a { color: #1e3a5f; }


            .dark .ql-toolbar.ql-snow {
                background: rgba(23, 23, 22, 0.9);
                border-color: rgba(255, 255, 255, 0.1);
                color: #e2e8f0;
            }

            .dark .ql-toolbar.ql-snow .ql-stroke { stroke: #e2e8f0; }

            .dark .ql-toolbar.ql-snow .ql-fill { fill: #e2e8f0; }

            .dark .ql-toolbar.ql-snow .ql-picker { color: #e2e8f0; }

            .dark .ql-toolbar.ql-snow .ql-picker-options {
                background: #171716;
                border-color: rgba(255, 255, 255, 0.1);
            }
            .ql-toolbar.ql-snow .ql-picker-item,

            .dark .ql-toolbar.ql-snow .ql-picker-label { color: #e2e8f0; }
            .ql-toolbar.ql-snow button:hover .ql-stroke,
            .ql-toolbar.ql-snow button.ql-active .ql-stroke,
            .ql-toolbar.ql-snow .ql-picker-label:hover .ql-stroke,

            .dark .ql-toolbar.ql-snow .ql-picker.ql-expanded .ql-stroke { stroke: #e5e5e3; }
            .ql-toolbar.ql-snow button:hover .ql-fill,
            .ql-toolbar.ql-snow button.ql-active .ql-fill,
            .ql-toolbar.ql-snow .ql-picker-label:hover .ql-fill,

            .dark .ql-toolbar.ql-snow .ql-picker.ql-expanded .ql-fill { fill: #e5e5e3; }
            .ql-toolbar.ql-snow button:hover,
            .ql-toolbar.ql-snow button.ql-active,
            .ql-toolbar.ql-snow .ql-picker-label:hover,

            .dark .ql-toolbar.ql-snow .ql-picker.ql-expanded .ql-picker-label { color: #e5e5e3; }

            .dark .ql-toolbar.ql-snow .ql-picker-item:hover { color: #ffffff; }

            .dark .ql-container.ql-snow {
                background: #1a202c;
                border-color: rgba(255, 255, 255, 0.1);
            }

            .dark .ql-editor { color: #e2e8f0; }

            .dark .ql-editor blockquote { color: #a8a29e; }

            .dark .ql-editor a { color: #f5f5f4; }

            .dark .ql-tooltip.ql-snow {
                background: #171716;
                border-color: rgba(255, 255, 255, 0.1);
                color: #e2e8f0;
            }

            .dark .ql-tooltip.ql-snow input[type="text"] {
                background: rgba(255, 255, 255, 0.04);
                border-color: rgba(255, 255, 255, 0.1);
                color: #e2e8f0;
            }

            .dark .ql-tooltip.ql-snow .ql-action { color: #e5e5e3; }

        /* Custom select styling */
        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }
    </style>
@endpush

@section('content')
    <form method="POST" action="{{ route('admin.artikel.update', $artikel) }}" enctype="multipart/form-data" id="artikel-form">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-8 lg:flex-row lg:items-start">
            {{-- Main Writing Area --}}
            <div class="flex-1 min-w-0">
                {{-- Back link --}}
                <a href="{{ route('admin.artikel.index') }}" class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-stone-400 transition hover:text-stone-600 dark:hover:text-stone-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    Kembali
                </a>

                {{-- Title --}}
                <div class="mb-2">
                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul', $artikel->judul) }}"
                        required
                        placeholder="Judul artikel"
                        class="w-full border-none bg-transparent text-2xl font-bold tracking-tight text-stone-800 outline-none placeholder:text-stone-300 focus:ring-0 dark:text-stone-100 dark:placeholder:text-stone-600 md:text-3xl"
                    >
                    @error('judul')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug / Permalink --}}
                <div class="mb-4 flex flex-wrap items-center gap-1.5 text-xs text-stone-400 dark:text-stone-500">
                    <span class="font-medium text-stone-500 dark:text-stone-400">URL:</span>
                    <span class="font-mono text-stone-400">{{ url('/artikel') }}/</span>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug', $artikel->slug) }}"
                        placeholder="otomatis-dari-judul"
                        class="min-w-[200px] flex-1 rounded-md border border-stone-200 bg-white px-2 py-1 font-mono text-xs text-stone-700 outline-none transition focus:border-[#1e3a5f] focus:ring-1 focus:ring-[#1e3a5f]/20 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:focus:border-stone-400"
                    >
                    <button type="button" id="btn-sync-slug" class="rounded px-2 py-1 text-[11px] font-medium text-stone-500 hover:bg-stone-100 hover:text-stone-700 dark:text-stone-400 dark:hover:bg-white/[0.05] dark:hover:text-stone-200" title="Sinkronkan dengan judul">
                        Reset dari Judul
                    </button>
                    <span class="w-full text-[11px] text-stone-400 dark:text-stone-500">Jika diubah, URL lama otomatis dialihkan (301 redirect) ke URL baru.</span>
                    @error('slug')
                        <p class="w-full mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Divider --}}
                <div class="mb-6 h-px bg-stone-200/60 dark:bg-white/[0.06]"></div>

                {{-- Content Editor --}}
                <div>
                    <input id="konten" type="hidden" name="konten" value="{{ old('konten', $artikel->konten) }}">
                    <div id="editor"></div>
                    <div class="mt-2 flex items-center gap-3">
                        <button type="button" id="btn-wrap-caption" class="rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-medium text-stone-600 transition hover:bg-stone-50 dark:border-white/10 dark:bg-white/[0.04] dark:text-stone-300">Tambah caption ke gambar terpilih</button>
                        <span class="text-[11px] text-stone-400">Klik gambar lama dulu, lalu klik tombol ini</span>
                    </div>
                    @error('konten')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="w-full space-y-6 lg:w-72 xl:w-80 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:self-start lg:pr-1">
                {{-- Publish Actions --}}
                <div class="space-y-3">
                    <button type="submit" class="w-full rounded-xl bg-[#1e3a5f] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#16304a] hover:shadow dark:bg-white dark:text-stone-900 dark:hover:bg-stone-200">
                        Perbarui Artikel
                    </button>
                    <a href="{{ route('admin.artikel.preview', $artikel) }}" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50 dark:border-white/10 dark:bg-white/[0.04] dark:text-stone-300 dark:hover:bg-white/[0.08]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        Pratinjau Artikel
                    </a>
                    <div>
                        <label for="status" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Status</label>
                        <select id="status" name="status" class="custom-select w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                            <option value="draft" {{ old('status', $artikel->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $artikel->status) === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="scheduled" {{ old('status', $artikel->status) === 'scheduled' ? 'selected' : '' }}>Scheduled (Terjadwal)</option>
                            <option value="archived" {{ old('status', $artikel->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <div id="scheduled-at-container" class="{{ old('status', $artikel->status) === 'scheduled' ? '' : 'hidden' }}">
                        <label for="published_at" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Jadwal Publikasi</label>
                        <input
                            type="datetime-local"
                            id="published_at"
                            name="published_at"
                            value="{{ old('published_at', $artikel->published_at ? $artikel->published_at->format('Y-m-d\TH:i') : '') }}"
                            class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:focus:border-stone-400 dark:focus:ring-stone-400/20"
                        >
                        @error('published_at')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-[11px] text-stone-400">Artikel otomatis terbit saat waktu ini tiba.</p>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="h-px bg-stone-200/60 dark:bg-white/[0.06]"></div>

                {{-- Kluster & Internal Link Assistant --}}
                @include('admin.artikel.partials.cluster-assistant')

                {{-- Divider --}}
                <div class="h-px bg-stone-200/60 dark:bg-white/[0.06]"></div>

                {{-- Metadata --}}
                <div class="space-y-4">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-400 dark:text-stone-500">Metadata</h3>

                    <div class="rounded-lg bg-stone-50 p-2.5 text-xs text-stone-500 dark:bg-white/[0.02] dark:text-stone-400">
                        <div class="flex items-center justify-between">
                            <span>Waktu Baca Tersimpan:</span>
                            <span class="font-semibold text-stone-700 dark:text-stone-200">{{ $artikel->reading_time ?? 1 }} menit</span>
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label for="kategori_id" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required class="custom-select w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $artikel->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Era --}}
                    <div>
                        <label for="era_id" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Era (Zaman)</label>
                        <select id="era_id" name="era_id" class="custom-select w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                            <option value="">Pilih era</option>
                            @foreach ($eras as $era)
                                <option value="{{ $era->id }}" {{ old('era_id', $artikel->era_id) == $era->id ? 'selected' : '' }}>{{ $era->nama }} ({{ $era->periode }})</option>
                            @endforeach
                        </select>
                        @error('era_id')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Topik --}}
                    <div>
                        <label class="mb-2 block text-xs font-medium text-stone-500 dark:text-stone-400">Topik</label>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($topiks as $topik)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-md border border-stone-200 bg-white px-2 py-1 text-xs text-stone-600 transition hover:border-stone-300 hover:bg-stone-50 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:hover:border-white/20">
                                    <input type="checkbox" name="topik_ids[]" value="{{ $topik->id }}" class="h-3 w-3 rounded accent-[#1e3a5f] dark:accent-stone-300" {{ in_array($topik->id, old('topik_ids', $artikel->topiks->pluck('id')->all())) ? 'checked' : '' }}>
                                    {{ $topik->nama }}
                                </label>
                            @endforeach
                        </div>
                        @error('topik_ids')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Divider --}}
                <div class="h-px bg-stone-200/60 dark:bg-white/[0.06]"></div>

                {{-- Ringkasan --}}
                <div>
                    <label for="ringkasan" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-stone-400 dark:text-stone-500">Ringkasan</label>
                    <textarea
                        id="ringkasan"
                        name="ringkasan"
                        rows="3"
                        maxlength="1000"
                        placeholder="Ringkasan singkat untuk SEO & preview"
                        class="w-full resize-none rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20"
                    >{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
                    <p class="mt-1 text-right text-[10px] text-stone-300 dark:text-stone-600"><span id="ringkasan-count">{{ strlen(old('ringkasan', $artikel->ringkasan ?? '')) }}</span>/1000</p>
                    @error('ringkasan')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SEO --}}
                <div class="space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-400 dark:text-stone-500">SEO</h3>
                    <div>
                        <label for="focus_keyword" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Kata Kunci Utama <span class="font-normal text-stone-400">(focus keyword)</span></label>
                        <input type="text" id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword', $artikel->focus_keyword) }}" maxlength="100" placeholder="Contoh: perjanjian sevres" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                        @error('focus_keyword')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="meta_keywords" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Meta Keywords <span class="font-normal text-stone-400">(opsional, pisahkan dengan koma)</span></label>
                        <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $artikel->meta_keywords) }}" maxlength="255" placeholder="Contoh: perjanjian sevres, kekaisaran ottoman, mustafa kemal" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                        @error('meta_keywords')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="meta_title" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Meta Title <span class="font-normal text-stone-400">(opsional, 30–60 karakter)</span></label>
                        <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $artikel->meta_title) }}" maxlength="255" placeholder="Kosongkan = pakai judul" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                        <p class="mt-1 text-right text-[10px] text-stone-300 dark:text-stone-600"><span id="meta-title-count">{{ strlen(old('meta_title', $artikel->meta_title ?? '')) }}</span>/60 ideal</p>
                        @error('meta_title')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="meta_description" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Meta Description <span class="font-normal text-stone-400">(opsional, 120–160 karakter)</span></label>
                        <textarea id="meta_description" name="meta_description" rows="3" maxlength="300" placeholder="Kosongkan = pakai ringkasan" class="w-full resize-none rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">{{ old('meta_description', $artikel->meta_description) }}</textarea>
                        <p class="mt-1 text-right text-[10px] text-stone-300 dark:text-stone-600"><span id="meta-desc-count">{{ strlen(old('meta_description', $artikel->meta_description ?? '')) }}</span>/160 ideal</p>
                        @error('meta_description')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="canonical_url" class="mb-1.5 block text-xs font-medium text-stone-500 dark:text-stone-400">Canonical URL <span class="font-normal text-stone-400">(opsional)</span></label>
                        <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $artikel->canonical_url) }}" placeholder="https://..." class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                        @error('canonical_url')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer pt-1">
                        <input type="checkbox" name="noindex" value="1" {{ old('noindex', $artikel->noindex) ? 'checked' : '' }} class="h-4 w-4 rounded border-stone-300 text-[#1e3a5f] focus:ring-[#1e3a5f]/20">
                        <span class="text-xs text-stone-600 dark:text-stone-300">Noindex (cegah halaman diindeks mesin pencari)</span>
                    </label>
                </div>

                @if (! empty($seoAudit))
                <div class="rounded-xl border border-stone-200/80 bg-stone-50/50 p-4 dark:border-white/10 dark:bg-white/[0.02]">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">Audit SEO</h4>
                        <span class="text-[11px] font-medium text-stone-400">{{ count($seoAudit) }} Pemeriksaan</span>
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

                <div class="h-px bg-stone-200/60 dark:bg-white/[0.06]"></div>

                {{-- FAQ --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-semibold uppercase tracking-wider text-stone-400 dark:text-stone-500">FAQ</label>
                        <button type="button" id="faq-add" class="text-xs font-semibold text-[#1e3a5f] hover:text-[#16304a] dark:text-stone-300 dark:hover:text-white">+ Tambah FAQ</button>
                    </div>
                    <p class="mb-3 text-[11px] text-stone-400 dark:text-stone-500">Opsional. Maks 20. Kosongkan jika tidak perlu (tampil sebagai accordion + FAQ schema SEO).</p>
                    <div id="faq-list" class="space-y-3">
                        @php $oldFaq = old('faq', $artikel->faq ?? []); @endphp
                        @forelse ($oldFaq as $i => $f)
                            <div class="faq-row rounded-lg border border-stone-200 bg-white p-3 dark:border-white/10 dark:bg-white/[0.03]">
                                <input type="text" name="faq[{{ $i }}][question]" value="{{ $f['question'] ?? '' }}" placeholder="Pertanyaan" class="mb-2 w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">
                                <textarea name="faq[{{ $i }}][answer]" rows="2" placeholder="Jawaban" class="w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">{{ $f['answer'] ?? '' }}</textarea>
                                <button type="button" class="faq-remove mt-2 text-xs font-medium text-red-500 hover:text-red-600">Hapus</button>
                            </div>
                        @empty
                        @endforelse
                    </div>
                    @error('faq')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Divider --}}
                <div class="h-px bg-stone-200/60 dark:bg-white/[0.06]"></div>

                {{-- Gambar Sampul --}}
                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-stone-400 dark:text-stone-500">Gambar Sampul</label>
                    @if ($artikel->gambar)
                        <div id="current-image" class="mb-3">
                            <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="w-full rounded-lg object-cover">
                        </div>
                    @endif
                    <div id="dropzone" class="relative cursor-pointer rounded-lg border-2 border-dashed border-stone-200 bg-stone-50/50 p-4 text-center transition hover:border-[#1e3a5f]/40 hover:bg-[#1e3a5f]/5 dark:border-white/10 dark:bg-white/[0.02] dark:hover:border-white/20 dark:hover:bg-white/[0.04]">
                        <input type="file" id="gambar" name="gambar" accept="image/*" class="absolute inset-0 cursor-pointer opacity-0">
                        <svg class="mx-auto h-6 w-6 text-stone-300 dark:text-stone-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        <p class="mt-2 text-xs text-stone-400 dark:text-stone-500">Klik atau seret gambar baru</p>
                        <p class="mt-0.5 text-[10px] text-stone-300 dark:text-stone-600">JPEG, PNG, WebP &middot; Maks 2MB</p>
                    </div>
                    <div id="preview" class="mt-3 hidden">
                        <img id="preview-img" class="w-full rounded-lg object-cover" alt="Preview">
                    </div>
                    @error('gambar')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 space-y-2">
                        <div>
                            <label for="cover_alt" class="mb-1 block text-xs font-medium text-stone-500 dark:text-stone-400">Alt Text Cover <span class="font-normal text-stone-400">(SEO & Aksesibilitas)</span></label>
                            <input type="text" id="cover_alt" name="cover_alt" value="{{ old('cover_alt', $artikel->cover_alt) }}" maxlength="150" placeholder="Deskripsikan gambar cover secara spesifik" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                            @error('cover_alt')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="cover_caption" class="mb-1 block text-xs font-medium text-stone-500 dark:text-stone-400">Caption Cover <span class="font-normal text-stone-400">(opsional)</span></label>
                            <input type="text" id="cover_caption" name="cover_caption" value="{{ old('cover_caption', $artikel->cover_caption) }}" maxlength="255" placeholder="Keterangan gambar / kredit fotografer" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-sm text-stone-600 outline-none transition placeholder:text-stone-400 focus:border-[#1e3a5f] focus:ring-2 focus:ring-[#1e3a5f]/10 dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-300 dark:placeholder:text-stone-500 dark:focus:border-stone-400 dark:focus:ring-stone-400/20">
                            @error('cover_caption')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="h-px bg-stone-200/60 dark:bg-white/[0.06]"></div>

                {{-- Informasi --}}
                <div>
                    <h3 class="mb-3 text-xs font-semibold uppercase tracking-wider text-stone-400 dark:text-stone-500">Informasi</h3>
                    <div class="space-y-2 text-xs text-stone-500 dark:text-stone-400">
                        <div class="flex justify-between">
                            <span>Slug</span>
                            <code class="rounded bg-stone-100 px-1.5 py-0.5 text-[10px] text-stone-500 dark:bg-white/[0.05] dark:text-stone-400">{{ $artikel->slug }}</code>
                        </div>
                        <div class="flex justify-between">
                            <span>Dilihat</span>
                            <span class="font-medium text-stone-600 dark:text-stone-300">{{ number_format($artikel->views) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Dibuat</span>
                            <span>{{ $artikel->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Diupdate</span>
                            <span>{{ $artikel->updated_at->format('d M Y') }}</span>
                        </div>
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

            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Mulai menulis artikel sejarah...',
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
            quill.setContents(quill.clipboard.convert({ html: konten.value }));
            quill.on('text-change', function() {
                konten.value = quill.root.innerHTML;
            });

            document.getElementById('artikel-form').addEventListener('submit', function() {
                konten.value = quill.root.innerHTML;
            });

            quill.root.addEventListener('click', function(e) {
                const cap = e.target.closest('figcaption');
                if (cap && cap.closest('figure')) {
                    e.preventDefault(); e.stopPropagation();
                    const fig = cap.closest('figure');
                    const img = fig.querySelector('img');
                    const old = cap.innerText;
                    const next = prompt('Edit caption:', old);
                    if (next === null) return;
                    cap.innerText = next;
                    if (img) img.setAttribute('alt', next);
                    konten.value = quill.root.innerHTML;
                }
            });
            let selFig = null, startX = 0, startW = 0;
            function ensureHandle(fig) {
                if (!fig.querySelector('.ql-resize-handle')) {
                    const h = document.createElement('span');
                    h.className = 'ql-resize-handle';
                    fig.appendChild(h);
                    h.addEventListener('mousedown', function(ev) {
                        ev.preventDefault();
                        const img = fig.querySelector('img');
                        startX = ev.clientX; startW = img.offsetWidth;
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
                    document.querySelectorAll('.ql-editor figure.ql-figure-selected').forEach(function(f){ f.classList.remove('ql-figure-selected'); });
                    fig.classList.add('ql-figure-selected');
                    ensureHandle(fig);
                } else if (!e.target.closest('figure')) {
                    document.querySelectorAll('.ql-editor figure.ql-figure-selected').forEach(function(f){ f.classList.remove('ql-figure-selected'); });
                }
            });

            // Quill image upload helper and handlers
            function uploadAndInsertImage(file) {
                const range = quill.getSelection(true) || { index: quill.getLength(), length: 0 };
                const form = new FormData();
                form.append('file', file);
                form.append('_token', '{{ csrf_token() }}');

                fetch('{{ route("admin.upload.store") }}', {
                    method: 'POST',
                    body: form,
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    const caption = prompt('Caption gambar (opsional, bisa dikosongkan):', '') || '';
                    quill.insertEmbed(range.index, 'figure', { src: data.url, caption: caption });
                    quill.setSelection(range.index + 1, 0);
                    konten.value = quill.root.innerHTML;
                })
                .catch(function() {
                    alert('Gagal mengunggah gambar.');
                });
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
                        if (file) {
                            uploadAndInsertImage(file);
                        }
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

            function wrapCaption() {
                const sel = window.getSelection();
                let img = null;
                if (sel && sel.anchorNode) {
                    const el = sel.anchorNode.nodeType === 1 ? sel.anchorNode : sel.anchorNode.parentElement;
                    img = el?.closest?.('.ql-editor')?.querySelector('img:focus') || el?.querySelector?.('img') || document.activeElement?.tagName === 'IMG' ? document.activeElement : null;
                    if (!img) img = sel.anchorNode.parentElement?.closest?.('.ql-editor')?.querySelector('img');
                    const range = quill.getSelection();
                    if (range) {
                        const [leaf] = quill.getLeaf(range.index);
                        if (leaf && leaf.domNode && leaf.domNode.tagName === 'IMG') img = leaf.domNode;
                        else if (leaf && leaf.parent && leaf.parent.domNode?.tagName === 'IMG') img = leaf.parent.domNode;
                    }
                }
                if (!img) img = quill.root.querySelector('img:not(figure img)');
                if (!img) return alert('Klik gambar yang mau diberi caption dulu.');
                if (img.closest('figure')) return alert('Gambar ini sudah punya caption (figure). Klik caption untuk edit langsung.');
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
                } catch (e) {
                    const fig = document.createElement('figure');
                    fig.innerHTML = '<img src="'+src+'" alt="'+caption.replaceAll('"','&quot;')+'"><figcaption>'+caption+'</figcaption>';
                    img.replaceWith(fig);
                    konten.value = quill.root.innerHTML;
                }
            }
            document.getElementById('btn-wrap-caption')?.addEventListener('click', wrapCaption);
            const qlToolbar = document.querySelector('.ql-toolbar');
            if (qlToolbar) {
                const fmt = document.createElement('span');
                fmt.className = 'ql-formats';
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.title = 'Tambah caption ke gambar terpilih';
                btn.innerHTML = '<svg viewBox="0 0 18 18" width="18" height="18"><rect x="2" y="3" width="14" height="9" stroke="currentColor" fill="none" stroke-width="1.2" rx="1"/><line x1="2" y1="14.5" x2="16" y2="14.5" stroke="currentColor" stroke-width="1.2"/><text x="9" y="10" text-anchor="middle" font-size="6" fill="currentColor" font-family="serif">T</text></svg>';
                btn.addEventListener('click', wrapCaption);
                fmt.appendChild(btn);
                qlToolbar.appendChild(fmt);
            }

            // Image preview
            const gambarInput = document.getElementById('gambar');
            const preview = document.getElementById('preview');
            const previewImg = document.getElementById('preview-img');

            gambarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        previewImg.src = ev.target.result;
                        preview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Ringkasan character count
            const ringkasan = document.getElementById('ringkasan');
            const counter = document.getElementById('ringkasan-count');

            function updateCount() {
                counter.textContent = ringkasan.value.length;
            }
            ringkasan.addEventListener('input', updateCount);
            // SEO counters
            const mt = document.getElementById('meta_title'), mtc = document.getElementById('meta-title-count');
            const md = document.getElementById('meta_description'), mdc = document.getElementById('meta-desc-count');
            function setCounterFeedback(el, countEl, min, max) {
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
            function updMt(){ setCounterFeedback(mt, mtc, 30, 60); }
            function updMd(){ setCounterFeedback(md, mdc, 120, 160); }
            mt?.addEventListener('input', updMt); md?.addEventListener('input', updMd); updMt(); updMd();

            // Slug helper
            const judulInput = document.getElementById('judul');
            const slugInput = document.getElementById('slug');
            const btnSyncSlug = document.getElementById('btn-sync-slug');

            function slugify(text) {
                return text.toString().toLowerCase().trim()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }

            btnSyncSlug?.addEventListener('click', function() {
                if (judulInput && slugInput) {
                    slugInput.value = slugify(judulInput.value);
                }
            });

            // Status / Scheduling toggle
            const statusSelect = document.getElementById('status');
            const scheduleContainer = document.getElementById('scheduled-at-container');
            if (statusSelect && scheduleContainer) {
                statusSelect.addEventListener('change', function () {
                    scheduleContainer.classList.toggle('hidden', this.value !== 'scheduled');
                });
            }

            // FAQ
            const faqList = document.getElementById('faq-list');
            const faqAdd = document.getElementById('faq-add');
            function faqIndex(){ return faqList.querySelectorAll('.faq-row').length; }
            function addFaqRow(q='',a=''){
                const i = faqIndex();
                const div = document.createElement('div');
                div.className = 'faq-row rounded-lg border border-stone-200 bg-white p-3 dark:border-white/10 dark:bg-white/[0.03]';
                div.innerHTML = '<input type="text" name="faq['+i+'][question]" value="'+q.replaceAll('"','&quot;')+'" placeholder="Pertanyaan" class="mb-2 w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200"><textarea name="faq['+i+'][answer]" rows="2" placeholder="Jawaban" class="w-full rounded-md border border-stone-200 bg-white px-3 py-2 text-sm outline-none focus:border-[#1e3a5f] dark:border-white/10 dark:bg-white/[0.03] dark:text-stone-200">'+a+'</textarea><button type="button" class="faq-remove mt-2 text-xs font-medium text-red-500 hover:text-red-600">Hapus</button>';
                faqList.appendChild(div);
            }
            faqAdd.addEventListener('click', function(){ if(faqIndex()<20) addFaqRow(); });
            faqList.addEventListener('click', function(e){ if(e.target.classList.contains('faq-remove')) e.target.closest('.faq-row').remove(); });
        });
    </script>

    @include('admin.artikel.partials.cluster-scripts')
@endpush
