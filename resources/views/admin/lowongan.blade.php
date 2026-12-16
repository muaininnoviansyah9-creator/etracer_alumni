@extends('layouts.app', ['title' => 'Kelola Lowongan', 'area' => 'admin', 'subTab' => 'lowongan'])

@section('content')
@if (!empty($form))
    <div class="wrap">
        <div class="page-title">
            <h1>{{ !empty($form['id']) ? 'Ubah' : 'Tambah' }} Lowongan</h1>
            <a class="neu-btn" href="{{ url('/admin/lowongan') }}">← Kembali</a>
        </div>

        <form class="form neu" method="POST" action="{{ url('/admin/lowongan') }}" enctype="multipart/form-data" novalidate style="max-width:860px">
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

            <div>
                <label for="fl">Gambar Flayer / Poster Lowongan <small class="muted">(JPG, PNG, WEBP — maks. 2 MB, rasio lanskap 16:9 disarankan)</small></label>
                <input id="fl" type="file" name="flayer" accept="image/jpeg,image/png,image/webp">
                @if (!empty($form['flayer']) && is_file(public_path('uploads/' . $form['flayer'])))
                    <div style="margin-top:10px;display:flex;align-items:center;gap:14px;flex-wrap:wrap">
                        <img src="{{ asset('uploads/' . $form['flayer']) }}" alt="Preview Flayer" style="height:84px;border-radius:8px;border:1px solid var(--line);object-fit:cover">
                        <label class="check"><input type="checkbox" name="hapus_flayer" value="1"> Hapus flayer saat ini</label>
                    </div>
                @endif
            </div>

            <div>
                <label for="j">Judul posisi *</label>
                <input id="j" type="text" name="judul" value="{{ old('judul', $form['judul'] ?? '') }}" required>
            </div>

            @php
                $opsiKategori = ['BUMN / Mitra Resmi BUMN', 'Perusahaan Swasta (BUMS)', 'Instansi Pemerintah / Sekolah / SMK', 'Startup / Teknologi'];
                $valKategori = old('kategori', $form['kategori'] ?? '');
                if ($valKategori === 'BUMS') { $valKategori = 'Perusahaan Swasta (BUMS)'; }
                $isKatLain = $valKategori !== '' && !in_array($valKategori, $opsiKategori) && $valKategori !== '__lainnya__';

                $opsiTipe = ['Full Time', 'Kontrak / PKWT', 'Magang / Internship', 'Part Time / Freelance'];
                $valTipe = old('tipe', $form['tipe'] ?? '');
                $isTipeLain = $valTipe !== '' && !in_array($valTipe, $opsiTipe) && $valTipe !== '__lainnya__';

                $opsiLevel = ['Fresh Graduate OK', 'Entry Level / Junior', 'Berpengalaman (Mid / Senior)', 'Semua Jenjang'];
                $valLevel = old('level', $form['level'] ?? '');
                $isLevelLain = $valLevel !== '' && !in_array($valLevel, $opsiLevel) && $valLevel !== '__lainnya__';

                $opsiProvinsi = ['Jawa Timur', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Barat', 'DKI Jakarta', 'Banten', 'Luar Pulau Jawa', 'Remote / WFH'];
                $rawLokasi = (string)($form['lokasi'] ?? '');
                $pecahLokasi = array_map('trim', explode(',', $rawLokasi));
                $detProv = count($pecahLokasi) > 1 ? array_pop($pecahLokasi) : '';
                $detKota = implode(', ', $pecahLokasi);
                if (!in_array($detProv, $opsiProvinsi) && $detProv !== '') {
                    $detKota = $rawLokasi;
                    $detProv = '';
                }
            @endphp

            <div>
                <label for="pr">Perusahaan / instansi *</label>
                <input id="pr" type="text" name="perusahaan" value="{{ old('perusahaan', $form['perusahaan'] ?? '') }}" required>
            </div>

            <div class="row2" style="align-items:start;">
                <div>
                    <label for="kt">Kategori *</label>
                    <select id="kt" name="kategori" onchange="toggleLainnya(this, 'kt_lain')" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($opsiKategori as $opt)
                            <option value="{{ $opt }}" {{ $valKategori === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                        <option value="__lainnya__" {{ ($valKategori === '__lainnya__' || $isKatLain) ? 'selected' : '' }}>Lainnya (ketik manual)...</option>
                    </select>
                    <input id="kt_lain" type="text" name="kategori_lainnya" value="{{ old('kategori_lainnya', $isKatLain ? $valKategori : '') }}" placeholder="Tulis kategori lainnya..." style="margin-top:8px; display:{{ ($valKategori === '__lainnya__' || $isKatLain) ? 'block' : 'none' }};">
                </div>
                <div>
                    <label for="lv">Level / Keterangan *</label>
                    <select id="lv" name="level" onchange="toggleLainnya(this, 'lv_lain')" required>
                        <option value="">-- Pilih Level --</option>
                        @foreach ($opsiLevel as $opt)
                            <option value="{{ $opt }}" {{ $valLevel === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                        <option value="__lainnya__" {{ ($valLevel === '__lainnya__' || $isLevelLain) ? 'selected' : '' }}>Lainnya (ketik manual)...</option>
                    </select>
                    <input id="lv_lain" type="text" name="level_lainnya" value="{{ old('level_lainnya', $isLevelLain ? $valLevel : '') }}" placeholder="Tulis level/keterangan..." style="margin-top:8px; display:{{ ($valLevel === '__lainnya__' || $isLevelLain) ? 'block' : 'none' }};">
                </div>
            </div>

            <div class="row2" style="align-items:start;">
                <div>
                    <label for="tp">Tipe Pekerjaan *</label>
                    <select id="tp" name="tipe" onchange="toggleLainnya(this, 'tp_lain')" required>
                        <option value="">-- Pilih Tipe --</option>
                        @foreach ($opsiTipe as $opt)
                            <option value="{{ $opt }}" {{ $valTipe === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                        <option value="__lainnya__" {{ ($valTipe === '__lainnya__' || $isTipeLain) ? 'selected' : '' }}>Lainnya (ketik manual)...</option>
                    </select>
                    <input id="tp_lain" type="text" name="tipe_lainnya" value="{{ old('tipe_lainnya', $isTipeLain ? $valTipe : '') }}" placeholder="Tulis tipe pekerjaan..." style="margin-top:8px; display:{{ ($valTipe === '__lainnya__' || $isTipeLain) ? 'block' : 'none' }};">
                </div>
                <div>
                    <label for="bt">Batas lamaran</label>
                    <input id="bt" type="date" name="batas" value="{{ old('batas', $form['batas'] ?? '') }}">
                </div>
            </div>

            <div>
                <label for="lk">Lokasi Penempatan *</label>
                <input id="lk" type="text" name="lokasi" value="{{ old('lokasi', $form['lokasi'] ?? '') }}" placeholder="mis. Cikarang, Jawa Barat" required>
            </div>

            <script>
            function toggleLainnya(sel, inputId) {
                var el = document.getElementById(inputId);
                if (!el) return;
                if (sel.value === '__lainnya__') {
                    el.style.display = 'block';
                    el.focus();
                } else {
                    el.style.display = 'none';
                    el.value = '';
                }
            }
            </script>

            <div>
                <label for="ds">Deskripsi *</label>
                <textarea id="ds" name="deskripsi" required>{{ old('deskripsi', $form['deskripsi'] ?? '') }}</textarea>
            </div>

            <div>
                <label for="kq">Kualifikasi Utama <small class="muted">(pisahkan tiap poin dengan koma)</small></label>
                <input id="kq" type="text" name="kualifikasi" value="{{ old('kualifikasi', $form['kualifikasi'] ?? '') }}" placeholder="S1 Pendidikan Teknik Elektro, Menguasai AutoCAD Electrical, Memahami standar PUIL">
            </div>

            <div>
                <label for="ln">Tautan lamaran</label>
                <input id="ln" type="text" name="link" value="{{ old('link', $form['link'] ?? '') }}" placeholder="https://">
            </div>

            <label class="check">
                <input type="checkbox" name="aktif" value="1" {{ old('aktif', $form['aktif'] ?? true) ? 'checked' : '' }}>
                Aktif (tampil di publik)
            </label>

            <div class="actions">
                <button class="neu-btn primary" type="submit">Simpan</button>
                <a class="neu-btn" href="{{ url('/admin/lowongan') }}">Batal</a>
            </div>
        </form>
    </div>
@else
    <div class="wrap">
        <div class="page-title">
            <h1>Kelola Lowongan</h1>
            <a class="neu-btn primary" href="{{ url('/admin/lowongan?baru=1') }}">{!! icon('plus', 16) !!} Tambah lowongan</a>
        </div>

        <div class="neu tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Flayer</th>
                        <th>Posisi</th>
                        <th>Perusahaan</th>
                        <th>Kategori</th>
                        <th>Batas</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $j)
                        @php $exp = !empty($j['batas']) && $j['batas'] < date('Y-m-d'); @endphp
                        <tr>
                            <td>
                                @if (!empty($j['flayer']) && is_file(public_path('uploads/' . $j['flayer'])))
                                    <img src="{{ asset('uploads/' . $j['flayer']) }}" alt="Flayer" style="width:64px;height:40px;object-fit:cover;border-radius:6px;border:1px solid var(--line)">
                                @else
                                    <span class="muted small">—</span>
                                @endif
                            </td>
                            <td><strong>{{ $j['judul'] }}</strong></td>
                            <td>{{ $j['perusahaan'] }}</td>
                            <td>{{ $j['kategori'] }}</td>
                            <td>{{ tgl($j['batas'] ?? null) }}</td>
                            <td>
                                @if (empty($j['aktif']))
                                    <span class="badge warn">Nonaktif</span>
                                @elseif ($exp)
                                    <span class="badge err">Kedaluwarsa</span>
                                @else
                                    <span class="badge ok">Aktif</span>
                                @endif
                            </td>
                            <td class="td-act" style="white-space:nowrap;vertical-align:middle">
                                <div style="display:inline-flex;align-items:center;gap:6px">
                                    <a class="neu-btn sm" href="{{ url('/admin/lowongan?edit=' . (int)$j['id']) }}"
                                       style="display:inline-flex;align-items:center;gap:5px;height:34px;line-height:1;box-sizing:border-box">
                                        {!! icon('edit', 14) !!} <span>Ubah</span>
                                    </a>
                                    <form method="POST" action="{{ url('/admin/lowongan') }}" style="margin:0;display:inline-flex">
                                        @csrf
                                        <input type="hidden" name="aksi" value="toggle">
                                        <input type="hidden" name="id" value="{{ (int)$j['id'] }}">
                                        <button class="neu-btn sm" type="submit"
                                                style="display:inline-flex;align-items:center;justify-content:center;height:34px;line-height:1;box-sizing:border-box">
                                            {{ !empty($j['aktif']) ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ url('/admin/lowongan') }}" data-confirm="Hapus lowongan ini?" style="margin:0;display:inline-flex">
                                        @csrf
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="{{ (int)$j['id'] }}">
                                        <button class="neu-btn sm danger" type="submit"
                                                style="display:inline-flex;align-items:center;justify-content:center;height:34px;width:34px;padding:0;line-height:1;box-sizing:border-box">
                                            {!! icon('trash', 14) !!}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Belum ada lowongan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection