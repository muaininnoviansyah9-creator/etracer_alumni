@extends('layouts.app', ['title' => 'Dasbor Admin', 'area' => 'admin', 'subTab' => 'index'])

@section('content')
<div class="wrap">
    <div class="page-title"><h1>Dasbor Admin</h1></div>

    <div class="grid g4">
        @foreach ($st as [$l, $n])
            <div class="stat neu">
                <b>{{ $n }}</b>
                <span>{{ $l }}</span>
            </div>
        @endforeach
    </div>

    <section class="neu card" style="margin-top:34px">
        <div class="sec-head" style="margin-bottom:14px">
            <h3 style="margin:0">Tracer menunggu verifikasi</h3>
            <a class="neu-btn sm" href="{{ url('/admin/tracer') }}">Kelola data tracer</a>
        </div>

        @if (empty($pending))
            <p class="muted">Tidak ada antrean verifikasi. 🎉</p>
        @else
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Periode</th>
                            <th>Dikirim</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pending as $r)
                            <tr>
                                <td>{{ $r['nama'] }}</td>
                                <td>{{ $r['nim'] }}</td>
                                <td>{{ $r['periode'] }}</td>
                                <td>{{ tgl($r['dikirim_at'] ?? null) }}</td>
                                <td class="td-act">
                                    <a class="neu-btn sm" href="{{ url('/admin/tracer?tab=respon&lihat=' . (int)$r['id']) }}">Tinjau</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection