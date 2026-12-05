@extends('layouts.app', ['title' => 'Laporan Tracer Study', 'area' => 'admin', 'subTab' => 'laporan'])

@section('content')
<div class="wrap">
    <div class="page-title no-print"><h1>Laporan Tracer Study</h1></div>

    <form class="filter neu no-print" method="GET" action="{{ url('/admin/laporan') }}">
        <div>
            <label for="pr">Periode</label>
            <select id="pr" name="periode">
                <option value="">Semua</option>
                @foreach ($periodes as $x)
                    <option value="{{ $x['id'] }}" {{ ($pid ?? 0) === (int)$x['id'] ? 'selected' : '' }}>{{ $x['nama'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="th">Tahun lulus</label>
            <input id="th" type="number" name="tahun" value="{{ !empty($tahun) ? $tahun : '' }}" placeholder="Semua">
        </div>
        <button class="neu-btn primary" type="submit">Terapkan filter</button>
    </form>

    @if (empty($tot))
        <div class="neu empty">Data tidak tersedia untuk filter ini.</div>
    @else
        <div class="actions no-print" style="margin-bottom:24px">
            <a class="neu-btn" href="{{ url('/admin/laporan') }}?{{ http_build_query(($qs ?? []) + ['export' => 'xls']) }}">{!! icon('dl', 16) !!} Ekspor Excel</a>
            <button class="neu-btn" type="button" onclick="window.print()">{!! icon('print', 16) !!} Ekspor PDF (cetak / simpan sebagai PDF)</button>
        </div>

        <div class="print-head" style="margin-bottom:18px">
            <h2 style="margin:0">Laporan Tracer Study PTE</h2>
            <p class="muted" style="margin:0">{{ $ket ?? '' }} · dicetak {{ tgl(date('Y-m-d')) }}</p>
        </div>

        <div class="grid g4">
            <div class="stat neu"><b>{{ $tot }}</b><span>Alumni dalam cakupan</span></div>
            <div class="stat neu"><b>{{ $resp }}</b><span>Telah mengisi ({{ $tot ? round($resp / $tot * 100) : 0 }}%)</span></div>
            <div class="stat neu"><b>{{ $ver }}</b><span>Terverifikasi</span></div>
            <div class="stat neu"><b>{{ $avgWt !== null ? number_format($avgWt, 1, ',', '') : '-' }}</b><span>Rata-rata waktu tunggu (bulan)</span></div>
        </div>

        <div class="grid g2" style="margin-top:28px">
            <section class="neu card">
                <h3>Status alumni</h3>
                @php $sumS = array_sum($byStatus ?? []); @endphp
                @forelse ($byStatus as $k => $n)
                    @php $pc = $sumS ? round($n / $sumS * 100) : 0; @endphp
                    <div class="bar-line">
                        <span>{{ $sk[$k] ?? $k }}</span>
                        <div class="bar-track"><i style="width:{{ $pc }}%"></i></div>
                        <span>{{ $n }} ({{ $pc }}%)</span>
                    </div>
                @empty
                    <p class="muted">Belum ada data status.</p>
                @endforelse
            </section>

            <section class="neu card">
                <h3>Rata-rata penilaian kurikulum (skala 1–5)</h3>
                @forelse ($skala as $s)
                    @php $pc = round((float)$s['rata'] / 5 * 100); @endphp
                    <div style="margin:12px 0">
                        <div class="small" style="margin-bottom:5px">{{ $s['teks'] }}</div>
                        <div class="bar-line" style="grid-template-columns:1fr 50px;margin:0">
                            <div class="bar-track"><i style="width:{{ $pc }}%"></i></div>
                            <strong>{{ number_format((float)$s['rata'], 2, ',', '') }}</strong>
                        </div>
                    </div>
                @empty
                    <p class="muted">Belum ada jawaban skala.</p>
                @endforelse
            </section>
        </div>

        <div class="neu tbl-wrap" style="margin-top:28px">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Lulus</th>
                        <th>Status</th>
                        <th>Tempat kerja</th>
                        <th>Jabatan</th>
                        <th>Tunggu</th>
                        <th>Tracer</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $d)
                        <tr>
                            <td>{{ $d['nim'] }}</td>
                            <td>{{ $d['nama'] }}</td>
                            <td>{{ $d['tahun_lulus'] ?: '-' }}</td>
                            <td>{{ $sk[$d['status_kerja']] ?? '-' }}</td>
                            <td>{{ $d['tempat_kerja'] ?: '-' }}</td>
                            <td>{{ $d['jabatan'] ?: '-' }}</td>
                            <td>{{ $d['waktu_tunggu'] ?? '-' }}</td>
                            <td>{{ $d['rstatus'] ?? 'belum' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection