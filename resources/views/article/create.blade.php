@extends('layouts.main')

@section('content')
    <div class="container">
        <h4> Tambah Article </h4>
        <form method="post" action="{{ route('article.store') }}">
            @csrf
            <div>Judul <input type="text" name="title"></div>
            <div>Penulis <input type="text" name="author"></div>
            <div>Content <textarea name="content"></textarea></div>
            <button type="submit">Simpan</button>
            <a href="{{'/article'}}">Kembali</a>
        </form>
    </div>
@endsection