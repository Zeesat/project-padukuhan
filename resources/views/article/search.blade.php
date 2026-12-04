@extends('article.index')

@section('title', 'Hasil Pencarian Warta — ' . config('padukuhan.name'))

@section('search-summary')
    <div style="margin-bottom: 14px;">
        <x-ui.status-indicator
            :tone="$data_article->total() > 0 ? 'info' : 'warning'"
            :label="'Ditemukan ' . number_format($data_article->total(), 0, ',', '.') . ' artikel'"
            :description="trim(($search !== '' ? 'Kata kunci: ' . $search : '') . ($author !== '' && $author !== 'Semua Penulis' ? ' · Penulis: ' . $author : ''), ' ·')"
            :block="true"
            role="status"
        />
    </div>
@endsection
