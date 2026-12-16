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
            <div style="position:relative;display:flex;align-items:center">
                <input id="p" type="password" name="password" autocomplete="current-password" style="padding-right:42px;width:100%" required>
                <button type="button" onclick="togglePass()" aria-label="Tampilkan atau sembunyikan password"
                    style="position:absolute;right:12px;background:none;border:none;padding:0;cursor:pointer;color:#64748b;display:flex;align-items:center;justify-content:center">
                    <!-- Ikon Mata Terbuka (Show) -->
                    <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <!-- Ikon Mata Dicoret (Hide) -->
                    <svg id="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                        <line x1="1" y1="1" x2="23" y2="23"></line>
                    </svg>
                </button>
            </div>
        </div>

        <button class="neu-btn primary block" type="submit">Login</button>

        <div class="actions" style="justify-content:space-between">
            <a href="{{ url('/register') }}">Alumni baru? Registrasi</a>
            <a href="{{ url('/forgot') }}">Lupa password</a>
        </div>
    </form>
</div>

<script>
function togglePass() {
    const input = document.getElementById('p');
    const eye = document.getElementById('icon-eye');
    const eyeOff = document.getElementById('icon-eye-off');

    if (input.type === 'password') {
        input.type = 'text';
        eye.style.display = 'none';
        eyeOff.style.display = 'block';
    } else {
        input.type = 'password';
        eye.style.display = 'block';
        eyeOff.style.display = 'none';
    }
}
</script>
@endsection