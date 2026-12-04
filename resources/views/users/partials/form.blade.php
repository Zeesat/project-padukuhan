@php
    $selectedRole = old('level', $user->level ?? 'user');
@endphp

<div class="form-stack">
    <x-ui.input-field
        name="name"
        label="Nama Lengkap"
        :value="$user->name ?? ''"
        maxlength="255"
        required
    />

    <div class="form-grid-2">
        <x-ui.input-field
            name="email"
            label="Email"
            type="email"
            :value="$user->email ?? ''"
            maxlength="255"
            required
        />

        <x-ui.select-field name="level" label="Hak Akses (Level)" required>
            <option value="user" @selected($selectedRole === 'user')>Warga (user)</option>
            <option value="admin" @selected($selectedRole === 'admin')>Administrator (admin)</option>
        </x-ui.select-field>
    </div>

    <div class="form-grid-2">
        <x-ui.input-field
            name="password"
            :label="isset($user) ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi (Opsional — tautan atur sandi dikirim jika kosong)'"
            type="password"
            autocomplete="new-password"
            hint="Minimal 8 karakter. Sistem tidak pernah mengirim kata sandi dalam bentuk teks biasa melalui email."
        />

        <x-ui.input-field
            name="password_confirmation"
            label="Konfirmasi Kata Sandi"
            type="password"
            autocomplete="new-password"
        />
    </div>
</div>
