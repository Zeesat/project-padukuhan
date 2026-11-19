<div class="mb-3">
    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}"
           placeholder="Masukkan nama lengkap" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
    <input type="email" name="email" id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}"
           placeholder="contoh@padukuhan.id" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="level" class="form-label">Hak Akses (Level) <span class="text-danger">*</span></label>
    @php
        $selectedLevel = old('level', $user->level ?? 'user');
    @endphp
    <select name="level" id="level" class="form-select @error('level') is-invalid @enderror" required>
        <option value="user" {{ $selectedLevel === 'user' ? 'selected' : '' }}>Warga / Pengguna Biasa (user)</option>
        <option value="admin" {{ $selectedLevel === 'admin' ? 'selected' : '' }}>Administrator (admin)</option>
    </select>
    @error('level')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Administrator memiliki izin penuh untuk mengelola modul pengguna dan data padukuhan.</div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">
            Kata Sandi
            @if (isset($user))
                <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small>
            @else
                <span class="text-danger">*</span>
            @endif
        </label>
        <input type="password" name="password" id="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Minimal 8 karakter" {{ isset($user) ? '' : 'required' }}>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label">
            Konfirmasi Kata Sandi
            @if (!isset($user))
                <span class="text-danger">*</span>
            @endif
        </label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               class="form-control"
               placeholder="Ulangi kata sandi" {{ isset($user) ? '' : 'required' }}>
    </div>
</div>
