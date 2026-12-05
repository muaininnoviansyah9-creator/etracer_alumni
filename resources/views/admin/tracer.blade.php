@extends('layouts.app', ['title' => 'Kelola Data Tracer', 'area' => 'admin', 'subTab' => 'tracer'])

@section('content')
<div class="wrap">
    <div class="page-title"><h1>Kelola Data Tracer</h1></div>

    <nav class="admintabs neu-inset" style="margin:0 0 28px" aria-label="Bagian tracer">
        @foreach ($tabs as $k => $l)
            <a href="{{ url('/admin/tracer?tab=' . $k) }}" class="{{ $tab === $k ? 'on' : '' }}">{{ $l }}</a>
        @endforeach
    </nav>

    @if (!empty($err) || $errors->any())
        <div class="alert err neu-inset" role="alert">
            @foreach ($err ?? $errors->all() as $x)
                <div>{{ $x }}</div>
            @endforeach
        </div>
    @endif

    {{-- TAB 1: RESPON ALUMNI --}}
    @if ($tab === 'respon' && request()->has('lihat'))
        @if (empty($r))
            <div class="neu empty">Respon tidak ditemukan.</div>
        @else
            <p><a href="{{ url('/admin/tracer?tab=respon') }}">← Semua respon</a></p>
            <form class="form neu" method="POST" action="{{ url('/admin/tracer?tab=respon&lihat=' . (int)$r['id']) }}" novalidate style="max-width:860px">
                @csrf
                <input type="hidden" name="aksi" value="respon_simpan">
                <input type="hidden" name="id" value="{{ (int)$r['id'] }}">

                <div>
                    <h2 style="margin:0">{{ $r['nama'] }}</h2>
                    <p class="muted" style="margin:0">NIM {{ $r['nim'] }} · {{ $r['periode'] }} · dikirim {{ tgl($r['dikirim_at'] ?? null) }}</p>
                </div>

                <dl class="dl neu-inset" style="padding:16px 20px">
                    <dt>Status kerja</dt><dd>{{ status_kerja_opsi()[$r['status_kerja']] ?? '-' }}</dd>
                    <dt>Tempat kerja · Jabatan</dt><dd>{{ $r['tempat_kerja'] ?: '-' }} · {{ $r['jabatan'] ?: '-' }}</dd>
                    <dt>Waktu tunggu</dt><dd>{{ $r['waktu_tunggu'] ?? '-' }} bulan</dd>
                </dl>

                @foreach ($qs as $i => $qq)
                    @php
                        $v = old('q.' . $qq['id'], $jw[$qq['id']] ?? '');
                        $id = 'q' . $qq['id'];
                    @endphp
                    <div>
                        <label for="{{ $id }}">{{ ($i + 1) . '. ' . $qq['teks'] }}</label>
                        @if ($qq['tipe'] === 'skala')
                            <select id="{{ $id }}" name="q[{{ $qq['id'] }}]">
                                @for ($n = 1; $n <= 5; $n++)
                                    <option value="{{ $n }}" {{ (string)$v === (string)$n ? 'selected' : '' }}>{{ $n }}</option>
                                @endfor
                            </select>
                        @elseif ($qq['tipe'] === 'pilihan')
                            <select id="{{ $id }}" name="q[{{ $qq['id'] }}]">
                                @foreach (array_map('trim', explode('|', (string)$qq['opsi'])) as $o)
                                    <option value="{{ $o }}" {{ $v === $o ? 'selected' : '' }}>{{ $o }}</option>
                                @endforeach
                            </select>
                        @else
                            <textarea id="{{ $id }}" name="q[{{ $qq['id'] }}]">{{ $v }}</textarea>
                        @endif
                    </div>
                @endforeach

                <div class="row2">
                    <div>
                        <label for="st">Status validasi</label>
                        <select id="st" name="status">
                            @foreach (['menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak (minta perbaikan)'] as $k => $l)
                                <option value="{{ $k }}" {{ old('status', $r['status']) === $k ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="ct">Catatan untuk alumni</label>
                        <input id="ct" type="text" name="catatan_admin" value="{{ old('catatan_admin', $r['catatan_admin'] ?? '') }}">
                    </div>
                </div>

                <div class="actions">
                    <button class="neu-btn primary" type="submit">Simpan validasi</button>
                    <a class="neu-btn" href="{{ url('/admin/tracer?tab=respon') }}">Batal</a>
                </div>
            </form>
        @endif

    @elseif ($tab === 'respon')
        @php $bc = ['menunggu' => 'warn', 'terverifikasi' => 'ok', 'ditolak' => 'err']; @endphp
        <form class="filter neu" method="GET" action="{{ url('/admin/tracer') }}">
            <input type="hidden" name="tab" value="respon">
            <div>
                <label for="fp">Periode</label>
                <select id="fp" name="periode">
                    <option value="">Semua</option>
                    @foreach ($periodes as $x)
                        <option value="{{ $x['id'] }}" {{ ($fp ?? 0) === (int)$x['id'] ? 'selected' : '' }}>{{ $x['nama'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="fs">Status</label>
                <select id="fs" name="status">
                    <option value="">Semua</option>
                    @foreach (['menunggu', 'terverifikasi', 'ditolak'] as $x)
                        <option value="{{ $x }}" {{ ($fs ?? '') === $x ? 'selected' : '' }}>{{ $x }}</option>
                    @endforeach
                </select>
            </div>
            <button class="neu-btn primary" type="submit">Terapkan</button>
        </form>

        <div class="neu tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Alumni</th>
                        <th>NIM</th>
                        <th>Lulus</th>
                        <th>Periode</th>
                        <th>Dikirim</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($res['list'] as $r)
                        <tr>
                            <td>{{ $r['nama'] }}</td>
                            <td>{{ $r['nim'] }}</td>
                            <td>{{ $r['tahun_lulus'] ?: '-' }}</td>
                            <td>{{ $r['periode'] }}</td>
                            <td>{{ tgl($r['dikirim_at'] ?? null) }}</td>
                            <td><span class="badge {{ $bc[$r['status']] ?? '' }}">{{ $r['status'] }}</span></td>
                            <td class="td-act">
                                <a class="neu-btn sm" href="{{ url('/admin/tracer?tab=respon&lihat=' . (int)$r['id']) }}">Tinjau / koreksi</a>
                                <form method="POST" action="{{ url('/admin/tracer') }}" data-confirm="Hapus respon ini?">
                                    @csrf
                                    <input type="hidden" name="aksi" value="respon_hapus">
                                    <input type="hidden" name="id" value="{{ (int)$r['id'] }}">
                                    <button class="neu-btn sm danger" type="submit">{!! icon('trash', 14) !!}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Belum ada respon.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {!! pager($res['page'] ?? 1, $res['pages'] ?? 1) !!}

    {{-- TAB 2: PERTANYAAN --}}
    @elseif ($tab === 'pertanyaan')
        @if (request()->has('baru') || request()->has('edit'))
            @if (empty($f))
                <div class="neu empty">Tidak ditemukan.</div>
            @else
                <form class="form neu" method="POST" action="{{ url('/admin/tracer?tab=pertanyaan') }}" novalidate style="max-width:760px">
                    @csrf
                    <input type="hidden" name="aksi" value="tanya_simpan">
                    <input type="hidden" name="id" value="{{ (int)($f['id'] ?? 0) }}">
                    <input type="hidden" name="periode_id" value="{{ (int)($f['periode_id'] ?? $pid) }}">
                    <h2 style="margin:0">{{ !empty($f['id']) ? 'Ubah' : 'Tambah' }} pertanyaan</h2>
                    <div>
                        <label for="tx">Teks pertanyaan</label>
                        <textarea id="tx" name="teks" required>{{ old('teks', $f['teks'] ?? '') }}</textarea>
                    </div>
                    <div class="row2">
                        <div>
                            <label for="tp">Tipe jawaban</label>
                            <select id="tp" name="tipe">
                                @foreach (['skala' => 'Skala 1–5', 'pilihan' => 'Pilihan', 'teks' => 'Teks bebas'] as $k => $l)
                                    <option value="{{ $k }}" {{ old('tipe', $f['tipe'] ?? 'skala') === $k ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="ur">Urutan</label>
                            <input id="ur" type="number" name="urutan" value="{{ old('urutan', $f['urutan'] ?? 1) }}">
                        </div>
                    </div>
                    <div>
                        <label for="op">Opsi (khusus tipe pilihan, pisahkan dengan |)</label>
                        <input id="op" type="text" name="opsi" value="{{ old('opsi', $f['opsi'] ?? '') }}">
                    </div>
                    <div class="actions">
                        <button class="neu-btn primary" type="submit">Simpan</button>
                        <a class="neu-btn" href="{{ url('/admin/tracer?tab=pertanyaan&periode=' . ($f['periode_id'] ?? $pid)) }}">Batal</a>
                    </div>
                </form>
            @endif
        @else
            <form class="filter neu" method="GET" action="{{ url('/admin/tracer') }}">
                <input type="hidden" name="tab" value="pertanyaan">
                <div class="grow">
                    <label for="pp">Periode</label>
                    <select id="pp" name="periode">
                        @foreach ($periodes as $x)
                            <option value="{{ $x['id'] }}" {{ ($pid ?? 0) === (int)$x['id'] ? 'selected' : '' }}>{{ $x['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="neu-btn" type="submit">Tampilkan</button>
                @if (!empty($pid))
                    <a class="neu-btn primary" href="{{ url('/admin/tracer?tab=pertanyaan&periode=' . $pid . '&baru=1') }}">{!! icon('plus', 16) !!} Tambah pertanyaan</a>
                @endif
            </form>

            <div class="neu tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pertanyaan</th>
                            <th>Tipe</th>
                            <th>Opsi</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $x)
                            <tr>
                                <td>{{ (int)$x['urutan'] }}</td>
                                <td>{{ $x['teks'] }}</td>
                                <td>{{ $x['tipe'] }}</td>
                                <td>{{ str_replace('|', ' · ', (string)$x['opsi']) }}</td>
                                <td class="td-act">
                                    <a class="neu-btn sm" href="{{ url('/admin/tracer?tab=pertanyaan&edit=' . (int)$x['id']) }}">{!! icon('edit', 14) !!} Ubah</a>
                                    <form method="POST" action="{{ url('/admin/tracer?tab=pertanyaan') }}" data-confirm="Hapus pertanyaan ini beserta jawabannya?">
                                        @csrf
                                        <input type="hidden" name="aksi" value="tanya_hapus">
                                        <input type="hidden" name="id" value="{{ (int)$x['id'] }}">
                                        <button class="neu-btn sm danger" type="submit">{!! icon('trash', 14) !!}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Belum ada pertanyaan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

    {{-- TAB 3: PERIODE --}}
    @else
        @if (request()->has('baru') || request()->has('edit'))
            @if (!empty($f))
                <form class="form neu" method="POST" action="{{ url('/admin/tracer?tab=periode') }}" novalidate style="max-width:640px">
                    @csrf
                    <input type="hidden" name="aksi" value="periode_simpan">
                    <input type="hidden" name="id" value="{{ (int)($f['id'] ?? 0) }}">
                    <h2 style="margin:0">{{ !empty($f['id']) ? 'Ubah' : 'Tambah' }} periode</h2>
                    <div>
                        <label for="nm">Nama periode</label>
                        <input id="nm" type="text" name="nama" value="{{ old('nama', $f['nama'] ?? '') }}" required>
                    </div>
                    <div class="row2">
                        <div>
                            <label for="ms">Mulai</label>
                            <input id="ms" type="date" name="mulai" value="{{ old('mulai', $f['mulai'] ?? '') }}">
                        </div>
                        <div>
                            <label for="sl">Selesai</label>
                            <input id="sl" type="date" name="selesai" value="{{ old('selesai', $f['selesai'] ?? '') }}">
                        </div>
                    </div>
                    <label class="check">
                        <input type="checkbox" name="aktif" value="1" {{ old('aktif', $f['aktif'] ?? false) ? 'checked' : '' }}>
                        Jadikan periode aktif (periode lain dinonaktifkan)
                    </label>
                    <div class="actions">
                        <button class="neu-btn primary" type="submit">Simpan</button>
                        <a class="neu-btn" href="{{ url('/admin/tracer?tab=periode') }}">Batal</a>
                    </div>
                </form>
            @endif
        @else
            <p><a class="neu-btn primary" href="{{ url('/admin/tracer?tab=periode&baru=1') }}">{!! icon('plus', 16) !!} Tambah periode</a></p>
            <div class="neu tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Respon</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($periodes as $x)
                            <tr>
                                <td>{{ $x['nama'] }}</td>
                                <td>{{ tgl($x['mulai'] ?? null) }}</td>
                                <td>{{ tgl($x['selesai'] ?? null) }}</td>
                                <td>{{ $x['respon_count'] ?? 0 }}</td>
                                <td>{!! !empty($x['aktif']) ? '<span class="badge ok">Aktif</span>' : '<span class="badge warn">Tidak aktif</span>' !!}</td>
                                <td class="td-act">
                                    <a class="neu-btn sm" href="{{ url('/admin/tracer?tab=periode&edit=' . (int)$x['id']) }}">{!! icon('edit', 14) !!} Ubah</a>
                                    <form method="POST" action="{{ url('/admin/tracer?tab=periode') }}" data-confirm="Hapus periode beserta semua pertanyaan dan respon?">
                                        @csrf
                                        <input type="hidden" name="aksi" value="periode_hapus">
                                        <input type="hidden" name="id" value="{{ (int)$x['id'] }}">
                                        <button class="neu-btn sm danger" type="submit">{!! icon('trash', 14) !!}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif
</div>
@endsection