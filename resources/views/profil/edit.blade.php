@extends('layouts.app', ['title' => 'Perbarui Profil', 'active' => '', 'area' => 'alumni'])

@section('content')
<div class="wrap">
    <div class="page-title">
        <h1>Perbarui Profil</h1>
        <a class="neu-btn" href="{{ url('/profil') }}">← Kembali</a>
    </div>

    <form class="form neu" method="POST" action="{{ url('/profil/edit') }}" enctype="multipart/form-data" novalidate style="max-width:820px">
        @if (!empty($err) || $errors->any())
            <div class="alert err neu-inset" role="alert">
                @foreach ($err ?? $errors->all() as $x)
                    <div>{{ $x }}</div>
                @endforeach
            </div>
        @endif

        @csrf

        <fieldset>
            <legend>Data pribadi</legend>
            <div class="row2">
                <div>
                    <label for="nama">Nama lengkap (beserta gelar)</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $a['nama']) }}" required>
                </div>
                <div>
                    <label>NIM</label>
                    <input type="text" value="{{ $a['nim'] }}" disabled>
                </div>
            </div>
            <div class="row2">
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $u['email'] ?? '') }}" required>
                </div>
                <div>
                    <label for="hp">No. HP</label>
                    <input id="hp" type="text" name="no_hp" value="{{ old('no_hp', $a['no_hp'] ?? '') }}">
                </div>
            </div>
            <div>
                <label for="al">Alamat</label>
                <input id="al" type="text" name="alamat" value="{{ old('alamat', $a['alamat'] ?? '') }}">
            </div>
            <div>
                <label for="ft">Foto profil</label>
                <input id="ft" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
                <p class="hint">JPG/PNG/WEBP, maksimal 2 MB.</p>
            </div>
        </fieldset>

        <fieldset>
            <legend>Pekerjaan</legend>
            <div class="row2">
                <div>
                    <label for="sk">Status</label>
                    <select id="sk" name="status_kerja">
                        <option value="">— Pilih —</option>
                        @foreach (status_kerja_opsi() as $k => $l)
                            <option value="{{ $k }}" {{ old('status_kerja', $a['status_kerja'] ?? '') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="jb">Jabatan / posisi</label>
                    <input id="jb" type="text" name="jabatan" value="{{ old('jabatan', $a['jabatan'] ?? '') }}">
                </div>
            </div>
            <div>
                <label for="tk">Tempat kerja / instansi</label>
                <input id="tk" type="text" name="tempat_kerja" value="{{ old('tempat_kerja', $a['tempat_kerja'] ?? '') }}">
            </div>
        </fieldset>

        <fieldset>
            <legend>Ubah password (opsional)</legend>
            <div class="row2">
                <div>
                    <label for="pl">Password lama</label>
                    <input id="pl" type="password" name="pw_lama" autocomplete="current-password">
                </div>
                <div>
                    <label for="pb">Password baru</label>
                    <input id="pb" type="password" name="pw_baru" autocomplete="new-password">
                </div>
            </div>
        </fieldset>

        <label class="check">
            <input type="checkbox" name="is_public" value="1" {{ old('is_public', $a['is_public'] ?? false) ? 'checked' : '' }}>
            Tampilkan profil saya di direktori alumni publik
        </label>

        <div class="actions">
            <button class="neu-btn primary" type="submit">Simpan perubahan</button>
            <a class="neu-btn" href="{{ url('/profil') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
