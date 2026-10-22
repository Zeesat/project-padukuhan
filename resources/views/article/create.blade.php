@extends('layouts.article')

@section('title', 'Tambah Artikel Padukuhan')

@section('content')
    <h1>Tambah Artikel Padukuhan</h1>
    <div class="article-card">
        <form method="POST" action="{{ route('article.store') }}" novalidate>
            @csrf
            @include('article.partials.form')
        </form>
    </div>
@endsection
