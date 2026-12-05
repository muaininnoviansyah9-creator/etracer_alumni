<?php

use Illuminate\Support\Facades\Route;

// Data dummy lowongan
$dummyJobs = [
    [
        'id' => 1,
        'judul' => 'Instruktur Teknik Instalasi Tenaga Listrik',
        'perusahaan' => 'SMK Negeri 1 Madiun',
        'kategori' => 'Pendidikan Vokasi',
        'tipe' => 'Full Time',
        'level' => 'S1 Pendidikan Teknik Elektro',
        'lokasi' => 'Kota Madiun, Jawa Timur',
        'batas' => '2026-12-20',
        'created_at' => now()->subDays(2)->toDateTimeString(),
        'flayer' => '',
        'deskripsi' => 'Membimbing praktikum instalasi listrik industri dan sistem kendali PLC untuk siswa SMK jurusan Teknik Ketenagalistrikan.',
        'kualifikasi' => 'Lulusan S1 Pendidikan Teknik Elektro, Menguasai PLC & Instalasi Industri, Komunikatif',
        'link' => 'https://example.com/lamar',
    ],
    [
        'id' => 2,
        'judul' => 'Electrical Maintenance Engineer',
        'perusahaan' => 'PT INKA (Persero)',
        'kategori' => 'Industri Manufaktur',
        'tipe' => 'Kontrak / Full Time',
        'level' => 'Fresh Graduate / Experienced',
        'lokasi' => 'Madiun, Jawa Timur',
        'batas' => '2026-12-15',
        'created_at' => now()->toDateTimeString(),
        'flayer' => '',
        'deskripsi' => 'Melakukan pemeliharaan sistem kelistrikan dan panel otomasi pada lini produksi perkeretaapian.',
        'kualifikasi' => 'Memahami diagram kelistrikan & SCADA, Bersedia bekerja shift, Sehat jasmani',
        'link' => 'https://example.com/inka',
    ],
];

// Data dummy alumni
$dummyAlumni = [
    [
        'nama' => 'Ahmad Fauzi, S.Pd.',
        'jabatan' => 'Guru Produktif Teknik Ketenagalistrikan',
        'tempat_kerja' => 'SMKN 1 Mejayan',
        'tahun_masuk' => 2019,
        'tahun_lulus' => 2023,
        'waktu_tunggu' => 2.5,
        'status_kerja' => 'bekerja',
        'foto' => null,
        'testimoni' => 'Praktikum kelistrikan dan microteaching di PTE UNIPMA sangat relevan saat mengajar di SMK.',
    ],
    [
        'nama' => 'Rina Kartika, S.Pd.',
        'jabatan' => 'Automation & PLC Technician',
        'tempat_kerja' => 'PT Industri Kereta Api',
        'tahun_masuk' => 2020,
        'tahun_lulus' => 2024,
        'waktu_tunggu' => 1.5,
        'status_kerja' => 'bekerja',
        'foto' => null,
        'testimoni' => 'Bekal otomasi industri dari kampus memudahkan adaptasi di lingkungan manufaktur.',
    ],
];

// --- Rute Publik ---
Route::get('/', function () use ($dummyAlumni, $dummyJobs) {
    return view('home.index', [
        'pctKerja' => 88,
        'denom' => 145,
        'avgTunggu' => 2.4,
        'pctResp' => 92,
        'totalAlumni' => 145,
        'unggulan' => $dummyAlumni,
        'jobs' => $dummyJobs,
    ]);
});

Route::get('/alumni', function () use ($dummyAlumni) {
    return view('alumni.index', [
        'total' => count($dummyAlumni),
        'cari' => request('q', ''),
        'th' => (int) request('tahun', 0),
        'tahun' => [['tahun_lulus' => 2024], ['tahun_lulus' => 2023], ['tahun_lulus' => 2022]],
        'list' => $dummyAlumni,
        'sk' => status_kerja_opsi(),
        'page' => 1,
        'pages' => 1,
    ]);
});

Route::get('/lowongan', function () use ($dummyJobs) {
    return view('lowongan.index', [
        'total' => count($dummyJobs),
        'cari' => request('q', ''),
        'kat' => request('kategori', ''),
        'kats' => [['kategori' => 'Pendidikan Vokasi'], ['kategori' => 'Industri Manufaktur']],
        'list' => $dummyJobs,
        'page' => 1,
        'pages' => 1,
    ]);
});

Route::get('/lowongan/{id}', function ($id) use ($dummyJobs) {
    $job = collect($dummyJobs)->firstWhere('id', (int) $id);
    return view('lowongan.detail', ['j' => $job]);
});

// --- Rute Auth (Simulasi 3 Role: Super Admin, Admin Biasa, Alumni) ---
Route::get('/login', fn() => view('auth.login'));
Route::get('/register', fn() => view('auth.register'));
Route::get('/forgot', fn() => view('auth.forgot'));

Route::post('/login', function () {
    $username = strtolower(trim(request('username', '')));

    // Ketik mengandung "super" -> masuk sebagai Super Admin
    if (str_contains($username, 'super')) {
        session(['dummy_role' => 'superadmin', 'dummy_user' => $username ?: 'superadmin.pte']);
        return redirect('/admin')->with('ok', 'Masuk sebagai Super Admin (Akses Penuh).');
    }

    // Ketik mengandung "admin" -> masuk sebagai Admin Biasa
    if (str_contains($username, 'admin')) {
        session(['dummy_role' => 'admin', 'dummy_user' => $username ?: 'admin.pte']);
        return redirect('/admin')->with('ok', 'Masuk sebagai Admin Prodi (Akses Terbatas).');
    }

    // Selain itu -> masuk sebagai Alumni
    session(['dummy_role' => 'alumni', 'dummy_user' => $username ?: 'ahmad.fauzi']);
    return redirect('/profil')->with('ok', 'Masuk sebagai Alumni.');
});

Route::post('/logout', function () {
    session()->forget(['dummy_role', 'dummy_user']);
    return redirect('/login')->with('ok', 'Anda telah keluar.');
});

// --- Rute Area Alumni ---
$dummyUserAlumni = [
    'username' => 'ahmad.fauzi',
    'email' => 'ahmad.fauzi@alumni.unipma.ac.id',
    'role' => 'alumni'
];

$dummyProfilAlumni = [
    'nim' => '1905103012',
    'nama' => 'Ahmad Fauzi, S.Pd.',
    'no_hp' => '081234567890',
    'alamat' => 'Jl. Thamrin No. 45, Kota Madiun',
    'tahun_masuk' => 2019,
    'tahun_lulus' => 2023,
    'status_kerja' => 'bekerja',
    'tempat_kerja' => 'SMKN 1 Mejayan',
    'jabatan' => 'Guru Produktif Teknik Ketenagalistrikan',
    'waktu_tunggu' => 2.5,
    'foto' => null,
    'is_public' => true,
    'testimoni' => 'Praktikum kelistrikan dan microteaching di PTE UNIPMA sangat relevan saat mengajar di SMK.',
];

Route::get('/profil', function () use ($dummyUserAlumni, $dummyProfilAlumni) {
    return view('profil.index', [
        'u' => $dummyUserAlumni,
        'a' => $dummyProfilAlumni,
        'sk' => status_kerja_opsi(),
        'per' => ['nama' => 'Tracer Study Lulusan 2023/2024'],
        'resp' => [
            'status' => 'valid',
            'dikirim_at' => '2026-10-15 09:30:00',
            'catatan_admin' => 'Data lengkap dan valid untuk borang LAM-PT.'
        ],
    ]);
});

Route::get('/profil/edit', function () use ($dummyUserAlumni, $dummyProfilAlumni) {
    return view('profil.edit', [
        'u' => $dummyUserAlumni,
        'a' => $dummyProfilAlumni,
    ]);
});

// Wajib login sebagai alumni untuk mengakses halaman Tracer
Route::get('/tracer', function () use ($dummyProfilAlumni) {
    $role = session('dummy_role');

    // Jika pengunjung belum login, arahkan ke halaman login dengan pesan peringatan
    if (!$role) {
        return redirect('/login')->with('err', 'Silakan login atau registrasi akun alumni terlebih dahulu untuk mengisi Tracer Study.');
    }

    // Jika yang login adalah Admin/Superadmin, arahkan ke kelola data tracer admin
    if (in_array($role, ['admin', 'superadmin'], true)) {
        return redirect('/admin/tracer')->with('err', 'Akun Admin tidak mengisi kuesioner alumni. Kelola data tracer di sini.');
    }

    $username = session('dummy_user', 'ahmad.fauzi');
    $userAlumni = [
        'username' => $username,
        'email'    => $username . '@alumni.unipma.ac.id',
        'role'     => 'alumni',
    ];

    return view('tracer.index', [
        'u'       => $userAlumni,
        'a'       => $dummyProfilAlumni,
        'per'     => ['nama' => 'Tracer Study Lulusan 2023/2024', 'mulai' => '2026-09-01', 'selesai' => '2026-12-31'],
        'terbuka' => true,
        'resp'    => null,
        'f'       => $dummyProfilAlumni,
        'jawab'   => [1 => '5', 2 => 'Sangat Selaras'],
        'qs'      => [
            ['id' => 1, 'teks' => 'Tingkat penguasaan kompetensi kelistrikan & otomasi industri saat lulus', 'tipe' => 'skala', 'opsi' => ''],
            ['id' => 2, 'teks' => 'Kesesuaian bidang pekerjaan pertama dengan latar belakang Pendidikan Teknik Elektro', 'tipe' => 'pilihan', 'opsi' => 'Sangat Selaras|Selaras|Cukup Selaras|Kurang Selaras'],
            ['id' => 3, 'teks' => 'Saran pengembangan mata kuliah praktikum untuk kurikulum mendatang', 'tipe' => 'teks', 'opsi' => ''],
        ],
    ]);
});

// Simulasi simpan kuesioner tracer
Route::post('/tracer', function () {
    if (session('dummy_role') !== 'alumni') {
        return redirect('/login')->with('err', 'Sesi berakhir. Silakan login kembali.');
    }
    return redirect('/profil')->with('ok', 'Data Tracer Study berhasil disimpan dan menunggu verifikasi admin.');
});

// Helper untuk mengambil user admin aktif dari session simulasi
$getAdminUser = function () {
    $role = session('dummy_role', 'superadmin');
    $username = session('dummy_user', 'superadmin.pte');
    return [
        'id' => 1,
        'username' => $username,
        'email' => $username . '@unipma.ac.id',
        'role' => $role
    ];
};

// --- Rute Dummy Area Admin & Superadmin ---
$getAdminUser = function () {
    // Default disetel ke 'admin' biasa agar tab Kelola Admin otomatis tersembunyi
    $role     = session('dummy_role', 'admin');
    $username = session('dummy_user', 'operator.pte');
    return [
        'id'       => 1,
        'username' => $username,
        'email'    => $username . '@unipma.ac.id',
        'role'     => $role,
    ];
};

