<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal Kereta Eropa</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 18px; margin: 0; }
        h2 { font-size: 13px; margin: 2px 0 10px; color: #444; }
        .header { border-bottom: 2px solid #0F2A44; padding-bottom: 8px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background: #0F2A44; color: #fff; }
        tr:nth-child(even) td { background: #f2f2f2; }
        .total { margin-top: 10px; }
        .footer { margin-top: 16px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN JADWAL KERETA EROPA</h1>
        <h2>UAS Rekayasa Web — Praktikum (Paket Soal 1)</h2>
        <div>Nama: Saiful Adam Anshori &nbsp;|&nbsp; NIM: 251011700015 &nbsp;|&nbsp; Kelas: 03SIFE004</div>
        <div>Program Studi Sistem Informasi — Fakultas Ilmu Komputer, Universitas Pamulang</div>
        <div>Tanggal cetak: {{ date('d-m-Y H:i') }} WIB &nbsp;|&nbsp; Total jadwal: {{ $jadwal->count() }} &nbsp;|&nbsp; Harga dalam Euro (€)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>ID Jadwal</th><th>Nama Kereta</th>
                <th>Stasiun Awal</th><th>Stasiun Tujuan</th>
                <th>Berangkat</th><th>Tiba</th><th>Durasi</th><th>Harga Tiket</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jadwal as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->id_jadwal }}</td>
                    <td>{{ $item->nama_kereta }}</td>
                    <td>{{ $item->stasiun_awal }}</td>
                    <td>{{ $item->stasiun_tujuan }}</td>
                    <td>{{ substr($item->waktu_keberangkatan, 0, 5) }}</td>
                    <td>{{ substr($item->waktu_kedatangan, 0, 5) }}</td>
                    <td>{{ $item->durasiLabel() }}</td>
                    <td>{{ $item->hargaLabel() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total"><strong>Total jadwal:</strong> {{ $jadwal->count() }} jadwal &nbsp;|&nbsp; <strong>Rata-rata harga tiket:</strong> € {{ number_format($jadwal->avg('harga_tiket'), 2, ',', '.') }}</p>
    <p class="footer">Dokumen ini dibuat otomatis dari aplikasi crud_uas_251011700015. Gambar jadwal tidak disertakan dalam PDF agar laporan tetap ringan dan mudah dicetak.</p>
</body>
</html>
