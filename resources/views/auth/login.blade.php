@extends('layouts.app', ['title' => 'Login', 'active' => '', 'area' => 'public'])

@section('content')
<div class="wrap">
    <form class="form neu narrow" method="POST" action="{{ url('/login') }}" novalidate>
        <h1 style="font-size:2rem;margin:0">Login</h1>
        <p class="muted" style="margin:0">Masuk sebagai alumni atau admin Prodi PTE.</p>

        @if (!empty($err) || $errors->any())
            <div class="alert err neu-inset" role="alert">
                {{ $err ?? $errors->first() }}
            </div>
        @endif

        @csrf
        <input type="hidden" name="next" value="{{ $next ?? request('next', '') }}">

        <div>
            <label for="u">Username atau email</label>
            <input id="u" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
        </div>

        <div>
            <label for="p">Password</label>
            <input id="p" type="password" name="password" autocomplete="current-password" required>
        </div>

        <button class="neu-btn primary block" type="submit">Login</button>

        <div class="actions" style="justify-content:space-between">
            <a href="{{ url('/register') }}">Alumni baru? Registrasi</a>
            <a href="{{ url('/forgot') }}">Lupa password</a>
        </div>
    </form>
</div>
@endsection