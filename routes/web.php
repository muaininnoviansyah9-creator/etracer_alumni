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
    $input = trim(request('username', ''));
    $password = (string) request('password', '');

    // 1. Cek akun asli di tabel users (MySQL) berdasarkan username atau email
    $user = \App\Models\User::where('username', $input)
        ->orWhere('email', $input)
        ->first();

    if ($user) {
        if (!\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            return back()->with('err', 'Password salah untuk akun ' . $user->username . '.')->withInput();
        }

        session([
            'dummy_role' => $user->role,
            'dummy_user' => $user->username,
            'user_id'    => $user->id,
        ]);

        if (in_array($user->role, ['superadmin', 'admin'], true)) {
            $label = $user->role === 'superadmin' ? 'Super Admin (Akses Penuh)' : 'Admin Prodi (Akses Terbatas)';
            return redirect('/admin')->with('ok', 'Masuk sebagai ' . $label . '.');
        }

        return redirect('/profil')->with('ok', 'Masuk sebagai Alumni.');
    }

    // 2. Fallback dummy login jika akun belum ada di database
    $username = strtolower($input);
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

Route::match(['get', 'post'], '/logout', function () {
    session()->forget(['dummy_role', 'dummy_user', 'user_id']);
    return redirect('/login')->with('ok', 'Anda telah keluar.');
});

// --- Rute Area Alumni ---
$resolveCurrentAlumni = function () {
    $userId = session('user_id');
    $username = session('dummy_user');

    $user = $userId
        ? \App\Models\User::find($userId)
        : ($username ? \App\Models\User::where('username', $username)->orWhere('email', $username)->first() : null);

    $alumni = null;
    if ($user) {
        $alumni = \App\Models\Alumni::where('user_id', $user->id)->first();
        if (!$alumni && $user->email) {
            $alumni = \App\Models\Alumni::where('email', $user->email)->first();
        }
    }

    if (!$alumni) {
        $alumni = \App\Models\Alumni::first();
    }

    return [$user, $alumni];
};

Route::get('/profil', function () use ($resolveCurrentAlumni) {
    if (!session('dummy_role')) {
        return redirect('/login')->with('err', 'Silakan login terlebih dahulu.');
    }

    [$user, $alumniObj] = $resolveCurrentAlumni();
    $alumni = $alumniObj ? $alumniObj->toArray() : [];

    $periodeQuery = \App\Models\TracerPeriode::query();
    if (\Illuminate\Support\Facades\Schema::hasColumn('tracer_periode', 'is_aktif')) {
        $periodeQuery->where('is_aktif', 1);
    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('tracer_periode', 'aktif')) {
        $periodeQuery->where('aktif', 1);
    }
    $periode = $periodeQuery->latest('id')->first() ?? \App\Models\TracerPeriode::latest('id')->first();

    $resp = null;
    if ($alumniObj && $periode) {
        $respObj = \App\Models\TracerRespon::where('alumni_id', $alumniObj->id)
            ->where('periode_id', $periode->id)
            ->first();
        $resp = $respObj ? $respObj->toArray() : null;
    }

    $riwayatKerja = [];
    if ($alumniObj && \Illuminate\Support\Facades\Schema::hasTable('riwayat_pekerjaan')) {
        $riwayatKerja = \Illuminate\Support\Facades\DB::table('riwayat_pekerjaan')
            ->where('alumni_id', $alumniObj->id)
            ->orderByDesc('is_aktif')
            ->orderByDesc('id')
            ->get()
            ->map(fn($r) => (array) $r)
            ->toArray();
    }

    return view('profil.index', [
        'u' => [
            'username' => $user->username ?? session('dummy_user', 'ahmad.fauzi'),
            'email'    => $user->email ?? ($alumni['email'] ?? 'alumni@unipma.ac.id'),
            'role'     => 'alumni',
        ],
        'a'            => $alumni,
        'sk'           => status_kerja_opsi(),
        'per'          => $periode ? $periode->toArray() : ['nama' => 'Tracer Study Lulusan'],
        'resp'         => $resp,
        'riwayatKerja' => $riwayatKerja,
    ]);
});

