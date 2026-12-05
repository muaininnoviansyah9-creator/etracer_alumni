@extends('layouts.app', ['title' => 'Kelola Konten Beranda', 'area' => 'admin', 'subTab' => 'konten'])

@section('content')
<div class="wrap">
    <div class="page-title">
        <h1>Kelola Konten Beranda</h1>
        <a class="neu-btn" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat beranda</a>
    </div>

    <form method="POST" action="{{ url('/admin/konten') }}" class="grid" style="gap:28px">
        @csrf

        @foreach ($grup as $judul => $fields)
            <fieldset class="neu card">
                <legend>{{ $judul }}</legend>
                @foreach ($fields as $k => $label)
                    @php
                        $v = setting($k);
                        $long = mb_strlen($v) > 70;
                    @endphp
                    <div>
                        <label for="{{ $k }}">{{ $label }}</label>
                        @if ($long)
                            <textarea id="{{ $k }}" name="{{ $k }}">{{ $v }}</textarea>
                        @else
                            <input id="{{ $k }}" type="text" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    </div>
                @endforeach
            </fieldset>
        @endforeach

        <fieldset class="neu card">
            <legend>Alumni berprestasi (beranda menampilkan 3 pertama yang dicentang)</legend>
            @foreach ($kandidat as $a)
                <label class="check">
                    <input type="checkbox" name="unggulan[]" value="{{ (int)$a['id'] }}" {{ !empty($a['tampil_beranda']) ? 'checked' : '' }}>
                    <span>
                        <strong>{{ $a['nama'] }}</strong>
                        <span class="muted small">
                            — {{ $a['jabatan'] ?: '-' }}, {{ $a['tempat_kerja'] ?: '-' }}{{ !empty($a['testimoni']) ? '' : ' · tanpa testimoni' }}
                        </span>
                    </span>
                </label>
            @endforeach
        </fieldset>

        <div class="actions">
            <button class="neu-btn primary" type="submit">Simpan konten</button>
        </div>
    </form>
</div>
@endsection
@extends('layouts.app', ['title' => 'Kelola Konten Beranda', 'area' => 'admin', 'subTab' => 'konten'])

@section('content')
<div class="wrap">
    <div class="page-title">
        <h1>Kelola Konten Beranda</h1>
        <a class="neu-btn" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat beranda</a>
    </div>

    <form method="POST" action="{{ url('/admin/konten') }}" class="grid" style="gap:28px">
        @csrf

        @foreach ($grup as $judul => $fields)
            <fieldset class="neu card">
                <legend>{{ $judul }}</legend>
                @foreach ($fields as $k => $label)
                    @php
                        $v = setting($k);
                        $long = mb_strlen($v) > 70;
                    @endphp
                    <div>
                        <label for="{{ $k }}">{{ $label }}</label>
                        @if ($long)
                            <textarea id="{{ $k }}" name="{{ $k }}">{{ $v }}</textarea>
                        @else
                            <input id="{{ $k }}" type="text" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    </div>
                @endforeach
            </fieldset>
        @endforeach

        <fieldset class="neu card">
            <legend>Alumni berprestasi (beranda menampilkan 3 pertama yang dicentang)</legend>
            @foreach ($kandidat as $a)
                <label class="check">
                    <input type="checkbox" name="unggulan[]" value="{{ (int)$a['id'] }}" {{ !empty($a['tampil_beranda']) ? 'checked' : '' }}>
                    <span>
                        <strong>{{ $a['nama'] }}</strong>
                        <span class="muted small">
                            — {{ $a['jabatan'] ?: '-' }}, {{ $a['tempat_kerja'] ?: '-' }}{{ !empty($a['testimoni']) ? '' : ' · tanpa testimoni' }}
                        </span>
                    </span>
                </label>
            @endforeach
        </fieldset>

        <div class="actions">
            <button class="neu-btn primary" type="submit">Simpan konten</button>
        </div>
    </form>
</div>
@endsection