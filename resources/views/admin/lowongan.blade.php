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

            <div class="row2">
                <div>
                    <label for="pr">Perusahaan / instansi *</label>
                    <input id="pr" type="text" name="perusahaan" value="{{ old('perusahaan', $form['perusahaan'] ?? '') }}" required>
                </div>
                <div>
                    <label for="kt">Kategori * <small class="muted">(mis. Mitra Resmi BUMN, Instansi Pemerintah)</small></label>
                    <input id="kt" type="text" name="kategori" value="{{ old('kategori', $form['kategori'] ?? '') }}" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="lk">Lokasi *</label>
                    <input id="lk" type="text" name="lokasi" value="{{ old('lokasi', $form['lokasi'] ?? '') }}" required>
                </div>
                <div>
                    <label for="tp">Tipe *</label>
                    <input id="tp" type="text" name="tipe" value="{{ old('tipe', $form['tipe'] ?? '') }}" placeholder="Full Time / Kontrak Tahunan" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="lv">Level / Keterangan *</label>
                    <input id="lv" type="text" name="level" value="{{ old('level', $form['level'] ?? '') }}" placeholder="Fresh Grad OK / Entry Level" required>
                </div>
                <div>
                    <label for="bt">Batas lamaran</label>
                    <input id="bt" type="date" name="batas" value="{{ old('batas', $form['batas'] ?? '') }}">
                </div>
            </div>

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
                            <td class="td-act">
                                <a class="neu-btn sm" href="{{ url('/admin/lowongan?edit=' . (int)$j['id']) }}">{!! icon('edit', 14) !!} Ubah</a>
                                <form method="POST" action="{{ url('/admin/lowongan') }}">
                                    @csrf
                                    <input type="hidden" name="aksi" value="toggle">
                                    <input type="hidden" name="id" value="{{ (int)$j['id'] }}">
                                    <button class="neu-btn sm" type="submit">{{ !empty($j['aktif']) ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ url('/admin/lowongan') }}" data-confirm="Hapus lowongan ini?">
                                    @csrf
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="{{ (int)$j['id'] }}">
                                    <button class="neu-btn sm danger" type="submit">{!! icon('trash', 14) !!}</button>
                                </form>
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