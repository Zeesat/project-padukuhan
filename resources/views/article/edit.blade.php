@extends('layouts.article')

@section('title', 'Ubah Artikel Padukuhan')

@section('content')
    <h1>Ubah Artikel Padukuhan</h1>
    <div class="article-card">
        <form method="POST" action="{{ route('article.update', $article) }}" novalidate>
            @csrf
            @method('PUT')
            @include('article.partials.form')
        </form>
    </div>
@endsection
