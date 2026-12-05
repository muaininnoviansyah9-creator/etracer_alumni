@php
    $hasFlayer = !empty($j['flayer']) && is_file(public_path('uploads/' . $j['flayer']));
    $flayerUrl = $hasFlayer ? asset('uploads/' . $j['flayer']) : '';

    $diffTerbit = max(0, (int)floor((time() - strtotime((string)($j['created_at'] ?? now()))) / 86400));
    $teksTerbit = $diffTerbit === 0 ? 'Hari ini' : ($diffTerbit . ' hari lalu');

    $sisaHari = null;
    if (!empty($j['batas'])) {
        $sisaHari = (int)ceil((strtotime($j['batas'] . ' 23:59:59') - time()) / 86400);
    }

    $kualifikasiList = array_filter(array_map('trim', explode(',', (string)($j['kualifikasi'] ?? ''))));
@endphp

<article class="job-v2 neu">
    <!-- Bagian Thumbnail / Poster Flyer -->
    <div class="job-banner" {!! $hasFlayer ? 'style="background-image:url(\'' . e($flayerUrl) . '\')"' : '' !!}>
        <div class="job-banner-overlay">
            <div class="job-banner-top">
                <span class="jb-pill">{{ $j['kategori'] }}</span>
                <span class="jb-tag">{{ strtoupper($j['tipe']) }}</span>
            </div>
            <div class="job-banner-mid">
                <span class="jb-sub">{{ strtoupper($j['level'] ?: 'REKRUTMEN KARIR') }}</span>
                <h4 class="jb-company">{{ $j['perusahaan'] }}</h4>
                <p class="jb-desc-mini">{{ mb_strimwidth(strip_tags((string)$j['deskripsi']), 0, 58, '…') }}</p>
            </div>
            <div class="job-banner-bot">
                <span>📅 Batas: {{ tgl($j['batas'] ?? null) }}</span>
                @if ($hasFlayer)
                    <button type="button" class="jb-zoom" data-flayer="{{ $flayerUrl }}" data-title="{{ $j['judul'] . ' — ' . $j['perusahaan'] }}">Lihat Flayer Penuh</button>
                @else
                    <span class="jb-noimg">Info Resmi</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Bagian Isi Kartu -->
    <div class="job-body">
        <h3 class="job-title"><a href="{{ url('/lowongan/' . (int)$j['id']) }}">{{ $j['judul'] }}</a></h3>
        <p class="job-co">{{ $j['perusahaan'] }}</p>

        <div class="job-meta-tags">
            <span class="jm-item jm-loc">{!! icon('pin', 13) !!} {{ $j['lokasi'] }}</span>
            <span class="jm-item jm-type">{{ $j['tipe'] }}</span>
            @if (!empty($j['level']))
                <span class="jm-item jm-lvl">🎓 {{ $j['level'] }}</span>
            @endif
        </div>

        <div class="job-qual">
            <div class="job-qual-label">☰ KUALIFIKASI UTAMA:</div>
            @if ($kualifikasiList)
                <ul>
                    @foreach (array_slice($kualifikasiList, 0, 3) as $k)
                        <li>{{ $k }}</li>
                    @endforeach
                </ul>
            @else
                <p class="muted small" style="margin:4px 0 0">{{ mb_strimwidth((string)$j['deskripsi'], 0, 120, '…') }}</p>
            @endif
        </div>

        <div class="job-status-line">
            <span>Terbit: {{ $teksTerbit }}</span>
            @if ($sisaHari !== null)
                <span class="job-sisa {{ $sisaHari <= 5 ? 'urgent' : '' }}">⏳ {{ $sisaHari >= 0 ? 'Sisa ' . $sisaHari . ' Hari' : 'Ditutup' }}</span>
            @endif
        </div>

        <div class="job-actions">
            @if ($hasFlayer)
                <button type="button" class="neu-btn sm job-btn-flayer" data-flayer="{{ $flayerUrl }}" data-title="{{ $j['judul'] . ' — ' . $j['perusahaan'] }}">🖼️ Flayer</button>
            @else
                <span class="neu-btn sm job-btn-flayer disabled" aria-disabled="true">🖼️ Tanpa Flayer</span>
            @endif
            <a class="neu-btn sm primary job-btn-detail" href="{{ url('/lowongan/' . (int)$j['id']) }}">Detail Informasi ↗</a>
        </div>
    </div>
</article>