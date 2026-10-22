@extends('article.index')

@section('title', 'Hasil Pencarian Artikel Padukuhan')

@section('search-summary')
    <p class="result-summary" role="status">
        Ditemukan {{ number_format($data_article->total(), 0, ',', '.') }} artikel
        @if ($search !== '') dengan kata kunci "{{ $search }}" @endif
        @if ($author !== '' && $author !== 'Semua Penulis') dari penulis {{ $author }} @endif.
    </p>
@endsection
