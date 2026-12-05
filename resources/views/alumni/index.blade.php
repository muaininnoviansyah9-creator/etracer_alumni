@extends('layouts.app', ['title' => 'Direktori Alumni', 'active' => 'alumni', 'area' => 'public'])

@section('content')
<div class="wrap">
    <div class="page-title">
        <h1>Direktori Alumni</h1>
        <span class="muted">{{ $total }} alumni</span>
    </div>

    <form class="filter neu" method="GET" action="{{ url('/alumni') }}" role="search">
        <div class="grow">
            <label for="q">Cari alumni</label>
            <input id="q" type="search" name="q" value="{{ $cari }}" placeholder="Nama, tempat kerja, atau jabatan">
        </div>
        <div>
            <label for="t">Tahun lulus</label>
            <select id="t" name="tahun">
                <option value="">Semua</option>
                @foreach ($tahun as $t)
                    <option value="{{ (int)$t['tahun_lulus'] }}" {{ $th === (int)$t['tahun_lulus'] ? 'selected' : '' }}>
                        {{ (int)$t['tahun_lulus'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="neu-btn primary" type="submit">{!! icon('search', 16) !!} Cari</button>
        @if ($cari !== '' || $th)
            <a class="neu-btn" href="{{ url('/alumni') }}">Reset</a>
        @endif
    </form>

    @if (empty($list))
        <div class="neu empty">Data alumni tidak ditemukan.</div>
    @else
        <div class="grid g3">
            @foreach ($list as $a)
                <article class="alum-card neu">
                    <div class="alum-top">
                        <img class="avatar" src="{{ foto_url($a['foto'] ?? null, $a['nama']) }}" alt="" width="58" height="58">
                        <div>
                            <h3>{{ $a['nama'] }}</h3>
                            <span>{{ $a['jabatan'] ?: '—' }}</span>
                        </div>
                    </div>
                    <dl class="facts neu-inset">
                        <div><dt>Tempat Kerja:</dt><dd>{{ $a['tempat_kerja'] ?: '—' }}</dd></div>
                        <div><dt>Periode Studi:</dt><dd>{{ $a['tahun_masuk'] ?: '—' }} - {{ $a['tahun_lulus'] ?: '—' }}</dd></div>
                        <div>
                            <dt>Waktu Tunggu:</dt>
                            <dd>{{ isset($a['waktu_tunggu']) && $a['waktu_tunggu'] !== '' ? rtrim(rtrim(number_format((float)$a['waktu_tunggu'], 1, ',', ''), '0'), ',') . ' Bulan' : '—' }}</dd>
                        </div>
                        <div><dt>Status:</dt><dd>{{ $sk[$a['status_kerja']] ?? '—' }}</dd></div>
                    </dl>
                </article>
            @endforeach
        </div>
    @endif

    {!! pager($page, $pages) !!}
</div>
@endsection