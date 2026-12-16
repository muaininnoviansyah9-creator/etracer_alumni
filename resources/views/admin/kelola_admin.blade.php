@extends('layouts.app', ['title' => 'Kelola Admin', 'area' => 'admin', 'subTab' => 'kelola-admin'])

@section('content')
@php
    $currentUser = $u ?? auth()->user();
    $currentRole = session('dummy_role') ?? (is_array($currentUser) ? ($currentUser['role'] ?? '') : ($currentUser->role ?? ''));
@endphp

@if ($currentRole !== 'superadmin')
    <div class="wrap">
        <div class="neu empty">
            <h2>403 â€” Akses Ditolak</h2>
            <p class="muted">Halaman <strong>Kelola Admin</strong> hanya dapat diakses oleh <strong>Super Admin</strong>.</p>
            <p style="margin-top:16px">
                <a class="neu-btn primary" href="{{ url('/admin') }}">Kembali ke Dasbor Admin</a>
            </p>
        </div>
    </div>
@else
    <div class="wrap">
        <div class="row2" style="align-items:start;gap:1.5rem">
            {{-- Isi form Tambah Akun Admin dan tabel Daftar Pengelola Sistem tetap sama seperti sebelumnya --}}
            ...
        </div>
    </div>
<div class="wrap">
    <div class="row2" style="align-items:start;gap:1.5rem">
        <form class="form neu" method="POST" action="{{ url('/admin/kelola-admin') }}">
            <h2 style="margin:0">Tambah Akun Admin</h2>
            <p class="muted small" style="margin:0">Buat akun operator/admin prodi baru.</p>
            @csrf
            <input type="hidden" name="act" value="create">
            <div>
                <label for="u">Username</label>
                <input id="u" type="text" name="username" required>
            </div>
            <div>
                <label for="e">Email</label>
                <input id="e" type="email" name="email" required>
            </div>
            <div>
                <label for="p">Password Awal (min. 8 karakter)</label>
                <input id="p" type="password" name="password" required>
            </div>
            <button class="neu-btn primary block" type="submit">{!! icon('plus', 16) !!} Buat Akun Admin</button>
        </form>

        <div class="neu" style="padding:1.5rem">
            <h2 style="margin-top:0">Daftar Pengelola Sistem</h2>
            <p class="muted small">Gunakan fitur reset password di bawah jika ada admin yang lupa kata sandi.</p>
            <div style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse;text-align:left">
                    <thead>
                        <tr style="border-bottom:1px solid rgba(0,0,0,.1)">
                            <th style="padding:.6rem">Username / Email</th>
                            <th style="padding:.6rem">Role</th>
                            <th style="padding:.6rem">Reset Password</th>
                            <th style="padding:.6rem">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($admins as $a)
                            <tr style="border-bottom:1px solid rgba(0,0,0,.06)">
                                <td style="padding:.6rem">
                                    <strong>{{ $a['username'] }}</strong><br>
                                    <small class="muted">{{ $a['email'] }}</small>
                                </td>
                                <td style="padding:.6rem">
                                    <span class="badge">{{ strtoupper($a['role']) }}</span>
                                </td>
                                <td style="padding:.6rem">
                                    <form method="POST" action="{{ url('/admin/kelola-admin') }}" style="display:flex;gap:.4rem;align-items:center">
                                        @csrf
                                        <input type="hidden" name="act" value="reset_pw">
                                        <input type="hidden" name="user_id" value="{{ (int)$a['id'] }}">
                                        <input type="password" name="new_password" placeholder="Password baru..." minlength="8" required style="padding:.35rem .6rem;font-size:.85rem;width:140px">
                                        <button class="neu-btn sm" type="submit">Reset</button>
                                    </form>
                                </td>
                                <td style="padding:.6rem">
                                    @if ($a['role'] === 'admin' && (int)$a['id'] !== (int)($me['id'] ?? 0))
                                        <form method="POST" action="{{ url('/admin/kelola-admin') }}" data-confirm="Hapus akun admin {{ $a['username'] }}?">
                                            @csrf
                                            <input type="hidden" name="act" value="delete">
                                            <input type="hidden" name="user_id" value="{{ (int)$a['id'] }}">
                                            <button class="neu-btn sm danger" type="submit">{!! icon('trash', 14) !!}</button>
                                        </form>
                                    @else
                                        <span class="muted small">â€”</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

