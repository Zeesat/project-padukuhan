@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">ADMINISTRASI AKUN</p>
            <h1>Kelola Pengguna</h1>
            <p class="muted-text">Daftar akun warga dan administrator Padukuhan Mancokuto.</p>
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('users.create')">
                <x-ui.icon name="plus" :size="16" />
                <span>Tambah Pengguna</span>
            </x-ui.button>
        </div>
    </div>

    <x-ui.search-bar
        :action="route('users.index')"
        :search="$search ?? ''"
        placeholder="Cari nama atau email pengguna..."
        :reset-url="(! empty($search) || ! empty($role)) ? route('users.index') : null"
    >
        <div class="field" style="min-width: 180px;">
            <label for="role-filter" class="field__label">Hak Akses</label>
            <select id="role-filter" name="role" class="field__control">
                <option value="">Semua Hak Akses</option>
                <option value="admin" @selected(($role ?? '') === 'admin')>Administrator</option>
                <option value="user" @selected(($role ?? '') === 'user')>Warga</option>
            </select>
        </div>
    </x-ui.search-bar>

    <div class="table-wrap">
        <table class="civic-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Lengkap</th>
                    <th scope="col">Email</th>
                    <th scope="col">Hak Akses</th>
                    <th scope="col">Terdaftar</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $u)
                    <tr>
                        <td class="subtle-text">{{ $users->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('users.show', $u) }}" style="font-weight: 600; color: var(--color-navy);">
                                {{ $u->name }}
                            </a>
                            @if ($u->id === auth()->id())
                                <span class="subtle-text" style="font-size: 0.78rem;">(Akun Anda)</span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <x-ui.status-indicator
                                :tone="$u->isAdmin() ? 'info' : 'neutral'"
                                :label="$u->isAdmin() ? 'Administrator' : 'Warga'"
                                style="padding: 0;"
                            />
                        </td>
                        <td class="subtle-text">
                            {{ $u->created_at ? $u->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') . ' WIB' : '-' }}
                        </td>
                        <td style="text-align: right;">
                            <div class="civic-table__actions">
                                <x-ui.button variant="secondary" size="sm" :href="route('users.show', $u)">Detail</x-ui.button>
                                <x-ui.button variant="secondary" size="sm" :href="route('users.edit', $u)">Edit</x-ui.button>
                                @if ($u->id !== auth()->id())
                                    <form
                                        action="{{ route('users.destroy', $u) }}"
                                        method="POST"
                                        data-confirm="Apakah Anda yakin ingin menghapus akun pengguna ini?"
                                        data-confirm-title="Hapus Pengguna"
                                        style="margin: 0;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" variant="danger-outline" size="sm">Hapus</x-ui.button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px;" class="muted-text">
                            Belum ada data pengguna yang tersimpan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-ui.pagination :paginator="$users" />
@endsection