Route::post('/profil/pekerjaan', function (\Illuminate\Http\Request $request) use ($resolveCurrentAlumni) {
    if (!session('dummy_role')) {
        return redirect('/login')->with('err', 'Silakan login terlebih dahulu.');
    }

    [$user, $alumniObj] = $resolveCurrentAlumni();
    if (!$alumniObj) {
        return redirect('/profil')->with('err', 'Data alumni tidak ditemukan.');
    }

    $request->validate([
        'tempat_kerja' => 'required|string|max:180',
        'jabatan'      => 'nullable|string|max:150',
        'tahun_mulai'  => 'nullable|string|max:20',
        'tahun_selesai'=> 'nullable|string|max:20',
    ]);

    $isAktif = $request->has('is_aktif');
    if ($isAktif) {
        \Illuminate\Support\Facades\DB::table('riwayat_pekerjaan')
            ->where('alumni_id', $alumniObj->id)
            ->update(['is_aktif' => 0]);
    }

    \Illuminate\Support\Facades\DB::table('riwayat_pekerjaan')->insert([
        'alumni_id'     => $alumniObj->id,
        'status_kerja'  => $request->input('status_kerja', 'bekerja'),
        'tempat_kerja'  => trim((string) $request->input('tempat_kerja')),
        'jabatan'       => trim((string) $request->input('jabatan', '')),
        'tahun_mulai'   => trim((string) $request->input('tahun_mulai', '')),
        'tahun_selesai' => $isAktif ? 'Sekarang' : trim((string) $request->input('tahun_selesai', '')),
        'is_aktif'      => $isAktif ? 1 : 0,
        'created_at'    => now(),
        'updated_at'    => now(),
    ]);

    // Sinkronkan juga pekerjaan utama di tabel alumni jika ditandai sebagai pekerjaan saat ini
    if ($isAktif) {
        $alumniObj->status_kerja = $request->input('status_kerja', $alumniObj->status_kerja ?: 'bekerja');
        $alumniObj->tempat_kerja = trim((string) $request->input('tempat_kerja'));
        $alumniObj->jabatan      = trim((string) $request->input('jabatan', ''));
        $alumniObj->save();
    }

    return redirect('/profil')->with('ok', 'Riwayat pekerjaan baru berhasil ditambahkan tanpa menghapus riwayat lama.');
});

Route::post('/profil/pekerjaan/hapus', function (\Illuminate\Http\Request $request) use ($resolveCurrentAlumni) {
    if (!session('dummy_role')) {
        return redirect('/login');
    }
    [$user, $alumniObj] = $resolveCurrentAlumni();
    if ($alumniObj) {
        \Illuminate\Support\Facades\DB::table('riwayat_pekerjaan')
            ->where('id', (int) $request->input('id'))
            ->where('alumni_id', $alumniObj->id)
            ->delete();
    }
    return redirect('/profil')->with('ok', 'Item riwayat pekerjaan dihapus.');
});

Route::get('/profil/edit', function () use ($resolveCurrentAlumni) {
    if (!session('dummy_role')) {
        return redirect('/login')->with('err', 'Silakan login terlebih dahulu.');
    }

    [$user, $alumniObj] = $resolveCurrentAlumni();
    $alumni = $alumniObj ? $alumniObj->toArray() : [];

    return view('profil.edit', [
        'u' => [
            'username' => $user->username ?? session('dummy_user', 'ahmad.fauzi'),
            'email'    => $user->email ?? ($alumni['email'] ?? 'alumni@unipma.ac.id'),
            'role'     => 'alumni',
        ],
        'a' => $alumni,
    ]);
});

Route::post('/profil/edit', function (\Illuminate\Http\Request $request) use ($resolveCurrentAlumni) {
    if (!session('dummy_role')) {
        return redirect('/login')->with('err', 'Silakan login terlebih dahulu.');
    }

    [$user, $alumniObj] = $resolveCurrentAlumni();
    if (!$alumniObj) {
        return redirect('/profil')->with('err', 'Data profil alumni tidak ditemukan.');
    }

    $alumniObj->nama         = trim((string) $request->input('nama', $alumniObj->nama));
    $alumniObj->no_hp        = trim((string) $request->input('no_hp', $alumniObj->no_hp));
    $alumniObj->alamat       = trim((string) $request->input('alamat', $alumniObj->alamat));
    $alumniObj->status_kerja = $request->input('status_kerja', $alumniObj->status_kerja);
    $alumniObj->jabatan      = trim((string) $request->input('jabatan', $alumniObj->jabatan));
    $alumniObj->tempat_kerja = trim((string) $request->input('tempat_kerja', $alumniObj->tempat_kerja));

    if (\Illuminate\Support\Facades\Schema::hasColumn('alumni', 'is_public')) {
        $alumniObj->is_public = $request->has('is_public') ? 1 : 0;
    }

    if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
        $dir = public_path('uploads/alumni');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $ext = $request->file('foto')->getClientOriginalExtension();
        $filename = 'alumni_' . $alumniObj->id . '_' . time() . '.' . $ext;
        $request->file('foto')->move($dir, $filename);
        $alumniObj->foto = 'uploads/alumni/' . $filename;
    }

    $alumniObj->save();

    if ($user) {
        $emailBaru = trim((string) $request->input('email', ''));
        if ($emailBaru !== '') {
            $user->email = $emailBaru;
        }
        $pwBaru = (string) $request->input('pw_baru', '');
        if ($pwBaru !== '' && strlen($pwBaru) >= 8) {
            $user->password = \Illuminate\Support\Facades\Hash::make($pwBaru);
        }
        $user->save();
    }

    return redirect('/profil')->with('ok', 'Data pribadi dan riwayat pekerjaan berhasil diperbarui.');
});

Route::get('/tracer', function () use ($resolveCurrentAlumni) {
    $role = session('dummy_role');
    if (!$role) {
        return redirect('/login')->with('err', 'Silakan login atau registrasi akun alumni terlebih dahulu untuk mengisi Tracer Study.');
    }
    if (in_array($role, ['admin', 'superadmin'], true)) {
        return redirect('/admin/tracer')->with('err', 'Akun Admin tidak mengisi kuesioner alumni. Kelola data tracer di sini.');
    }

    [$user, $alumniObj] = $resolveCurrentAlumni();
    $alumni = $alumniObj ? $alumniObj->toArray() : [];

    $periodeQuery = \App\Models\TracerPeriode::query();
    if (\Illuminate\Support\Facades\Schema::hasColumn('tracer_periode', 'is_aktif')) {
        $periodeQuery->where('is_aktif', 1);
    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('tracer_periode', 'aktif')) {
        $periodeQuery->where('aktif', 1);
    }
    $periode = $periodeQuery->latest('id')->first() ?? \App\Models\TracerPeriode::latest('id')->first();

    $respObj = null;
    $jawabMap = [];
    if ($alumniObj && $periode) {
        $respObj = \App\Models\TracerRespon::where('alumni_id', $alumniObj->id)
            ->where('periode_id', $periode->id)
            ->first();
        if ($respObj) {
            $jwCols = \Illuminate\Support\Facades\Schema::getColumnListing('tracer_jawaban');
            $fkCol  = in_array('respon_id', $jwCols, true) ? 'respon_id' : (in_array('tracer_respon_id', $jwCols, true) ? 'tracer_respon_id' : 'respon_id');
            $valCol = in_array('nilai', $jwCols, true) ? 'nilai' : (in_array('jawaban', $jwCols, true) ? 'jawaban' : 'isi');
            $jawabMap = \App\Models\TracerJawaban::where($fkCol, $respObj->id)
                ->pluck($valCol, 'pertanyaan_id')
                ->toArray();
        }
    }

    return view('tracer.index', [
        'u' => [
            'username' => $user->username ?? session('dummy_user', 'ahmad.fauzi'),
            'email'    => $user->email ?? ($alumni['email'] ?? 'alumni@unipma.ac.id'),
            'role'     => 'alumni',
        ],
        'a'       => $alumni,
        'per'     => $periode ? $periode->toArray() : ['nama' => 'Tracer Study Lulusan', 'mulai' => '2026-09-01', 'selesai' => '2026-12-31'],
        'terbuka' => true,
        'resp'    => $respObj ? $respObj->toArray() : null,
        'f'       => $alumni,
        'jawab'   => $jawabMap,
        'qs'      => \App\Models\TracerPertanyaan::orderBy('urutan')->get()->toArray(),
    ]);
});

Route::post('/tracer', function (\Illuminate\Http\Request $request) use ($resolveCurrentAlumni) {
    $role = session('dummy_role');
    if (!$role || in_array($role, ['admin', 'superadmin'], true)) {
        return redirect('/login')->with('err', 'Akses tidak valid.');
    }

    [$user, $alumniObj] = $resolveCurrentAlumni();
    if (!$alumniObj) {
        return redirect('/tracer')->with('err', 'Data alumni tidak ditemukan.');
    }

    $periodeQuery = \App\Models\TracerPeriode::query();
    if (\Illuminate\Support\Facades\Schema::hasColumn('tracer_periode', 'is_aktif')) {
        $periodeQuery->where('is_aktif', 1);
    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('tracer_periode', 'aktif')) {
        $periodeQuery->where('aktif', 1);
    }
    $periode = $periodeQuery->latest('id')->first() ?? \App\Models\TracerPeriode::latest('id')->first();
    if (!$periode) {
        return redirect('/tracer')->with('err', 'Belum ada periode Tracer Study yang aktif.');
    }

    // Aturan bisnis: 1 alumni hanya bisa mengisi Tracer Study 1 kali per periode
    $sudahIsi = \App\Models\TracerRespon::where('alumni_id', $alumniObj->id)
        ->where('periode_id', $periode->id)
        ->exists();

    if ($sudahIsi) {
        return redirect('/tracer')->with('err', 'Anda sudah mengisi kuesioner Tracer Study pada periode ini (maksimal 1 kali pengisian). Untuk pembaruan pekerjaan, silakan gunakan menu Edit Profil.');
    }

    // Sinkronkan juga data pekerjaan & testimoni terbaru ke tabel alumni
    $alumniObj->status_kerja = $request->input('status_kerja', $alumniObj->status_kerja);
    if ($request->filled('waktu_tunggu') && \Illuminate\Support\Facades\Schema::hasColumn('alumni', 'waktu_tunggu')) {
        $alumniObj->waktu_tunggu = (float) $request->input('waktu_tunggu');
    }
    $alumniObj->tempat_kerja = trim((string) $request->input('tempat_kerja', $alumniObj->tempat_kerja));
    $alumniObj->jabatan      = trim((string) $request->input('jabatan', $alumniObj->jabatan));
    if ($request->filled('testimoni') && \Illuminate\Support\Facades\Schema::hasColumn('alumni', 'testimoni')) {
        $alumniObj->testimoni = trim((string) $request->input('testimoni'));
    }
    $alumniObj->save();

    // Simpan header respon tracer
    $respon = new \App\Models\TracerRespon();
    $respon->alumni_id  = $alumniObj->id;
    $respon->periode_id = $periode->id;
    $respon->status     = 'menunggu';
    if (\Illuminate\Support\Facades\Schema::hasColumn('tracer_respon', 'dikirim_at')) {
        $respon->dikirim_at = now();
    }
    $respon->save();

    // Simpan setiap jawaban pertanyaan q[pertanyaan_id]
    $jawabanInput = $request->input('q', []);
    if (is_array($jawabanInput)) {
        foreach ($jawabanInput as $pertanyaanId => $nilai) {
            if ($nilai !== null && $nilai !== '') {
                $jwCols = \Illuminate\Support\Facades\Schema::getColumnListing('tracer_jawaban');
                $fkCol  = in_array('respon_id', $jwCols, true) ? 'respon_id' : (in_array('tracer_respon_id', $jwCols, true) ? 'tracer_respon_id' : 'respon_id');
                $valCol = in_array('nilai', $jwCols, true) ? 'nilai' : (in_array('jawaban', $jwCols, true) ? 'jawaban' : 'isi');
                $jw = new \App\Models\TracerJawaban();
                $jw->{$fkCol}      = $respon->id;
                $jw->pertanyaan_id = (int) $pertanyaanId;
                $jw->{$valCol}     = is_array($nilai) ? implode(', ', $nilai) : (string) $nilai;
                $jw->save();
            }
        }
    }

    return redirect('/tracer')->with('ok', 'Terima kasih! Kuesioner Tracer Study berhasil dikirim dan terkunci. Pembaruan data pekerjaan selanjutnya dapat dilakukan melalui menu Edit Profil.');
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
    Route::post('/kelola-admin', [AdminController::class, 'kelolaAdminPost']);
});

