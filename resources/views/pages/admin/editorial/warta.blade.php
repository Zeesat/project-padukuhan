@extends('layouts.admin')

@section('title', 'Kelola Warta')

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">MODERASI KONTEN</p>
            <h1>Kelola Warta Padukuhan</h1>
            <p class="muted-text">Moderasi seluruh artikel warga yang tampil di portal publik.</p>
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('article.create')">Tambah Warta</x-ui.button>
        </div>
    </div>

    <x-ui.search-bar
        :action="route('admin.warta.index')"
        :search="$search"
        placeholder="Cari judul atau penulis..."
        :reset-url="$search !== '' ? route('admin.warta.index') : null"
    />

    <div class="table-wrap">
        <table class="civic-table">
            <thead>
                <tr>
                    <th scope="col">Judul</th>
                    <th scope="col">Penulis</th>
                    <th scope="col">Terbit</th>
                    <th scope="col">Dibaca</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td style="font-weight: 600;">
                            <a href="{{ route('article.show', $article->artikel_seo) }}" style="color: var(--color-navy);">{{ $article->title }}</a>
                        </td>
                        <td>{{ $article->author }}</td>
                        <td class="subtle-text">{{ $article->date_published->format('d/m/Y') }}</td>
                        <td>{{ number_format($article->jumlah_dibaca, 0, ',', '.') }}</td>
                        <td style="text-align: right;">
                            <div class="civic-table__actions">
                                <x-ui.button variant="secondary" size="sm" :href="route('article.edit', $article)">Edit</x-ui.button>
                                <form action="{{ route('article.destroy', $article->id_article) }}" method="POST" data-confirm="Hapus artikel ini?" data-confirm-title="Hapus Artikel" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="danger-outline" size="sm">Hapus</x-ui.button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; padding: 28px;" class="muted-text">Belum ada warta.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-ui.pagination :paginator="$articles" />
@endsection
