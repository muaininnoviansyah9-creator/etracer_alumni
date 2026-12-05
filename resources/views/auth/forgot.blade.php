@extends('layouts.app', ['title' => 'Atur Ulang Password', 'active' => '', 'area' => 'public'])

@section('content')
<div class="wrap">
    <form class="form neu narrow" method="POST" action="{{ url('/forgot') }}" novalidate>
        <h1 style="font-size:2rem;margin:0">Atur Ulang Password</h1>
        <p class="muted" style="margin:0">Masukkan email yang Anda daftarkan sebagai verifikasi.</p>

        @if (!empty($err) || $errors->any())
            <div class="alert err neu-inset" role="alert">
                {{ $err ?? $errors->first() }}
            </div>
        @endif

        @csrf

        <div>
            <label for="e">Email terdaftar</label>
            <input id="e" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="row2">
            <div>
                <label for="p">Password baru</label>
                <input id="p" type="password" name="password" autocomplete="new-password" required>
            </div>
            <div>
                <label for="p2">Ulangi password</label>
                <input id="p2" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>
        </div>

        <button class="neu-btn primary block" type="submit">Simpan password baru</button>
        <p class="muted small" style="margin:0"><a href="{{ url('/login') }}">← Kembali ke login</a></p>
    </form>
</div>
@endsection