<h1>{{ $artikel->judul }}</h1>
<p>Oleh {{ $artikel->author?->penulis?->nama ?? $artikel->author?->name ?? 'Look at History' }}<br>
    Terbit {{ ($artikel->published_at ?? $artikel->created_at)->toDateString() }}</p>

@if ($artikel->ringkasan)
    <p>{{ $artikel->ringkasan }}</p>
@endif

{!! $artikel->konten !!}

@if ($artikel->faq)
    <h2>Pertanyaan umum</h2>
    @foreach ($artikel->faq as $item)
        <h3>{{ $item['question'] }}</h3>
        <p>{{ $item['answer'] }}</p>
    @endforeach
@endif

@if ($artikel->references)
    <h2>Referensi &amp; Sumber Sejarah</h2>
    <ol>
        @foreach ($artikel->references as $reference)
            <li>
                @if (! empty($reference['url']))
                    <a href="{{ $reference['url'] }}">{{ $reference['title'] }}</a>
                @else
                    {{ $reference['title'] }}
                @endif
            </li>
        @endforeach
    </ol>
@endif
