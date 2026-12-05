@extends('layouts.app', ['title' => 'Profil Saya', 'active' => '', 'area' => 'alumni'])

@section('content')
@php
    $badge = $badge ?? [
        'menunggu' => ['warn', 'Menunggu Verifikasi'],
        'valid'    => ['ok', 'Terverifikasi'],
        'ditolak'  => ['err', 'Perlu Perbaikan'],
    ];
@endphp

<div class="wrap">
    <div class="page-title">
        <h1>Profil Saya</h1>
        <div class="actions">
            <a class="neu-btn" href="{{ url('/profil/edit') }}">{!! icon('edit', 16) !!} Perbarui profil</a>
            <a class="neu-btn primary" href="{{ url('/tracer') }}">{!! icon('form', 16) !!} Isi data tracer</a>
        </div>
    </div>

    <div class="profile">
        <aside class="profile-side neu">
            <img class="avatar" src="{{ foto_url($a['foto'] ?? null, $a['nama']) }}" alt="Foto profil {{ $a['nama'] }}">
            <h2 style="font-size:1.35rem">{{ $a['nama'] }}</h2>
            <p class="muted" style="margin-bottom:14px">{{ $a['jabatan'] ?: 'Jabatan belum diisi' }}</p>
            <span class="chip">NIM {{ $a['nim'] }}</span>
            <p style="margin-top:18px" class="small muted">
                {{ !empty($a['is_public']) ? 'Profil tampil di direktori publik.' : 'Profil disembunyikan dari direktori publik.' }}
            </p>
        </aside>

        <div class="grid">
            <section class="neu card">
                <h3>Data pribadi &amp; studi</h3>
                <dl class="dl">
                    <dt>Email</dt><dd>{{ $u['email'] ?? '-' }}</dd>
                    <dt>No. HP</dt><dd>{{ $a['no_hp'] ?: '-' }}</dd>
                    <dt>Alamat</dt><dd>{{ $a['alamat'] ?: '-' }}</dd>
                    <dt>Periode studi</dt><dd>{{ $a['tahun_masuk'] ?: '-' }} – {{ $a['tahun_lulus'] ?: '-' }}</dd>
                </dl>
            </section>

            <section class="neu card">
                <h3>Pekerjaan</h3>
                <dl class="dl">
                    <dt>Status</dt><dd>{{ $sk[$a['status_kerja']] ?? '-' }}</dd>
                    <dt>Tempat kerja / kampus</dt><dd>{{ $a['tempat_kerja'] ?: '-' }}</dd>
                    <dt>Jabatan</dt><dd>{{ $a['jabatan'] ?: '-' }}</dd>
                    <dt>Waktu tunggu kerja pertama</dt>
                    <dd>{{ isset($a['waktu_tunggu']) && $a['waktu_tunggu'] !== null ? rtrim(rtrim(number_format((float)$a['waktu_tunggu'], 1, ',', ''), '0'), ',') . ' bulan' : '-' }}</dd>
                </dl>
            </section>

            <section class="neu card">
                <h3>Status tracer study</h3>
                @if (empty($per))
                    <p class="muted">Belum ada periode tracer yang dibuka.</p>
                @elseif (empty($resp))
                    <p>Anda belum mengisi <strong>{{ $per['nama'] }}</strong>. <a href="{{ url('/tracer') }}">Isi sekarang</a>.</p>
                @else
                    @php [$bc, $bl] = $badge[$resp['status']] ?? ['', $resp['status']]; @endphp
                    <p><strong>{{ $per['nama'] }}</strong> — <span class="badge {{ $bc }}">{{ $bl }}</span></p>
                    <p class="muted small">Dikirim {{ tgl($resp['dikirim_at'] ?? null) }}.</p>
                    @if (!empty($resp['catatan_admin']))
                        <p class="neu-inset" style="padding:12px 16px"><strong>Catatan admin:</strong> {{ $resp['catatan_admin'] }}</p>
                    @endif
                @endif
            </section>
        </div>
    </div>
</div>
@endsection