<html>
<head><meta charset="utf-8"></head>
<body>
    <h3>Laporan Tracer Study PTE</h3>
    <p>{{ $ket ?? '' }}</p>
    <table border="1">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Tahun Lulus</th>
            <th>Status</th>
            <th>Tempat Kerja</th>
            <th>Jabatan</th>
            <th>Waktu Tunggu (bulan)</th>
            <th>Status Tracer</th>
        </tr>
        @foreach ($data as $d)
            <tr>
                <td style="mso-number-format:'\@'">{{ $d['nim'] }}</td>
                <td>{{ $d['nama'] }}</td>
                <td>{{ $d['tahun_lulus'] }}</td>
                <td>{{ $sk[$d['status_kerja']] ?? '' }}</td>
                <td>{{ $d['tempat_kerja'] }}</td>
                <td>{{ $d['jabatan'] }}</td>
                <td>{{ $d['waktu_tunggu'] }}</td>
                <td>{{ $d['rstatus'] ?? 'belum mengisi' }}</td>
            </tr>
        @endforeach
    </table>

    @if (!empty($skala))
        <br>
        <table border="1">
            <tr>
                <th>Pertanyaan</th>
                <th>Rata-rata (1-5)</th>
                <th>Responden</th>
            </tr>
            @foreach ($skala as $s)
                <tr>
                    <td>{{ $s['teks'] }}</td>
                    <td>{{ number_format((float)$s['rata'], 2) }}</td>
                    <td>{{ (int)$s['n'] }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>