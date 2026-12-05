<?php

if (!function_exists('icon')) {
    function icon(string $n, int $s = 18): string
    {
        $p = [
            'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
            'users'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.6 3-6 7-6s7 2.4 7 6"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14c2.4.6 4 2.4 4 5"/>',
            'case'   => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/>',
            'form'   => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>',
            'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'check'  => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
            'plus'   => '<path d="M12 5v14M5 12h14"/>',
            'edit'   => '<path d="M4 20h4L19 9l-4-4L4 16v4z"/>',
            'trash'  => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
            'dl'     => '<path d="M12 4v11M7 11l5 5 5-5M4 20h16"/>',
            'print'  => '<path d="M7 9V3h10v6M7 17H4v-7h16v7h-3M7 14h10v7H7z"/>',
            'out'    => '<path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/>',
            'home'   => '<path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
            'bolt'   => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
            'pin'    => '<path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
            'chart'  => '<path d="M4 20V4M4 20h16M8 16v-5M13 16V8M18 16v-8"/>',
        ][$n] ?? '';

        return '<svg class="ic" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
    }
}


if (!function_exists('setting')) {
    function setting(string $k, string $d = ''): string
    {
        // Mengambil dari session jika admin sudah menyimpan perubahan di mode preview frontend
        $saved = session('dummy_settings', []);
        if (isset($saved[$k])) {
            return (string) $saved[$k];
        }

        $defaults = [
            // 1. Hero
            'hero_badge'        => 'Tracer Study & Relevansi Kurikulum PTE',
            'hero_judul'        => 'Portal Penelusuran Karir Alumni Pendidikan Teknik Elektro',
            'hero_deskripsi'    => 'Menghubungkan jejak langkah lulusan, memperkuat sinergi industri kelistrikan, serta mengevaluasi relevansi kurikulum vokasi secara berkelanjutan demi keunggulan mutu prodi.',

            // 2. Panduan Alur
            'langkah_judul'     => 'Panduan Alur Pengisian Tracer Bagi Alumni',
            'langkah_deskripsi' => 'Empat langkah ringkas dalam mendukung akreditasi program studi serta pemutakhiran jejaring keprofesian.',

            // 3. Banner Ajakan (CTA)
            'cta_judul'         => 'Alumni PTE yang belum mengisi kuesioner periode ini?',
            'cta_isi'           => 'Partisipasi Anda berkontribusi nyata pada akreditasi nasional dan evaluasi kurikulum.',

            // 4. Footer
            'footer_deskripsi'  => 'Sistem Penelusuran Alumni Program Studi S1 Pendidikan Teknik Elektro. Memetakan capaian lulusan, relevansi kurikulum, dan penguatan kemitraan industri.',
            'footer_departemen' => 'Program Studi Pendidikan Teknik Elektro',
            'footer_fakultas'   => 'Fakultas Keguruan dan Ilmu Pendidikan (FKIP)',
            'footer_alamat'     => 'Jl. Setiabudi No. 85, Kampus 1 Universitas PGRI Madiun',
            'footer_email'      => 'tracer.pte@unipma.ac.id',
            'footer_telepon'    => '(0351) 462986 ext. 3204',
            'footer_jam'        => 'Senin – Jumat, 08.00 – 16.00 WIB',

            // 5. Langkah 1
            'langkah1_judul'    => 'Registrasi Akun',
            'langkah1_isi'      => 'Daftar menggunakan email aktif alumni dan buat kata sandi untuk mengakses akun tracer portal.',
            'langkah1_meta'     => 'Langkah Awal',

            // 6. Langkah 2
            'langkah2_judul'    => 'Verifikasi NIM',
            'langkah2_isi'      => 'Sistem mencocokkan Nomor Induk Mahasiswa (NIM) dengan basis data kelulusan akademik prodi PTE.',
            'langkah2_meta'     => 'Otorisasi Valid',

            // 7. Langkah 3
            'langkah3_judul'    => 'Pengisian Kuesioner',
            'langkah3_isi'      => 'Lengkapi riwayat karir, waktu tunggu, kesesuaian kurikulum, dan evaluasi proses pembelajaran prodi.',
            'langkah3_meta'     => 'Estimasi 7–10 Menit',

            // 8. Langkah 4
            'langkah4_judul'    => 'Profil Aktif & Pantau',
            'langkah4_isi'      => 'Profil terdaftar resmi di direktori. Anda dapat melamar lowongan kerja eksklusif serta menerima sertifikat tracer.',
            'langkah4_meta'     => 'Selesai & Terhubung',
        ];

        return $defaults[$k] ?? $d;
    }
}

if (!function_exists('tgl')) {
    function tgl(?string $d): string
    {
        if (!$d) return '-';
        $b = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t = strtotime($d);
        return date('j', $t) . ' ' . $b[(int)date('n', $t)] . ' ' . date('Y', $t);
    }
}

if (!function_exists('foto_url')) {
    function foto_url(?string $f, string $nama = ''): string
    {
        if ($f && is_file(public_path('uploads/' . $f))) {
            return asset('uploads/' . $f);
        }
        $initial = mb_strtoupper(mb_substr($nama ?: '?', 0, 1));
        return 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#dfe5f0"/><text x="32" y="41" font-size="26" text-anchor="middle" font-family="Arial" fill="#0b1d4a">' . e($initial) . '</text></svg>');
    }
}

if (!function_exists('status_kerja_opsi')) {
    function status_kerja_opsi(): array
    {
        return [
            'bekerja'   => 'Bekerja (full time)',
            'wirausaha' => 'Wirausaha',
            'studi'     => 'Melanjutkan studi',
            'mencari'   => 'Mencari kerja',
            'lainnya'   => 'Lainnya',
        ];
    }
}
if (!function_exists('pager')) {
    function pager(int $page, int $pages): string
    {
        if ($pages <= 1) return '';
        $qs = request()->query();
        $h = '<nav class="pager" aria-label="Halaman">';
        for ($i = 1; $i <= $pages; $i++) {
            $qs['p'] = $i;
            $activeClass = $i === $page ? ' active' : '';
            $h .= '<a class="neu-btn sm' . $activeClass . '" href="?' . e(http_build_query($qs)) . '">' . $i . '</a>';
        }
        return $h . '</nav>';
    }
}