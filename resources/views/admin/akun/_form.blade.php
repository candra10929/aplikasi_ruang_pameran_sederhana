@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama (kosongkan = sama dengan username)</label>
    <input type="text" id="name" name="name" value="{{ old('name', $akun->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="form-text-error">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" id="username" name="username" value="{{ old('username', $akun->username) }}"
           class="form-control @error('username') is-invalid @enderror">
    @error('username') <div class="form-text-error">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password {{ $akun->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="password" id="password" name="password" autocomplete="new-password"
           class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="form-text-error">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="level" class="form-label">Level</label>
    <select id="level" name="level" class="form-select @error('level') is-invalid @enderror">
        @foreach (\App\Models\Akun::LEVEL as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('level', $akun->level ?? 'user') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('level') <div class="form-text-error">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="bio" class="form-label">Bio</label>
    <textarea id="bio" name="bio" rows="3"
              class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $akun->bio) }}</textarea>
    @error('bio') <div class="form-text-error">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="foto_profil" class="form-label">Foto Profil</label>
    @if ($akun->foto_url)
        <div class="mb-2"><img src="{{ $akun->foto_url }}" alt="Foto profil saat ini" width="80" class="rounded"></div>
    @endif
    <input type="file" id="foto_profil" name="foto_profil" accept="image/*"
           class="form-control @error('foto_profil') is-invalid @enderror">
    @error('foto_profil') <div class="form-text-error">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.akun') }}" class="btn btn-outline-kp">Batal</a>
</div>