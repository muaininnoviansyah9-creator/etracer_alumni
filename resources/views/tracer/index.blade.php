@extends('layouts.app', ['title' => 'Isi Tracer Study', 'active' => 'tracer', 'area' => 'alumni'])

@section('content')
@if (empty($per))
    <div class="wrap"><div class="neu empty">Periode tracer study belum dibuka. Silakan kembali lagi nanti.</div></div>
@else
    <div class="wrap">
        <div class="page-title">
            <div>
                <h1>Isi Data Alumni</h1>
                <p class="muted" style="margin:6px 0 0">{{ $per['nama'] }} · Estimasi 7–10 menit</p>
            </div>
        </div>

        @if (empty($terbuka))
            <div class="alert err neu-inset">Periode pengisian sedang ditutup ({{ tgl($per['mulai'] ?? null) }} – {{ tgl($per['selesai'] ?? null) }}).</div>
        @endif

        @if (!empty($resp))
            <div class="alert neu-inset">Anda sudah mengirim tracer periode ini (status: <strong>{{ $resp['status'] }}</strong>). Kuesioner Tracer Study hanya dapat diisi 1 kali per periode. Untuk memperbarui riwayat pekerjaan, silakan gunakan halaman Profil.</div>
        @endif

        <form class="form neu" method="POST" action="{{ url('/tracer') }}" novalidate style="max-width:860px">
        <fieldset @if(!empty($resp)) disabled @endif style="border:0;padding:0;margin:0">
            @if (!empty($err) || $errors->any())
                <div class="alert err neu-inset" role="alert">
                    @foreach ($err ?? $errors->all() as $x)
                        <div>{{ $x }}</div>
                    @endforeach
                </div>
            @endif

            @csrf

            <fieldset {{ !empty($terbuka) ? '' : 'disabled' }}>
                <legend>A. Data diri &amp; pekerjaan</legend>
                <div class="row2">
                    <div>
                        <label>Nama</label>
                        <input type="text" value="{{ $a['nama'] }}" disabled>
                    </div>
                    <div>
                        <label>NIM · Tahun lulus</label>
                        <input type="text" value="{{ $a['nim'] }} · {{ $a['tahun_lulus'] ?: '-' }}" disabled>
                    </div>
                </div>
                <div class="row2">
                    <div>
                        <label for="sk">Status saat ini <span class="req">*</span></label>
                        <select id="sk" name="status_kerja" required>
                            <option value="">— Pilih —</option>
                            @foreach (status_kerja_opsi() as $k => $l)
                                <option value="{{ $k }}" {{ old('status_kerja', $f['status_kerja'] ?? '') === $k ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="wt">Waktu tunggu kerja pertama (bulan) <span class="req">*</span></label>
                        <input id="wt" type="number" step="0.5" min="0" max="60" name="waktu_tunggu" value="{{ old('waktu_tunggu', $f['waktu_tunggu'] ?? '') }}" required>
                    </div>
                </div>
                <div class="row2">
                    <div>
                        <label for="tk">Tempat kerja / instansi / kampus</label>
                        <input id="tk" type="text" name="tempat_kerja" value="{{ old('tempat_kerja', $f['tempat_kerja'] ?? '') }}">
                    </div>
                    <div>
                        <label for="jb">Jabatan / posisi</label>
                        <input id="jb" type="text" name="jabatan" value="{{ old('jabatan', $f['jabatan'] ?? '') }}">
                    </div>
                </div>
            </fieldset>

            <fieldset {{ !empty($terbuka) ? '' : 'disabled' }}>
                <legend>B. Kuesioner kompetensi &amp; kurikulum</legend>
                @foreach ($qs as $i => $q)
                    @php
                        $v = old('q.' . $q['id'], $jawab[$q['id']] ?? '');
                        $id = 'q' . $q['id'];
                    @endphp
                    <div class="qbox neu-inset">
                        <label for="{{ $id }}">
                            {{ ($i + 1) . '. ' . $q['teks'] }}
                            @if ($q['tipe'] !== 'teks') <span class="req">*</span> @endif
                        </label>

                        @if ($q['tipe'] === 'skala')
                            <div class="scale">
                                <input id="{{ $id }}" type="range" min="1" max="5" step="1" name="q[{{ $q['id'] }}]" value="{{ $v ?: 3 }}">
                                <output></output>
                            </div>
                            <div class="scale-legend">
                                <span>1 = Sangat rendah</span>
                                <span>5 = Sangat tinggi</span>
                            </div>
                        @elseif ($q['tipe'] === 'pilihan')
                            <select id="{{ $id }}" name="q[{{ $q['id'] }}]">
                                <option value="">— Pilih —</option>
                                @foreach (array_map('trim', explode('|', (string)$q['opsi'])) as $o)
                                    <option value="{{ $o }}" {{ $v === $o ? 'selected' : '' }}>{{ $o }}</option>
                                @endforeach
                            </select>
                        @else
                            <textarea id="{{ $id }}" name="q[{{ $q['id'] }}]" maxlength="1000">{{ $v }}</textarea>
                        @endif
                    </div>
                @endforeach

                <div>
                    <label for="ts">Testimoni singkat tentang prodi (opsional, dapat tampil di beranda atas persetujuan admin)</label>
                    <textarea id="ts" name="testimoni" maxlength="400">{{ old('testimoni', $f['testimoni'] ?? '') }}</textarea>
                </div>
            </fieldset>

            @if (!empty($terbuka))
                <div class="actions">
                    @if(!empty($resp))
            <a href="{{ url('/profil') }}" class="neu-btn primary">Kuesioner Terkunci — Update Pekerjaan di Profil</a>
        @else
            <button class="neu-btn primary" type="submit">Simpan</button>
        @endif
                    <a class="neu-btn" href="{{ url('/profil') }}">Batal</a>
                </div>
            @endif
                </fieldset>
    </form>
    </div>
@endif
@endsection