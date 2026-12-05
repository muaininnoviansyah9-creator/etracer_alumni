@php
    // Ambil user dari variabel $u, auth() bawaan Laravel, atau session simulasi frontend
    $u = $u ?? auth()->user();

    if (!$u && session()->has('dummy_role')) {
        $dummyRole = session('dummy_role');
        $dummyUser = session('dummy_user', $dummyRole === 'alumni' ? 'ahmad.fauzi' : 'admin.pte');
        $u = [
            'id'       => 1,
            'username' => $dummyUser,
            'email'    => $dummyUser . '@unipma.ac.id',
            'role'     => $dummyRole,
        ];
    }

    $role = is_array($u) ? ($u['role'] ?? '') : ($u->role ?? '');
    $username = is_array($u) ? ($u['username'] ?? '') : ($u->username ?? '');

    $isAdmin = $u && in_array($role, ['admin', 'superadmin'], true);
    $isSuper = $u && $role === 'superadmin';

    $nav = [
        'home'     => [url('/'), 'Beranda'],
        'lowongan' => [url('/lowongan'), 'Lowongan Kerja'],
        'alumni'   => [url('/alumni'), 'Data Alumni'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Beranda' }} · Etracer PTE</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/img/logo-etracer.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style-baru.css') }}?v={{ file_exists(public_path('assets/css/style-baru.css')) ? filemtime(public_path('assets/css/style-baru.css')) : time() }}">
    @stack('styles')
</head>
<body class="{{ $area ?? 'public' }}">
<a class="skip" href="#main">Lewati ke konten</a>

<header class="topbar">
    <div class="wrap bar">
      <a class="brand" href="{{ url('/') }}">
    <span class="brand-mark" style="overflow:hidden;padding:0">
        <img src="{{ asset('assets/img/logo-etracer.png') }}" alt="Logo Etracer PTE" style="width:100%;height:100%;object-fit:cover">
    </span>
    <span>
        <strong>Etracer</strong>
        <small>Pendidikan Teknik Elektro | Universitas PGRI Madiun</small>
    </span>
</a>

        <button class="neu-btn icon-only menu-toggle" aria-label="Menu" aria-expanded="false" data-menu>☰</button>

        <nav class="mainnav" id="mainnav" aria-label="Navigasi utama">
            @foreach ($nav as $k => [$href, $label])
                <a href="{{ $href }}" class="{{ ($active ?? '') === $k ? 'on' : '' }}">{{ $label }}</a>
            @endforeach

            @if ($u && !$isAdmin)
                <a href="{{ url('/tracer') }}" class="{{ ($active ?? '') === 'tracer' ? 'on' : '' }}">Isi Tracer</a>
            @endif

            @if ($isAdmin)
                <a href="{{ url('/admin') }}" class="{{ ($area ?? '') === 'admin' ? 'on' : '' }}">Dasbor Admin</a>
            @endif
        </nav>

        <div class="acct">
            @if ($u)
                <details class="menu">
                    <summary class="neu-btn icon-only" aria-label="Akun saya">{!! icon('user', 22) !!}</summary>
                    <div class="menu-pop neu">
                        <p class="who">
                            <strong>{{ $username }}</strong>
                            <small>{{ $isSuper ? 'Super Admin' : ucfirst($role) }}</small>
                        </p>

                        @if ($isAdmin)
                            <a href="{{ url('/admin') }}">Dasbor Admin</a>
                            @if ($isSuper)
                                <a href="{{ url('/admin/kelola-admin') }}">Kelola Admin</a>
                            @endif
                        @else
                            <a href="{{ url('/profil') }}">Profil saya</a>
                            <a href="{{ url('/profil/edit') }}">Perbarui profil</a>
                            <a href="{{ url('/tracer') }}">Isi data alumni</a>
                        @endif

                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </div>
                </details>
            @else
                <a class="neu-btn icon-only" href="{{ url('/login') }}" aria-label="Login">{!! icon('user', 22) !!}</a>
            @endif
        </div>
    </div>
</header>

@if (($area ?? '') === 'admin' && $isAdmin)
    @php
        $tabs = [
            'index'    => [url('/admin'), 'Ringkasan'],
            'alumni'   => [url('/admin/alumni'), 'Data Alumni'],
            'lowongan' => [url('/admin/lowongan'), 'Lowongan'],
            'konten'   => [url('/admin/konten'), 'Konten Beranda'],
            'tracer'   => [url('/admin/tracer'), 'Data Tracer'],
            'laporan'  => [url('/admin/laporan'), 'Laporan'],
        ];
        if ($isSuper) {
            $tabs['kelola-admin'] = [url('/admin/kelola-admin'), 'Kelola Admin'];
        }
        $cur = $subTab ?? '';
    @endphp
    <div class="wrap">
        <nav class="admintabs neu-inset" aria-label="Menu admin">
            @foreach ($tabs as $k => [$href, $l])
                <a href="{{ $href }}" class="{{ $cur === $k ? 'on' : '' }}">{{ $l }}</a>
            @endforeach
        </nav>
    </div>
@endif

<main id="main">
    @if (session('ok'))
        <div class="wrap"><div class="alert ok neu-inset" role="status">{{ session('ok') }}</div></div>
    @endif
    @if (session('err'))
        <div class="wrap"><div class="alert err neu-inset" role="status">{{ session('err') }}</div></div>
    @endif

    @yield('content')
</main>

<footer class="foot">
    <div class="wrap foot-grid">
        <div>
            <h3>TRACER PTE</h3>
            <p>{{ setting('footer_deskripsi') }}</p>
        </div>
        <div>
            <h4>Departemen &amp; Fakultas</h4>
            <p>{{ setting('footer_departemen') }}</p>
            <p>{{ setting('footer_fakultas') }}</p>
            <p>{{ setting('footer_alamat') }}</p>
        </div>
        <div>
            <h4>Tautan Akademik</h4>
            <p><a href="{{ url('/alumni') }}">Direktori Alumni</a></p>
            <p><a href="{{ url('/lowongan') }}">Pusat Karir &amp; Industri</a></p>
            <p><a href="{{ url('/tracer') }}">Kuesioner Kompetensi</a></p>
        </div>
        <div>
            <h4>Kontak Sekretariat PTE</h4>
            <p>Email: {{ setting('footer_email') }}</p>
            <p>Telepon: {{ setting('footer_telepon') }}</p>
            <p>Jam Layanan: {{ setting('footer_jam') }}</p>
        </div>
    </div>
    <div class="wrap foot-base">
        <span>© {{ date('Y') }} Tracer Study Prodi Pendidikan Teknik Elektro. Hak Cipta Dilindungi.</span>
        <strong>Sistem Informasi Akreditasi LAM-PT</strong>
    </div>
</footer>

<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>