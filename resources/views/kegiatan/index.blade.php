@extends('layouts.public')

@section('title', 'Agenda Kegiatan — ' . config('padukuhan.name'))
@section('meta_description', 'Jadwal kegiatan warga, gotong royong, posyandu, dan musyawarah di Padukuhan Mancokuto.')

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Kegiatan'],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <h1>Agenda Kegiatan Warga</h1>
            <p class="muted-text">Jadwal kegiatan mendatang, dokumentasi pelaksanaan, lokasi, penyelenggara, serta informasi anggaran yang disetujui.</p>
        </div>

        @auth
            <div class="page-header__actions">
                <x-ui.button variant="primary" :href="route('kegiatan.create')">
                    <x-ui.icon name="plus" :size="16" />
                    <span>Tambah Kegiatan</span>
                </x-ui.button>
            </div>
        @endauth
    </div>

    <div class="segmented-bar">
        <div class="segmented-tabs" role="tablist" aria-label="Filter waktu kegiatan">
            <a href="{{ route('kegiatan.index', array_filter(['search' => $filter->search, 'category' => $filter->category, 'tab' => 'all'])) }}"
               class="segmented-tab {{ $filter->tab === 'all' ? 'is-active' : '' }}">
                Semua Agenda
            </a>
            <a href="{{ route('kegiatan.index', array_filter(['search' => $filter->search, 'category' => $filter->category, 'tab' => 'upcoming'])) }}"
               class="segmented-tab {{ $filter->tab === 'upcoming' ? 'is-active' : '' }}">
                Akan Datang
            </a>
            <a href="{{ route('kegiatan.index', array_filter(['search' => $filter->search, 'category' => $filter->category, 'tab' => 'past'])) }}"
               class="segmented-tab {{ $filter->tab === 'past' ? 'is-active' : '' }}">
                Sudah Terlaksana
            </a>
        </div>
    </div>

    <x-ui.search-bar
        :action="route('kegiatan.index')"
        :search="$filter->search"
        placeholder="Cari nama kegiatan, lokasi, atau penyelenggara..."
        :reset-url="($filter->search !== '' || $filter->category !== '' || $filter->tab !== 'all') ? route('kegiatan.index') : null"
    >
        <input type="hidden" name="tab" value="{{ $filter->tab }}">
        <div class="field" style="min-width: 220px;">
            <label for="category-filter" class="field__label">Kategori</label>
            <select id="category-filter" name="category" class="field__control">
                <option value="">Semua Kategori</option>
                @foreach (array_unique(array_merge(config('padukuhan.kegiatan_categories', []), $categories->all())) as $cat)
                    <option value="{{ $cat }}" @selected($filter->category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
    </x-ui.search-bar>

    @if ($kegiatans->isEmpty())
        <x-ui.empty-state
            icon="calendar-days"
            title="Belum ada data kegiatan Padukuhan."
            description="Tidak ada agenda kegiatan yang cocok dengan filter saat ini."
        >
            @auth
                <x-ui.button variant="primary" :href="route('kegiatan.create')">Buat Kegiatan Pertama</x-ui.button>
            @endauth
        </x-ui.empty-state>
    @else
        <div class="editorial-list">
            @foreach ($kegiatans as $kegiatan)
                <x-ui.kegiatan-row
                    :kegiatan="$kegiatan"
                    :show-actions="true"
                    :show-fallback-thumb="$loop->first && $kegiatans->currentPage() === 1"
                />
            @endforeach
        </div>

        <x-ui.pagination :paginator="$kegiatans" />
    @endif
@endsection
