@extends('layouts.app', ['title' => 'Kelola Data Alumni', 'area' => 'admin', 'subTab' => 'alumni'])

@section('content')
@if (!empty($form))
    @php $isNew = empty($form['id']); @endphp
    <div class="wrap">
        <div class="page-title">
            <h1>{{ $isNew ? 'Tambah' : 'Ubah' }} Data Alumni</h1>
            <a class="neu-btn" href="{{ url('/admin/alumni') }}">← Kembali</a>
        </div>

        <form class="form neu" method="POST" action="{{ url('/admin/alumni') }}" enctype="multipart/form-data" novalidate style="max-width:860px">
            @if (!empty($err) || $errors->any())
                <div class="alert err neu-inset" role="alert">
                    @foreach ($err ?? $errors->all() as $x)
                        <div>{{ $x }}</div>
                    @endforeach
                </div>
            @endif

            @csrf
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="{{ (int)($form['id'] ?? 0) }}">

            <div class="row2">
                <div>
                    <label for="nim">NIM *</label>
                    <input id="nim" type="text" name="nim" value="{{ old('nim', $form['nim'] ?? '') }}" required>
                </div>
                <div>
                    <label for="nama">Nama lengkap *</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $form['nama'] ?? '') }}" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="tm">Tahun masuk</label>
                    <input id="tm" type="number" name="tahun_masuk" value="{{ old('tahun_masuk', $form['tahun_masuk'] ?? '') }}">
                </div>
                <div>
                    <label for="tl">Tahun lulus</label>
                    <input id="tl" type="number" name="tahun_lulus" value="{{ old('tahun_lulus', $form['tahun_lulus'] ?? '') }}">
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="hp">No. HP</label>
                    <input id="hp" type="text" name="no_hp" value="{{ old('no_hp', $form['no_hp'] ?? '') }}">
                </div>
                <div>
                    <label for="al">Alamat</label>
                    <input id="al" type="text" name="alamat" value="{{ old('alamat', $form['alamat'] ?? '') }}">
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="sk">Status kerja</label>
                    <select id="sk" name="status_kerja">
                        <option value="">—</option>
                        @foreach (status_kerja_opsi() as $k => $l)
                            <option value="{{ $k }}" {{ old('status_kerja', $form['status_kerja'] ?? '') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="wt">Waktu tunggu (bulan)</label>
                    <input id="wt" type="number" step="0.5" name="waktu_tunggu" value="{{ old('waktu_tunggu', $form['waktu_tunggu'] ?? '') }}">
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="tk">Tempat kerja</label>
                    <input id="tk" type="text" name="tempat_kerja" value="{{ old('tempat_kerja', $form['tempat_kerja'] ?? '') }}">
                </div>
                <div>
                    <label for="jb">Jabatan</label>
                    <input id="jb" type="text" name="jabatan" value="{{ old('jabatan', $form['jabatan'] ?? '') }}">
                </div>
            </div>

            <div>
                <label for="ts">Testimoni</label>
                <textarea id="ts" name="testimoni">{{ old('testimoni', $form['testimoni'] ?? '') }}</textarea>
            </div>

            <div>
                <label for="ft">Foto</label>
                <input id="ft" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
            </div>

            <label class="check">
                <input type="checkbox" name="is_public" value="1" {{ old('is_public', $form['is_public'] ?? false) ? 'checked' : '' }}>
                Tampil di direktori publik
            </label>

            <label class="check">
                <input type="checkbox" name="tampil_beranda" value="1" {{ old('tampil_beranda', $form['tampil_beranda'] ?? false) ? 'checked' : '' }}>
                Tampilkan sebagai alumni berprestasi di beranda
            </label>

            <div class="actions">
                <button class="neu-btn primary" type="submit">Simpan</button>
                <a class="neu-btn" href="{{ url('/admin/alumni') }}">Batal</a>
            </div>
        </form>
    </div>
@else
    <div class="wrap">
        <div class="page-title">
            <h1>Kelola Data Alumni</h1>
            <a class="neu-btn primary" href="{{ url('/admin/alumni?baru=1') }}">{!! icon('plus', 16) !!} Tambah alumni</a>
        </div>

        <form class="filter neu" method="GET" action="{{ url('/admin/alumni') }}" role="search">
            <div class="grow">
                <label for="q">Cari</label>
                <input id="q" type="search" name="q" value="{{ $cari ?? '' }}" placeholder="Nama, NIM, atau tempat kerja">
            </div>
            <button class="neu-btn primary" type="submit">{!! icon('search', 16) !!} Cari</button>
        </form>

        <div class="neu tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Lulus</th>
                        <th>Status</th>
                        <th>Tempat kerja</th>
                        <th>Akun</th>
                        <th>Publik</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $a)
                        <tr>
                            <td>{{ $a['nim'] }}</td>
                            <td>{{ $a['nama'] }}</td>
                            <td>{{ $a['tahun_lulus'] ?: '-' }}</td>
                            <td>{{ status_kerja_opsi()[$a['status_kerja']] ?? '-' }}</td>
                            <td>{{ $a['tempat_kerja'] ?: '-' }}</td>
                            <td>{!! !empty($a['user_id']) ? '<span class="badge ok">Ya</span>' : '<span class="badge warn">Belum</span>' !!}</td>
                            <td>{{ !empty($a['is_public']) ? 'Ya' : 'Tidak' }}</td>
                            <td class="td-act">
                                <a class="neu-btn sm" href="{{ url('/admin/alumni?edit=' . (int)$a['id']) }}">{!! icon('edit', 14) !!} Ubah</a>
                                <form method="POST" action="{{ url('/admin/alumni') }}" data-confirm="Hapus alumni ini beserta akunnya?">
                                    @csrf
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="{{ (int)$a['id'] }}">
                                    <button class="neu-btn sm danger" type="submit">{!! icon('trash', 14) !!} Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {!! pager($page ?? 1, $pages ?? 1) !!}
    </div>
@endif
@endsection