Route::prefix('admin')->group(function () use ($getAdminUser, $dummyAlumni, $dummyJobs) {
    // 1. Dasbor Admin
    Route::get('/', function () use ($getAdminUser) {
        return view('admin.dashboard', [
            'u'       => $getAdminUser(),
            'st'      => [['Total Alumni', 145], ['Sudah Isi Tracer', 132], ['Menunggu Verifikasi', 4], ['Lowongan Aktif', 8]],
            'pending' => [
                ['id' => 10, 'nama' => 'Budi Santoso, S.Pd.', 'nim' => '2005103044', 'periode' => 'Tracer Study 2023/2024', 'dikirim_at' => now()->subDay()->toDateTimeString()],
            ],
        ]);
    });

    // 2. Kelola Data Alumni
    Route::get('/alumni', function () use ($getAdminUser, $dummyAlumni) {
        $form = null;
        if (request()->has('baru')) {
            $form = ['id' => 0, 'nim' => '', 'nama' => '', 'tahun_masuk' => '', 'tahun_lulus' => '', 'no_hp' => '', 'alamat' => '', 'status_kerja' => '', 'waktu_tunggu' => '', 'tempat_kerja' => '', 'jabatan' => '', 'testimoni' => '', 'is_public' => 1, 'tampil_beranda' => 0];
        } elseif (request()->has('edit')) {
            $form = array_merge($dummyAlumni[0], ['id' => 1, 'no_hp' => '081234567890', 'alamat' => 'Madiun', 'is_public' => 1, 'tampil_beranda' => 1]);
        }
        $list = collect($dummyAlumni)->map(fn($item, $idx) => array_merge($item, ['id' => $idx + 1, 'nim' => '19051030' . ($idx + 10), 'user_id' => $idx + 1, 'is_public' => 1]))->all();
        return view('admin.alumni', [
            'u'     => $getAdminUser(),
            'form'  => $form,
            'cari'  => request('q', ''),
            'list'  => $list,
            'page'  => 1,
            'pages' => 1,
        ]);
    });

    // 3. Kelola Lowongan
    Route::get('/lowongan', function () use ($getAdminUser, $dummyJobs) {
        $form = null;
        if (request()->has('baru')) {
            $form = ['id' => 0, 'judul' => '', 'perusahaan' => '', 'kategori' => '', 'lokasi' => '', 'tipe' => '', 'level' => '', 'batas' => '', 'deskripsi' => '', 'kualifikasi' => '', 'link' => '', 'aktif' => 1, 'flayer' => ''];
        } elseif (request()->has('edit')) {
            $form = array_merge($dummyJobs[0], ['aktif' => 1]);
        }
        $list = collect($dummyJobs)->map(fn($j) => array_merge($j, ['aktif' => 1]))->all();
        return view('admin.lowongan', [
            'u'    => $getAdminUser(),
            'form' => $form,
            'list' => $list,
        ]);
    });

    // 4. Kelola Konten Beranda (Sinkron dengan $dummyAlumni)
    Route::get('/konten', function () use ($getAdminUser, $dummyAlumni) {
        $grup = [
            'Hero' => [
                'hero_badge'     => 'Label kecil',
                'hero_judul'     => 'Judul utama',
                'hero_deskripsi' => 'Deskripsi',
            ],
            'Panduan alur' => [
                'langkah_judul'     => 'Judul bagian',
                'langkah_deskripsi' => 'Deskripsi bagian',
            ],
            'Banner ajakan' => [
                'cta_judul' => 'Judul',
                'cta_isi'   => 'Isi',
            ],
            'Footer' => [
                'footer_deskripsi'  => 'Deskripsi',
                'footer_departemen' => 'Departemen',
                'footer_fakultas'   => 'Fakultas',
                'footer_alamat'     => 'Alamat',
                'footer_email'      => 'Email',
                'footer_telepon'    => 'Telepon',
                'footer_jam'        => 'Jam layanan',
            ],
            'Langkah 1' => [
                'langkah1_judul' => 'Judul',
                'langkah1_isi'   => 'Isi',
                'langkah1_meta'  => 'Keterangan kecil',
            ],
            'Langkah 2' => [
                'langkah2_judul' => 'Judul',
                'langkah2_isi'   => 'Isi',
                'langkah2_meta'  => 'Keterangan kecil',
            ],
            'Langkah 3' => [
                'langkah3_judul' => 'Judul',
                'langkah3_isi'   => 'Isi',
                'langkah3_meta'  => 'Keterangan kecil',
            ],
            'Langkah 4' => [
                'langkah4_judul' => 'Judul',
                'langkah4_isi'   => 'Isi',
                'langkah4_meta'  => 'Keterangan kecil',
            ],
        ];

        // Default mencentang semua alumni yang ada di $dummyAlumni
        $defaultIds  = range(1, count($dummyAlumni));
        $unggulanIds = session('dummy_unggulan', $defaultIds);

        // Ambil kandidat langsung dari $dummyAlumni yang sudah ada
        $kandidat = collect($dummyAlumni)->map(function ($a, $index) use ($unggulanIds) {
            $id = $index + 1;
            return array_merge($a, [
                'id'             => $id,
                'tampil_beranda' => in_array($id, $unggulanIds, true),
            ]);
        })->all();

        return view('admin.konten', [
            'u'        => $getAdminUser(),
            'grup'     => $grup,
            'kandidat' => $kandidat,
        ]);
    });
    // 5. Kelola Data Tracer
    Route::get('/tracer', function () use ($getAdminUser) {
        $tab = request('tab', 'periode');
        $periodes = [
            ['id' => 1, 'nama' => 'Tracer Study Lulusan 2023/2024', 'mulai' => '2026-09-01', 'selesai' => '2026-12-31', 'aktif' => 1, 'respon_count' => 132],
            ['id' => 2, 'nama' => 'Tracer Study Lulusan 2022/2023', 'mulai' => '2025-09-01', 'selesai' => '2025-12-31', 'aktif' => 0, 'respon_count' => 118],
        ];
        $qs = [
            ['id' => 1, 'periode_id' => 1, 'urutan' => 1, 'teks' => 'Penguasaan kompetensi kelistrikan & otomasi industri', 'tipe' => 'skala', 'opsi' => ''],
            ['id' => 2, 'periode_id' => 1, 'urutan' => 2, 'teks' => 'Kesesuaian bidang kerja dengan prodi', 'tipe' => 'pilihan', 'opsi' => 'Sangat Selaras|Selaras|Cukup Selaras'],
        ];
        return view('admin.tracer', [
            'u'        => $getAdminUser(),
            'tabs'     => ['periode' => 'Periode Tracer', 'pertanyaan' => 'Daftar Pertanyaan', 'respon' => 'Respon Alumni'],
            'tab'      => $tab,
            'periodes' => $periodes,
            'pid'      => 1,
            'list'     => $qs,
            'f'        => request()->has('baru') || request()->has('edit') ? ['id' => 0, 'periode_id' => 1, 'nama' => '', 'mulai' => '', 'selesai' => '', 'aktif' => 1, 'teks' => '', 'tipe' => 'skala', 'urutan' => 3, 'opsi' => ''] : null,
            'res'      => [
                'page'  => 1,
                'pages' => 1,
                'list'  => [
                    ['id' => 10, 'nama' => 'Budi Santoso, S.Pd.', 'nim' => '2005103044', 'tahun_lulus' => 2024, 'periode' => 'Tracer Study Lulusan 2023/2024', 'dikirim_at' => now()->toDateTimeString(), 'status' => 'menunggu'],
                ],
            ],
            'r'        => ['id' => 10, 'nama' => 'Budi Santoso, S.Pd.', 'nim' => '2005103044', 'periode' => 'Tracer Study Lulusan 2023/2024', 'dikirim_at' => now()->toDateTimeString(), 'status_kerja' => 'bekerja', 'tempat_kerja' => 'PT PLN (Persero)', 'jabatan' => 'Junior Engineer', 'waktu_tunggu' => 1.5, 'status' => 'menunggu', 'catatan_admin' => ''],
            'qs'       => $qs,
            'jw'       => [1 => '5', 2 => 'Sangat Selaras'],
        ]);
    });

    // 6. Laporan Tracer Study
    Route::get('/laporan', function () use ($getAdminUser, $dummyAlumni) {
        return view('admin.laporan', [
            'u'        => $getAdminUser(),
            'periodes' => [['id' => 1, 'nama' => 'Tracer Study Lulusan 2023/2024']],
            'pid'      => 1,
            'tahun'    => '',
            'tot'      => 145,
            'resp'     => 132,
            'ver'      => 128,
            'avgWt'    => 2.4,
            'ket'      => 'Periode Tracer Study Lulusan 2023/2024 · Semua Angkatan',
            'sk'       => status_kerja_opsi(),
            'byStatus' => ['bekerja' => 105, 'wirausaha' => 12, 'studi' => 10, 'mencari' => 5],
            'skala'    => [
                ['teks' => 'Kompetensi Ketenagalistrikan & Otomasi', 'rata' => 4.65],
                ['teks' => 'Kemampuan Pedagogik & Microteaching SMK', 'rata' => 4.72],
            ],
            'data'     => collect($dummyAlumni)->map(fn($a, $i) => array_merge($a, ['nim' => '19051030' . ($i + 10), 'rstatus' => 'terverifikasi']))->all(),
        ]);
    });

    // 7. Kelola Admin (HANYA SUPERADMIN)
    Route::get('/kelola-admin', function () use ($getAdminUser) {
        $currentUser = $getAdminUser();

        if ($currentUser['role'] !== 'superadmin') {
            abort(403, 'Akses Ditolak. Hanya Super Admin yang diizinkan mengakses halaman Kelola Admin.');
        }

        return view('admin.kelola_admin', [
            'u'      => $currentUser,
            'me'     => $currentUser,
            'admins' => [
                ['id' => 1, 'username' => 'superadmin.pte', 'email' => 'superadmin.pte@unipma.ac.id', 'role' => 'superadmin'],
                ['id' => 2, 'username' => 'operator.pte', 'email' => 'operator.pte@unipma.ac.id', 'role' => 'admin'],
            ],
        ]);
    });
});