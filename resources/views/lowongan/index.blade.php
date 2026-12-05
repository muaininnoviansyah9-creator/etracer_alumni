@extends('layouts.app', ['title' => 'Lowongan Kerja', 'active' => 'lowongan', 'area' => 'public'])

@section('content')
<div class="wrap">
    <div class="page-title" style="align-items:flex-end;margin-bottom:20px">
        <div>
            <h1 style="color:#d49b27;font-size:clamp(1.75rem,3.4vw,2.35rem);margin-bottom:6px">Bursa Karir &amp; Info Lowongan Kerja PTE</h1>
            <p class="muted" style="margin:0;max-width:65ch">Portal kurasi peluang kerja spesifik kompetensi ketenagalistrikan, otomasi industri, instruktur vokasi kejuruan, dan ekosistem industri nasional.</p>
        </div>
        <span class="muted" style="font-weight:600">{{ $total }} Lowongan Ditemukan</span>
    </div>

    <form class="filter neu" method="GET" action="{{ url('/lowongan') }}" role="search">
        <div class="grow">
            <label for="q">Cari Lowongan</label>
            <input id="q" type="search" name="q" value="{{ $cari }}" placeholder="Posisi, perusahaan, lokasi, atau kualifikasi">
        </div>
        <div>
            <label for="k">Kategori</label>
            <select id="k" name="kategori">
                <option value="">Semua</option>
                @foreach ($kats as $k)
                    <option value="{{ $k['kategori'] }}" {{ $kat === $k['kategori'] ? 'selected' : '' }}>
                        {{ $k['kategori'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="neu-btn" type="submit" style="background:#eab308;border-color:#ca8a04;color:#0f172a;font-weight:700">{!! icon('search', 16) !!} Cari</button>
        @if ($cari !== '' || $kat !== '')
            <a class="neu-btn" href="{{ url('/lowongan') }}">Reset</a>
        @endif
    </form>

    @if (empty($list))
        <div class="neu empty">Tidak ada lowongan yang sesuai pencarian.</div>
    @else
        <div class="grid g3">
            @foreach ($list as $j)
                @include('partials.job_card', ['j' => $j])
            @endforeach
        </div>
    @endif

    {!! pager($page, $pages) !!}
</div>

@include('partials.flayer_modal')
@endsection