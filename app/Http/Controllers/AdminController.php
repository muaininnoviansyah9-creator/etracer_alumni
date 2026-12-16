<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\KontenBeranda;
use App\Models\Lowongan;
use App\Models\TracerJawaban;
use App\Models\TracerPeriode;
use App\Models\TracerPertanyaan;
use App\Models\TracerRespon;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function getAdminUser()
    {
        if (auth()->check()) {
            return auth()->user();
        }
        $role = session('dummy_role', 'superadmin');
        $username = session('dummy_user', 'superadmin.pte');
        return [
            'id' => 1,
            'username' => $username,
            'email' => $username . '@unipma.ac.id',
            'role' => $role,
        ];
    }

    // 1. Dasbor Admin (Real-time)
    public function dashboard()
    {
        $totalAlumni = Alumni::count();
        $sudahIsiTracer = TracerRespon::distinct('alumni_id')->count('alumni_id');
        $menungguVerifikasi = TracerRespon::where('status', 'menunggu')->count();
        $lowonganAktif = Lowongan::where('aktif', 1)->count();

        $pending = TracerRespon::with(['alumni', 'periode'])
            ->where('status', 'menunggu')
            ->orderByDesc('dikirim_at')
            ->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'nama' => $r->alumni->nama ?? '-',
                'nim' => $r->alumni->nim ?? '-',
                'periode' => $r->periode->nama ?? '-',
                'dikirim_at' => $r->dikirim_at,
            ])
            ->all();

        return view('admin.dashboard', [
            'u' => $this->getAdminUser(),
            'st' => [
                ['Total Alumni', $totalAlumni],
                ['Sudah Isi Tracer', $sudahIsiTracer],
                ['Menunggu Verifikasi', $menungguVerifikasi],
                ['Lowongan Aktif', $lowonganAktif],
            ],
            'pending' => $pending,
        ]);
    }

    // 2. Kelola Data Alumni (Real-time)
    public function alumni(Request $request)
    {
        $cari = $request->query('q', '');
        $query = Alumni::query();

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('nim', 'like', "%{$cari}%")
                  ->orWhere('tempat_kerja', 'like', "%{$cari}%");
            });
        }

        $list = $query->orderByDesc('tahun_lulus')->orderBy('nama')->get()->toArray();

        $form = null;
        if ($request->has('baru')) {
            $form = ['id' => 0, 'nim' => '', 'nama' => '', 'tahun_masuk' => '', 'tahun_lulus' => '', 'no_hp' => '', 'alamat' => '', 'status_kerja' => '', 'waktu_tunggu' => '', 'tempat_kerja' => '', 'jabatan' => '', 'testimoni' => '', 'is_public' => 1, 'tampil_beranda' => 0];
        } elseif ($request->has('edit')) {
            $item = Alumni::find($request->query('edit'));
            if ($item) {
                $form = $item->toArray();
            }
        }

        return view('admin.alumni', [
            'u' => $this->getAdminUser(),
            'form' => $form,
            'cari' => $cari,
            'list' => $list,
            'page' => 1,
            'pages' => 1,
        ]);
    }

    // 3. Kelola Lowongan (Real-time)
    public function lowongan(Request $request)
    {
        $list = Lowongan::orderByDesc('id')->get()->toArray();

        $form = null;
        if ($request->has('baru')) {
            $form = ['id' => 0, 'judul' => '', 'perusahaan' => '', 'kategori' => '', 'lokasi' => '', 'tipe' => '', 'level' => '', 'batas' => '', 'deskripsi' => '', 'kualifikasi' => '', 'link' => '', 'aktif' => 1, 'flayer' => ''];
        } elseif ($request->has('edit')) {
            $item = Lowongan::find($request->query('edit'));
            if ($item) {
                $form = $item->toArray();
            }
        }

        return view('admin.lowongan', [
            'u' => $this->getAdminUser(),
            'form' => $form,
            'list' => $list,
        ]);
    }

    // 4. Kelola Konten Beranda (Real-time)
    public function konten()
    {
        $grup = [
            'Hero' => ['hero_badge' => 'Label kecil', 'hero_judul' => 'Judul utama', 'hero_deskripsi' => 'Deskripsi'],
            'Panduan alur' => ['langkah_judul' => 'Judul bagian', 'langkah_deskripsi' => 'Deskripsi bagian'],
            'Banner ajakan' => ['cta_judul' => 'Judul', 'cta_isi' => 'Isi'],
            'Footer' => ['footer_deskripsi' => 'Deskripsi', 'footer_departemen' => 'Departemen', 'footer_fakultas' => 'Fakultas', 'footer_alamat' => 'Alamat', 'footer_email' => 'Email', 'footer_telepon' => 'Telepon', 'footer_jam' => 'Jam layanan'],
            'Langkah 1' => ['langkah1_judul' => 'Judul', 'langkah1_isi' => 'Isi', 'langkah1_meta' => 'Keterangan kecil'],
            'Langkah 2' => ['langkah2_judul' => 'Judul', 'langkah2_isi' => 'Isi', 'langkah2_meta' => 'Keterangan kecil'],
            'Langkah 3' => ['langkah3_judul' => 'Judul', 'langkah3_isi' => 'Isi', 'langkah3_meta' => 'Keterangan kecil'],
            'Langkah 4' => ['langkah4_judul' => 'Judul', 'langkah4_isi' => 'Isi', 'langkah4_meta' => 'Keterangan kecil'],
        ];

        $kandidat = Alumni::where('is_public', 1)->orderBy('nama')->get()->toArray();

        return view('admin.konten', [
            'u' => $this->getAdminUser(),
            'grup' => $grup,
            'kandidat' => $kandidat,
        ]);
    }

    // 5. Kelola Data Tracer (Real-time)
    public function tracer(Request $request)
    {
        $tab = $request->query('tab', 'periode');
        $periodes = TracerPeriode::withCount('respon')->orderByDesc('id')->get()->toArray();
        $pid = (int) $request->query('periode', $periodes[0]['id'] ?? 1);

        $qs = TracerPertanyaan::where('periode_id', $pid)->orderBy('urutan')->get()->toArray();

        $resList = TracerRespon::with(['alumni', 'periode'])
            ->where('periode_id', $pid)
            ->orderByDesc('dikirim_at')
            ->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'nama' => $r->alumni->nama ?? '-',
                'nim' => $r->alumni->nim ?? '-',
                'tahun_lulus' => $r->alumni->tahun_lulus ?? '-',
                'periode' => $r->periode->nama ?? '-',
                'dikirim_at' => $r->dikirim_at,
                'status' => $r->status,
            ])
            ->all();

        $lihatId = (int) ($request->query('lihat') ?: $request->query('detail', 0));
        if ($lihatId > 0) {
            $target = TracerRespon::find($lihatId);
            if ($target && !$request->has('periode')) {
                $pid = (int) $target->periode_id;
                $qs = TracerPertanyaan::where('periode_id', $pid)->orderBy('urutan')->get()->toArray();
                $resList = TracerRespon::with(['alumni', 'periode'])
                    ->where('periode_id', $pid)
                    ->orderByDesc('dikirim_at')
                    ->get()
                    ->map(fn($r) => [
                        'id' => $r->id,
                        'nama' => $r->alumni->nama ?? '-',
                        'nim' => $r->alumni->nim ?? '-',
                        'tahun_lulus' => $r->alumni->tahun_lulus ?? '-',
                        'periode' => $r->periode->nama ?? '-',
                        'dikirim_at' => $r->dikirim_at,
                        'status' => $r->status,
                    ])
                    ->all();
            }
        }
        $detailId = $lihatId > 0 ? $lihatId : (int) ($resList[0]['id'] ?? 0);
        $detailModel = TracerRespon::with(['alumni', 'periode', 'jawaban'])->find($detailId);

        $rDetail = $detailModel ? [
            'id' => $detailModel->id,
            'nama' => $detailModel->alumni->nama ?? '-',
            'nim' => $detailModel->alumni->nim ?? '-',
            'periode' => $detailModel->periode->nama ?? '-',
            'dikirim_at' => $detailModel->dikirim_at,
            'status_kerja' => $detailModel->alumni->status_kerja ?? '-',
            'tempat_kerja' => $detailModel->alumni->tempat_kerja ?? '-',
            'jabatan' => $detailModel->alumni->jabatan ?? '-',
            'waktu_tunggu' => $detailModel->alumni->waktu_tunggu ?? '-',
            'status' => $detailModel->status,
            'catatan_admin' => $detailModel->catatan_admin ?? '',
        ] : null;

        $jw = $detailModel
            ? $detailModel->jawaban->pluck('jawaban', 'pertanyaan_id')->toArray()
            : [];

        return view('admin.tracer', [
            'u' => $this->getAdminUser(),
            'tabs' => ['periode' => 'Periode Tracer', 'pertanyaan' => 'Daftar Pertanyaan', 'respon' => 'Respon Alumni'],
            'tab' => $tab,
            'periodes' => $periodes,
            'pid' => $pid,
            'list' => $qs,
            'f' => ($request->has('baru') || $request->has('edit'))
                ? ['id' => 0, 'periode_id' => $pid, 'nama' => '', 'mulai' => '', 'selesai' => '', 'aktif' => 1, 'teks' => '', 'tipe' => 'skala', 'urutan' => count($qs) + 1, 'opsi' => '']
                : null,
            'res' => [
                'page' => 1,
                'pages' => 1,
                'list' => $resList,
            ],
            'r' => $rDetail,
            'qs' => $qs,
            'jw' => $jw,
        ]);
    }

    // 6. Laporan Tracer Study (Real-time & Sinkron dengan Dasbor)
    public function laporan(Request $request)
    {
        $periodes = TracerPeriode::orderByDesc('id')->get()->toArray();
        $pid = (int) $request->query('periode', $periodes[0]['id'] ?? 1);
        $tahun = $request->query('tahun', '');

        $periodeAktif = TracerPeriode::find($pid);

        $alumniQuery = Alumni::query();
        if ($tahun !== '') {
            $alumniQuery->where('tahun_lulus', (int) $tahun);
        }
        $tot = $alumniQuery->count();

        $responQuery = TracerRespon::with('alumni')->where('periode_id', $pid);
        if ($tahun !== '') {
            $responQuery->whereHas('alumni', fn($q) => $q->where('tahun_lulus', (int) $tahun));
        }
        $respons = $responQuery->get();

        $resp = $respons->count();
        $ver = $respons->where('status', 'terverifikasi')->count();

        $alumniIds = $respons->pluck('alumni_id')->unique();
        $alumniRespon = Alumni::whereIn('id', $alumniIds)->get();

        $avgWt = round((float) ($alumniRespon->whereNotNull('waktu_tunggu')->avg('waktu_tunggu') ?? 0), 1);

        $byStatus = [
            'bekerja' => $alumniRespon->where('status_kerja', 'bekerja')->count(),
            'wirausaha' => $alumniRespon->where('status_kerja', 'wirausaha')->count(),
            'studi' => $alumniRespon->where('status_kerja', 'studi')->count(),
            'mencari' => $alumniRespon->where('status_kerja', 'mencari')->count(),
        ];

        $responIds = $respons->pluck('id');
        $skala = TracerPertanyaan::where('periode_id', $pid)
            ->where('tipe', 'skala')
            ->orderBy('urutan')
            ->get()
            ->map(function ($q) use ($responIds) {
                $avg = TracerJawaban::where('pertanyaan_id', $q->id)
                    ->whereIn('respon_id', $responIds)
                    ->avg('jawaban');
                return [
                    'teks' => $q->teks,
                    'rata' => round((float) ($avg ?? 0), 2),
                ];
            })
            ->all();

        $data = $respons->map(function ($r) {
            $a = $r->alumni;
            return [
                'nim' => $a->nim ?? '-',
                'nama' => $a->nama ?? '-',
                'tahun_lulus' => $a->tahun_lulus ?? '-',
                'status_kerja' => $a->status_kerja ?? '-',
                'tempat_kerja' => $a->tempat_kerja ?? '-',
                'jabatan' => $a->jabatan ?? '-',
                'waktu_tunggu' => $a->waktu_tunggu ?? '-',
                'rstatus' => $r->status,
            ];
        })->all();

        $ketPeriode = $periodeAktif ? 'Periode ' . $periodeAktif->nama : 'Semua Periode';
        $ketTahun = $tahun !== '' ? 'Angkatan ' . $tahun : 'Semua Angkatan';

        return view('admin.laporan', [
            'u' => $this->getAdminUser(),
            'periodes' => $periodes,
            'pid' => $pid,
            'tahun' => $tahun,
            'tot' => $tot,
            'resp' => $resp,
            'ver' => $ver,
            'avgWt' => $avgWt,
            'ket' => $ketPeriode . ' ï¿½ ' . $ketTahun,
            'sk' => status_kerja_opsi(),
            'byStatus' => $byStatus,
            'skala' => $skala,
            'data' => $data,
        ]);
    }

    // 7. Kelola Admin (Real-time)
    public function kelolaAdmin()
    {
        $currentUser = $this->getAdminUser();
        $role = is_array($currentUser) ? ($currentUser['role'] ?? '') : ($currentUser->role ?? '');

        if ($role !== 'superadmin') {
            abort(403, 'Akses Ditolak. Hanya Super Admin yang diizinkan mengakses halaman Kelola Admin.');
        }

        $admins = User::whereIn('role', ['superadmin', 'admin'])->get()->toArray();

        return view('admin.kelola_admin', [
            'u' => $currentUser,
            'me' => $currentUser,
            'admins' => $admins,
        ]);
    }

    // --- AKSI POST ADMIN (SIMPAN, EDIT, TOGGLE, HAPUS) ---
    
    public function kelolaAdminPost(Request $request)
    {
        $currentUser = $this->getAdminUser();
        $role = is_array($currentUser) ? ($currentUser['role'] ?? '') : ($currentUser->role ?? '');

        if ($role !== 'superadmin') {
            abort(403, 'Akses Ditolak.');
        }

        $act = $request->input('act');

        if ($act === 'create') {
            $request->validate([
                'username' => 'required|string|max:100|unique:users,username',
                'email' => 'required|email|max:150|unique:users,email',
                'password' => 'required|string|min:8',
            ]);

            $user = new User();
            $user->username = trim($request->input('username'));
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'name')) {
                $user->name = trim($request->input('username'));
            }
            $user->email = trim($request->input('email'));
            $user->password = \Illuminate\Support\Facades\Hash::make($request->input('password'));
            $user->role = 'admin';
            $user->save();

            return redirect('/admin/kelola-admin')->with('ok', 'Akun admin baru berhasil dibuat.');
        }

        if ($act === 'reset_pw') {
            $request->validate([
                'user_id' => 'required|integer',
                'new_password' => 'required|string|min:8',
            ]);

            $user = User::findOrFail((int) $request->input('user_id'));
            $user->password = \Illuminate\Support\Facades\Hash::make($request->input('new_password'));
            $user->save();

            return redirect('/admin/kelola-admin')->with('ok', 'Password admin berhasil direset.');
        }

        if ($act === 'delete') {
            $userId = (int) $request->input('user_id');
            $user = User::where('id', $userId)->where('role', 'admin')->first();
            if ($user) {
                $user->delete();
                return redirect('/admin/kelola-admin')->with('ok', 'Akun admin berhasil dihapus.');
            }
            return redirect('/admin/kelola-admin')->with('err', 'Akun tidak dapat dihapus.');
        }

        return redirect('/admin/kelola-admin');
    }

    public function lowonganPost(Request $request)
    {
        $aksi = $request->input('aksi');
        $id = (int) $request->input('id', 0);

        if ($aksi === 'hapus') {
            Lowongan::where('id', $id)->delete();
            return redirect('/admin/lowongan')->with('ok', 'Lowongan berhasil dihapus.');
        }

        if ($aksi === 'toggle') {
            $item = Lowongan::findOrFail($id);
            $item->aktif = $item->aktif ? 0 : 1;
            $item->save();
            return redirect('/admin/lowongan')->with('ok', 'Status lowongan berhasil diperbarui.');
        }

        // Aksi simpan (tambah / edit)
        $kategori = $request->input('kategori') === '__lainnya__'
            ? trim((string) $request->input('kategori_lainnya'))
            : $request->input('kategori');

        $tipe = $request->input('tipe') === '__lainnya__'
            ? trim((string) $request->input('tipe_lainnya'))
            : $request->input('tipe');

        $level = $request->input('level') === '__lainnya__'
            ? trim((string) $request->input('level_lainnya'))
            : $request->input('level');

        $lokasi = trim((string) $request->input('lokasi'));

        $data = [
            'judul' => $request->input('judul'),
            'perusahaan' => $request->input('perusahaan'),
            'kategori' => $kategori,
            'lokasi' => $lokasi,
            'tipe' => $tipe,
            'level' => $level,
            'batas' => $request->input('batas') ?: null,
            'deskripsi' => $request->input('deskripsi'),
            'kualifikasi' => $request->input('kualifikasi'),
            'link' => $request->input('link'),
            'aktif' => $request->has('aktif') ? 1 : 0,
        ];

        $item = $id > 0 ? Lowongan::findOrFail($id) : new Lowongan();

        if ($request->has('hapus_flayer') && $item->flayer) {
            @unlink(public_path('uploads/' . $item->flayer));
            $data['flayer'] = null;
        }

        if ($request->hasFile('flayer')) {
            if (!is_dir(public_path('uploads'))) {
                mkdir(public_path('uploads'), 0755, true);
            }
            $file = $request->file('flayer');
            $filename = 'flayer_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['flayer'] = $filename;
        }

        $item->fill($data)->save();
        return redirect('/admin/lowongan')->with('ok', 'Data lowongan berhasil disimpan.');
    }

    public function alumniPost(Request $request)
    {
        $aksi = $request->input('aksi');
        $id = (int) $request->input('id', 0);

        if ($aksi === 'hapus') {
            Alumni::where('id', $id)->delete();
            return redirect('/admin/alumni')->with('ok', 'Data alumni berhasil dihapus.');
        }

        $data = [
            'nim' => $request->input('nim'),
            'nama' => $request->input('nama'),
            'tahun_masuk' => $request->input('tahun_masuk') ?: null,
            'tahun_lulus' => $request->input('tahun_lulus') ?: null,
            'no_hp' => $request->input('no_hp'),
            'alamat' => $request->input('alamat'),
            'status_kerja' => $request->input('status_kerja') ?: null,
            'waktu_tunggu' => $request->input('waktu_tunggu') !== '' ? $request->input('waktu_tunggu') : null,
            'tempat_kerja' => $request->input('tempat_kerja'),
            'jabatan' => $request->input('jabatan'),
            'testimoni' => $request->input('testimoni'),
            'is_public' => $request->has('is_public') ? 1 : 0,
            'tampil_beranda' => $request->has('tampil_beranda') ? 1 : 0,
        ];

        $item = $id > 0 ? Alumni::findOrFail($id) : new Alumni();
        $item->fill($data)->save();
        return redirect('/admin/alumni')->with('ok', 'Data alumni berhasil disimpan.');
    }

    public function kontenPost(Request $request)
    {
        foreach ($request->except(['_token', 'unggulan']) as $kunci => $nilai) {
            KontenBeranda::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai ?? '']);
        }
        $unggulanIds = array_map('intval', (array) $request->input('unggulan', []));
        Alumni::query()->update(['tampil_beranda' => 0]);
        if (!empty($unggulanIds)) {
            Alumni::whereIn('id', $unggulanIds)->update(['tampil_beranda' => 1]);
        }
        return redirect('/admin/konten')->with('ok', 'Konten beranda berhasil diperbarui.');
    }

    public function tracerPost(Request $request)
    {
        $aksi = $request->input('aksi');
        $id = (int) $request->input('id', 0);

        if ($aksi === 'respon_simpan') {
            $respon = TracerRespon::findOrFail($id);
            $respon->status = $request->input('status', 'menunggu');
            $respon->catatan_admin = $request->input('catatan_admin');
            $respon->save();

            foreach ((array) $request->input('q', []) as $pertanyaanId => $jawaban) {
                TracerJawaban::updateOrCreate(
                    ['respon_id' => $respon->id, 'pertanyaan_id' => (int) $pertanyaanId],
                    ['jawaban' => $jawaban ?? '']
                );
            }

            return redirect('/admin/tracer?tab=respon&lihat=' . $id)->with('ok', 'Validasi respon tracer berhasil disimpan.');
        }

        if ($aksi === 'respon_hapus') {
            TracerJawaban::where('respon_id', $id)->delete();
            TracerRespon::where('id', $id)->delete();
            return redirect('/admin/tracer?tab=respon')->with('ok', 'Respon tracer berhasil dihapus.');
        }

        if ($aksi === 'periode_hapus') {
            TracerPeriode::where('id', $id)->delete();
            return redirect('/admin/tracer?tab=periode')->with('ok', 'Periode tracer dihapus.');
        }

        if ($aksi === 'periode_simpan') {
            if ($request->has('aktif')) {
                TracerPeriode::query()->update(['aktif' => 0]);
            }
            $item = $id > 0 ? TracerPeriode::findOrFail($id) : new TracerPeriode();
            $item->fill([
                'nama' => $request->input('nama'),
                'mulai' => $request->input('mulai'),
                'selesai' => $request->input('selesai'),
                'aktif' => $request->has('aktif') ? 1 : 0,
            ])->save();
            return redirect('/admin/tracer?tab=periode')->with('ok', 'Periode tracer berhasil disimpan.');
        }

        if ($aksi === 'tanya_hapus') {
            TracerPertanyaan::where('id', $id)->delete();
            return redirect('/admin/tracer?tab=pertanyaan&periode=' . $request->input('periode_id', 1))->with('ok', 'Pertanyaan dihapus.');
        }

        if ($aksi === 'tanya_simpan') {
            $pid = (int) $request->input('periode_id', 1);
            $item = $id > 0 ? TracerPertanyaan::findOrFail($id) : new TracerPertanyaan();
            $item->fill([
                'periode_id' => $pid,
                'urutan' => (int) $request->input('urutan', 1),
                'teks' => $request->input('teks'),
                'tipe' => $request->input('tipe', 'skala'),
                'opsi' => $request->input('opsi', ''),
            ])->save();
            return redirect('/admin/tracer?tab=pertanyaan&periode=' . $pid)->with('ok', 'Pertanyaan berhasil disimpan.');
        }

        return back();
    }
}
