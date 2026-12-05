@extends('layouts.app', ['title' => 'Registrasi Alumni', 'active' => '', 'area' => 'public'])

@section('content')
<div class="wrap">
    <form class="form neu narrow" method="POST" action="{{ url('/register') }}" novalidate>
        <h1 style="font-size:2rem;margin:0">Registrasi Alumni</h1>
        <p class="muted" style="margin:0">NIM dicocokkan dengan basis data kelulusan Prodi PTE.</p>

        @if (!empty($err) || $errors->any())
            <div class="alert err neu-inset" role="alert">
                @foreach ($err ?? $errors->all() as $x)
                    <div>{{ $x }}</div>
                @endforeach
            </div>
        @endif

        @csrf

        <div>
            <label for="n">NIM <span class="req">*</span></label>
            <input id="n" type="text" name="nim" value="{{ old('nim') }}" inputmode="numeric" required>
        </div>

        <div>
            <label for="e">Email aktif <span class="req">*</span></label>
            <input id="e" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="u">Username <span class="req">*</span></label>
            <input id="u" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required>
        </div>

        <div class="row2">
            <div>
                <label for="p">Password <span class="req">*</span></label>
                <input id="p" type="password" name="password" autocomplete="new-password" required>
            </div>
            <div>
                <label for="p2">Ulangi password <span class="req">*</span></label>
                <input id="p2" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>
        </div>

        <button class="neu-btn primary block" type="submit">Daftar</button>
        <p class="muted small" style="margin:0">Sudah punya akun? <a href="{{ url('/login') }}">Login</a></p>
    </form>
</div>
@endsection