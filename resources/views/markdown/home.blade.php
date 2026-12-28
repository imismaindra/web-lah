<h1>Look at History — Belajar Sejarah Dunia</h1>
<p>Artikel sejarah dunia dan Nusantara berbahasa Indonesia tentang peradaban, tokoh, dan peristiwa penting dari masa lalu.</p>
<ul>
    <li><a href="{{ route('artikel.index') }}">Semua artikel</a></li>
    <li><a href="{{ route('kategori.index') }}">Kategori sejarah</a></li>
    <li><a href="{{ route('tentang') }}">Tentang redaksi</a></li>
</ul>

@if ($latestArtikels->isNotEmpty())
    <h2>Artikel terbaru</h2>
    <ul>
        @foreach ($latestArtikels as $artikel)
            <li><a href="{{ route('artikel.show', $artikel) }}">{{ $artikel->judul }}</a></li>
        @endforeach
    </ul>
@endif

<h2>Pertanyaan umum</h2>
@foreach ($faq as $item)
    <h3>{{ $item['question'] }}</h3>
    <p>{{ $item['answer'] }}</p>
@endforeach
