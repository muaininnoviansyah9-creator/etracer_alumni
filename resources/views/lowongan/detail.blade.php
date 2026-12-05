@extends('layouts.app', ['title' => $j['judul'] ?? 'Detail Lowongan', 'active' => 'lowongan', 'area' => 'public'])

@section('content')
@if (empty($j))
    <div class="wrap"><div class="neu empty">Lowongan tidak ditemukan.</div></div>
@else
    @php
        $hasFlayer = !empty($j['flayer']) && is_file(public_path('uploads/' . $j['flayer']));
    @endphp
    <div class="wrap">
        <p><a href="{{ url('/lowongan') }}">← Semua lowongan</a></p>
        <article class="neu card" style="padding:36px;max-width:860px">
            @if ($hasFlayer)
                <div style="margin-bottom:24px;border-radius:10px;overflow:hidden;border:1px solid var(--line);background:#091a32">
                    <img src="{{ asset('uploads/' . $j['flayer']) }}" alt="Flayer {{ $j['judul'] }}" style="width:100%;max-height:460px;object-fit:contain;display:block">
                </div>
            @endif
            <span class="badge">{{ $j['kategori'] }}</span>
            <h1 style="font-size:clamp(1.7rem,3.5vw,2.4rem);margin-top:16px">{{ $j['judul'] }}</h1>
            <p class="co" style="color:var(--teal);font-weight:600">{{ $j['perusahaan'] }}</p>
            <div class="chips" style="margin:14px 0 24px">
                <span class="chip">{!! icon('pin', 13) !!} {{ $j['lokasi'] }}</span>
                <span class="chip">{{ $j['tipe'] }}</span>
                <span class="chip">{{ $j['level'] }}</span>
                <span class="chip">Batas: {{ tgl($j['batas'] ?? null) }}</span>
            </div>
            <h3>Deskripsi pekerjaan</h3>
            <p>{!! nl2br(e($j['deskripsi'])) !!}</p>

            @if (!empty($j['kualifikasi']))
                <h3>Kualifikasi Utama</h3>
                <ul style="padding-left:20px;color:var(--ink-2)">
                    @foreach (array_filter(array_map('trim', explode(',', $j['kualifikasi']))) as $k)
                        <li style="margin-bottom:6px">{{ $k }}</li>
                    @endforeach
                </ul>
            @endif

            @if (!empty($j['link']) && preg_match('~^https?://~i', $j['link']))
                <p style="margin-top:28px">
                    <a class="neu-btn primary" href="{{ $j['link'] }}" target="_blank" rel="noopener noreferrer">Kunjungi halaman lamaran {!! icon('arrow', 15) !!}</a>
                </p>
            @endif
        </article>
    </div>
@endif
@endsection