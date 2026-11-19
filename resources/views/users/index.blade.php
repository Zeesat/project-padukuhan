@extends('layouts.article')

@section('title', 'Kelola Pengguna - Padukuhan')

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Pengguna</h1>
            <p class="text-muted mb-0">Daftar akun warga dan administrator sistem Padukuhan (Diproteksi Middleware Admin).</p>
        </div>
        <div>
            <a href="{{ route('users.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                </svg>
                Tambah Pengguna
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4" style="width: 50px;">#</th>
                            <th scope="col">Nama Lengkap</th>
                            <th scope="col">Email</th>
                            <th scope="col" style="width: 140px;">Hak Akses</th>
                            <th scope="col" style="width: 180px;">Terdaftar Pada</th>
                            <th scope="col" class="text-end pe-4" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $index => $u)
                            <tr>
                                <td class="ps-4 text-muted">{{ $users->firstItem() + $index }}</td>
                                <td class="fw-semibold">
                                    <a href="{{ route('users.show', $u) }}" class="text-decoration-none text-dark">
                                        {{ $u->name }}
                                    </a>
                                    @if ($u->id === auth()->id())
                                        <span class="badge bg-light text-primary border ms-1">Akun Anda</span>
                                    @endif
                                </td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    @if ($u->level === 'admin')
                                        <span class="badge bg-danger text-uppercase">Admin</span>
                                    @else
                                        <span class="badge bg-secondary text-uppercase">User</span>
                                    @endif
                                </td>
                                <td class="text-muted small">
                                    {{ $u->created_at ? $u->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('users.show', $u) }}" class="btn btn-outline-secondary">Detail</a>
                                        <a href="{{ route('users.edit', $u) }}" class="btn btn-outline-primary">Edit</a>
                                        @if ($u->id !== auth()->id())
                                            <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada data pengguna yang tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
