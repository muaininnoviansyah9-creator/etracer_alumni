<?php

use App\Http\Controllers\AdminController;
use App\Models\Alumni;
use App\Models\KontenBeranda;
use App\Models\Lowongan;
use App\Models\TracerRespon;
use Illuminate\Support\Facades\Route;

// --- Rute Publik (Real-time dari Database) ---
Route::get('/', function () {
    $totalAlumni = Alumni::count();
    $bekerja = Alumni::whereIn('status_kerja', ['bekerja', 'wirausaha'])->count();
    $pctKerja = $totalAlumni > 0 ? round(($bekerja / $totalAlumni) * 100) : 0;
    $avgTunggu = round((float) (Alumni::whereNotNull('waktu_tunggu')->avg('waktu_tunggu') ?? 0), 1);
    $sudahIsi = TracerRespon::distinct('alumni_id')->count('alumni_id');
    $pctResp = $totalAlumni > 0 ? round(($sudahIsi / $totalAlumni) * 100) : 0;

    $unggulan = Alumni::where('is_public', 1)->where('tampil_beranda', 1)->get()->toArray();
    if (empty($unggulan)) {
        $unggulan = Alumni::where('is_public', 1)->take(3)->get()->toArray();
    }
    $jobs = Lowongan::where('aktif', 1)->orderByDesc('id')->take(4)->get()->toArray();

    return view('home.index', [
        'pctKerja' => $pctKerja,
        'denom' => $totalAlumni,
        'avgTunggu' => $avgTunggu,
        'pctResp' => $pctResp,
        'totalAlumni' => $totalAlumni,
        'unggulan' => $unggulan,
        'jobs' => $jobs,
    ]);
});

Route::get('/alumni', function () {
    $cari = request('q', '');
    $th = (int) request('tahun', 0);

    $query = Alumni::where('is_public', 1);
    if ($cari !== '') {
        $query->where(function ($q) use ($cari) {
            $q->where('nama', 'like', "%{$cari}%")
              ->orWhere('tempat_kerja', 'like', "%{$cari}%")
              ->orWhere('jabatan', 'like', "%{$cari}%");
        });
    }
    if ($th > 0) {
        $query->where('tahun_lulus', $th);
    }

    $list = $query->orderByDesc('tahun_lulus')->orderBy('nama')->get()->toArray();
    $tahun = Alumni::where('is_public', 1)->select('tahun_lulus')->distinct()->orderByDesc('tahun_lulus')->get()->toArray();

    return view('alumni.index', [
        'total' => count($list),
        'cari' => $cari,
        'th' => $th,
        'tahun' => $tahun,
        'list' => $list,
        'sk' => status_kerja_opsi(),
        'page' => 1,
        'pages' => 1,
    ]);
});

Route::get('/lowongan', function () {
    $cari = request('q', '');
    $kat = request('kategori', '');

    $query = Lowongan::where('aktif', 1);
    if ($cari !== '') {
        $query->where(function ($q) use ($cari) {
            $q->where('judul', 'like', "%{$cari}%")
              ->orWhere('perusahaan', 'like', "%{$cari}%")
              ->orWhere('lokasi', 'like', "%{$cari}%");
        });
    }
    if ($kat !== '') {
        $query->where('kategori', $kat);
    }

    $list = $query->orderByDesc('id')->get()->toArray();
    $kats = Lowongan::where('aktif', 1)->select('kategori')->distinct()->get()->toArray();

    return view('lowongan.index', [
        'total' => count($list),
        'cari' => $cari,
        'kat' => $kat,
        'kats' => $kats,
        'list' => $list,
        'page' => 1,
        'pages' => 1,
    ]);
});

Route::get('/lowongan/{id}', function ($id) {
    $job = Lowongan::findOrFail((int) $id)->toArray();
    return view('lowongan.detail', ['j' => $job]);
});

// --- Rute Auth ---
Route::get('/login', fn() => view('auth.login'));
Route::get('/register', fn() => view('auth.register'));
Route::get('/forgot', fn() => view('auth.forgot'));

