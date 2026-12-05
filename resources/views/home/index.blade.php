@extends('layouts.app', ['title' => 'Beranda', 'active' => 'home', 'area' => 'public'])

@section('content')
@php
    $heroRaw   = trim(setting('hero_judul') ?: 'Portal Penelusuran Karir Alumni Pendidikan Teknik Elektro');
    $heroWords = preg_split('/\s+/', $heroRaw);
    if (count($heroWords) > 4) {
        $heroGold = implode(' ', array_slice($heroWords, 0, 4));
        $heroNavy = implode(' ', array_slice($heroWords, 4));
    } else {
        $heroGold = $heroRaw;
        $heroNavy = '';
    }
@endphp

<div class="wrap">
    <section class="hero">
        <div>
            @if (setting('hero_badge'))
                <span class="tag">{!! icon('bolt', 14) !!} {{ setting('hero_badge') }}</span>
            @endif
            <h1>
                <span class="gold-text">{{ $heroGold }}</span>
                @if ($heroNavy !== '')<span>{{ $heroNavy }}</span>@endif
            </h1>
            <p class="lead">{{ setting('hero_deskripsi', 'Menghubungkan lulusan Program Studi Pendidikan Teknik Elektro Universitas PGRI Madiun dengan jejaring industri, sekolah kejuruan, dan pemetaan kompetensi berkelanjutan.') }}</p>
            <div class="cta">
                <a class="neu-btn primary" href="{{ url('/tracer') }}">{!! icon('form', 17) !!} Isi Tracer Study</a>
                <a class="neu-btn" href="{{ url('/alumni') }}">{!! icon('users', 17) !!} Jelajahi Data Alumni</a>
                <a class="neu-btn primary" href="{{ url('/lowongan') }}">{!! icon('case', 17) !!} Lowongan Kerja</a>
            </div>
        </div>
        <aside class="dial neu" aria-label="Ringkasan capaian lulusan">
            <h3>Capaian lulusan terkini</h3>
            <div class="ring-row">
                <div class="ring" style="--v:{{ $pctKerja }}"><b>{{ $pctKerja }}%</b></div>
                <p><strong>Terserap dunia kerja &amp; studi</strong>dari {{ $denom }} alumni yang melapor</p>
            </div>
            <div class="ring-row">
                <div class="ring" style="--v:{{ min(100, $avgTunggu / 6 * 100) }}"><b>{{ number_format($avgTunggu, 1, ',', '') }}</b></div>
                <p><strong>waktu tunggu (bulan)</strong>rata-rata hingga pekerjaan pertama</p>
            </div>
            <div class="ring-row">
                <div class="ring" style="--v:{{ $pctResp }}"><b>{{ $pctResp }}%</b></div>
                <p><strong>Respons tracer</strong>{{ $totalAlumni }} alumni tampil di direktori</p>
            </div>
        </aside>
    </section>

    <section class="sec" aria-labelledby="h-alumni">
        <div class="sec-head">
            <div><h2 id="h-alumni">Cuplikan Alumni Berprestasi</h2></div>
            <a class="neu-btn sm" href="{{ url('/alumni') }}">Lihat Semua Direktori {!! icon('arrow', 15) !!}</a>
        </div>
        @if (empty($unggulan))
            <div class="neu empty">Belum ada alumni yang ditampilkan.</div>
        @else
            <div class="grid g3">
                @foreach ($unggulan as $a)
                    <article class="alum-card neu">
                        <div class="alum-top">
                            <img class="avatar" src="{{ foto_url($a['foto'] ?? null, $a['nama']) }}" alt="" width="58" height="58">
                            <div>
                                <h3>{{ $a['nama'] }}</h3>
                                <span>{{ $a['jabatan'] }}</span>
                            </div>
                        </div>
                        <dl class="facts neu-inset">
                            <div><dt>Tempat Kerja:</dt><dd>{{ $a['tempat_kerja'] }}</dd></div>
                            <div><dt>Periode Studi:</dt><dd>{{ $a['tahun_masuk'] }} - {{ $a['tahun_lulus'] }}</dd></div>
                            <div><dt>Waktu Tunggu:</dt><dd>{{ rtrim(rtrim(number_format((float)$a['waktu_tunggu'], 1, ',', ''), '0'), ',') }} Bulan</dd></div>
                        </dl>
                        @if (!empty($a['testimoni']))
                            <blockquote>“{{ $a['testimoni'] }}”</blockquote>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="sec" aria-labelledby="h-job">
        <div class="sec-head">
            <div><h2 id="h-job">Lowongan Kerja Terkini</h2></div>
            <a class="neu-btn sm" href="{{ url('/lowongan') }}">Lihat Semua Lowongan {!! icon('case', 15) !!}</a>
        </div>
        @if (empty($jobs))
            <div class="neu empty">Belum ada lowongan aktif.</div>
        @else
            <div class="grid g2 home-jobs">
                @foreach ($jobs as $j)
                    @include('partials.job_card', ['j' => $j])
                @endforeach
            </div>
        @endif
    </section>

    <section class="sec" aria-labelledby="h-step">
        <div class="sec-head center" style="max-width:640px;margin:0 auto 34px">
            <span class="tag">TAHAPAN PARTISIPASI</span>
            <h2 id="h-step">{{ setting('langkah_judul', 'Alur Pengisian Tracer Study') }}</h2>
            <p class="muted">{{ setting('langkah_deskripsi', 'Ikuti empat langkah mudah untuk berkontribusi dalam pengembangan kurikulum Prodi Pendidikan Teknik Elektro.') }}</p>
        </div>
        <ol class="grid g4" style="list-style:none;padding:0;margin:0">
            @for ($i = 1; $i <= 4; $i++)
                <li class="step neu">
                    <span class="n">{{ sprintf('%02d', $i) }}</span>
                    <h3>{{ setting("langkah{$i}_judul", "Tahap Ke-{$i}") }}</h3>
                    <p>{{ setting("langkah{$i}_isi", 'Lengkapi data profil dan riwayat karir Anda secara akurat pada sistem.') }}</p>
                    <span class="meta">{{ setting("langkah{$i}_meta", 'Estimasi 2 Menit') }}</span>
                </li>
            @endfor
        </ol>
        <div class="banner">
            <div>
                <h3>{{ setting('cta_judul', 'Sudah Lulus dari Pendidikan Teknik Elektro?') }}</h3>
                <p>{{ setting('cta_isi', 'Partisipasi Anda sangat berarti bagi peningkatan mutu akreditasi program studi.') }}</p>
            </div>
            <a class="neu-btn teal" href="{{ url('/tracer') }}">Mulai Isi Kuesioner Sekarang</a>
        </div>
    </section>
</div>

@include('partials.flayer_modal')
@endsection