Route::post('/login', function () {
    $username = strtolower(trim(request('username', '')));

    if (str_contains($username, 'super')) {
        session(['dummy_role' => 'superadmin', 'dummy_user' => $username ?: 'superadmin.pte']);
        return redirect('/admin')->with('ok', 'Masuk sebagai Super Admin (Akses Penuh).');
    }

    if (str_contains($username, 'admin')) {
        session(['dummy_role' => 'admin', 'dummy_user' => $username ?: 'admin.pte']);
        return redirect('/admin')->with('ok', 'Masuk sebagai Admin Prodi (Akses Terbatas).');
    }

    session(['dummy_role' => 'alumni', 'dummy_user' => $username ?: 'ahmad.fauzi']);
    return redirect('/profil')->with('ok', 'Masuk sebagai Alumni.');
});

Route::post('/logout', function () {
    session()->forget(['dummy_role', 'dummy_user']);
    return redirect('/login')->with('ok', 'Anda telah keluar.');
});

// --- Rute Area Alumni ---
Route::get('/profil', function () {
    $alumni = Alumni::first()?->toArray() ?? [];
    return view('profil.index', [
        'u' => ['username' => session('dummy_user', 'ahmad.fauzi'), 'email' => 'alumni@unipma.ac.id', 'role' => 'alumni'],
        'a' => $alumni,
        'sk' => status_kerja_opsi(),
        'per' => ['nama' => 'Tracer Study Lulusan 2023/2024'],
        'resp' => ['status' => 'valid', 'dikirim_at' => '2026-10-15 09:30:00', 'catatan_admin' => 'Data lengkap dan valid untuk borang LAM-PT.'],
    ]);
});

Route::get('/profil/edit', function () {
    $alumni = Alumni::first()?->toArray() ?? [];
    return view('profil.edit', [
        'u' => ['username' => session('dummy_user', 'ahmad.fauzi'), 'email' => 'alumni@unipma.ac.id', 'role' => 'alumni'],
        'a' => $alumni,
    ]);
});

Route::get('/tracer', function () {
    $role = session('dummy_role');
    if (!$role) {
        return redirect('/login')->with('err', 'Silakan login atau registrasi akun alumni terlebih dahulu untuk mengisi Tracer Study.');
    }
    if (in_array($role, ['admin', 'superadmin'], true)) {
        return redirect('/admin/tracer')->with('err', 'Akun Admin tidak mengisi kuesioner alumni. Kelola data tracer di sini.');
    }
    $alumni = Alumni::first()?->toArray() ?? [];
    return view('tracer.index', [
        'u' => ['username' => session('dummy_user', 'ahmad.fauzi'), 'email' => 'alumni@unipma.ac.id', 'role' => 'alumni'],
        'a' => $alumni,
        'per' => ['nama' => 'Tracer Study Lulusan 2023/2024', 'mulai' => '2026-09-01', 'selesai' => '2026-12-31'],
        'terbuka' => true,
        'resp' => null,
        'f' => $alumni,
        'jawab' => [],
        'qs' => \App\Models\TracerPertanyaan::orderBy('urutan')->get()->toArray(),
    ]);
});

// --- Rute Area Admin & Superadmin (Terhubung ke Database via AdminController) ---
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard']);
    Route::get('/alumni', [AdminController::class, 'alumni']);
    Route::post('/alumni', [AdminController::class, 'alumniPost']);
    Route::get('/lowongan', [AdminController::class, 'lowongan']);
    Route::post('/lowongan', [AdminController::class, 'lowonganPost']);
    Route::get('/konten', [AdminController::class, 'konten']);
    Route::post('/konten', [AdminController::class, 'kontenPost']);
    Route::get('/tracer', [AdminController::class, 'tracer']);
    Route::post('/tracer', [AdminController::class, 'tracerPost']);
    Route::get('/laporan', [AdminController::class, 'laporan']);
    Route::get('/kelola-admin', [AdminController::class, 'kelolaAdmin']);
});
