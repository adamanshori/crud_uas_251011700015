<?php

namespace Database\Seeders;

use App\Models\JadwalKereta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class JadwalKeretaSeeder extends Seeder
{
    /**
     * 8 jadwal kereta Eropa yang realistis.
     * Harga tiket dalam Euro. Gambar utama adalah foto JPG asli
     * (storage/app/public/jadwal/ka-001.jpg s.d. ka-008.jpg, dikirim
     * Adam); placeholder SVG lokal hanya dibuat sebagai fallback
     * kalau file JPG-nya tidak ada di storage.
     */
    public function run(): void
    {
        $jadwal = [
            [
                'id_jadwal' => 'KA-001', 'nama_kereta' => 'TGV inOui',
                'stasiun_awal' => 'Paris Gare de Lyon', 'stasiun_tujuan' => 'Lyon Part-Dieu',
                'waktu_keberangkatan' => '07:00', 'waktu_kedatangan' => '09:02',
                'harga_tiket' => 79.00, 'warna' => '#C8102E', 'kode' => 'TGV',
            ],
            [
                'id_jadwal' => 'KA-002', 'nama_kereta' => 'ICE 4',
                'stasiun_awal' => 'München Hbf', 'stasiun_tujuan' => 'Berlin Hbf',
                'waktu_keberangkatan' => '08:30', 'waktu_kedatangan' => '12:45',
                'harga_tiket' => 99.00, 'warna' => '#EC0016', 'kode' => 'ICE',
            ],
            [
                'id_jadwal' => 'KA-003', 'nama_kereta' => 'Eurostar',
                'stasiun_awal' => 'London St Pancras', 'stasiun_tujuan' => 'Paris Gare du Nord',
                'waktu_keberangkatan' => '09:31', 'waktu_kedatangan' => '12:47',
                'harga_tiket' => 129.00, 'warna' => '#003399', 'kode' => 'EST',
            ],
            [
                'id_jadwal' => 'KA-004', 'nama_kereta' => 'Railjet',
                'stasiun_awal' => 'Wien Hbf', 'stasiun_tujuan' => 'Graz Hbf',
                'waktu_keberangkatan' => '10:05', 'waktu_kedatangan' => '12:38',
                'harga_tiket' => 49.00, 'warna' => '#E30613', 'kode' => 'RJ',
            ],
            [
                'id_jadwal' => 'KA-005', 'nama_kereta' => 'Frecciarossa',
                'stasiun_awal' => 'Milano Centrale', 'stasiun_tujuan' => 'Roma Termini',
                'waktu_keberangkatan' => '11:00', 'waktu_kedatangan' => '14:05',
                'harga_tiket' => 89.00, 'warna' => '#7A1E3C', 'kode' => 'FR',
            ],
            [
                'id_jadwal' => 'KA-006', 'nama_kereta' => 'AVE',
                'stasiun_awal' => 'Madrid Atocha', 'stasiun_tujuan' => 'Barcelona Sants',
                'waktu_keberangkatan' => '12:30', 'waktu_kedatangan' => '15:05',
                'harga_tiket' => 69.00, 'warna' => '#5B2D8E', 'kode' => 'AVE',
            ],
            [
                'id_jadwal' => 'KA-007', 'nama_kereta' => 'Eurostar Thalys',
                'stasiun_awal' => 'Amsterdam Centraal', 'stasiun_tujuan' => 'Paris Gare du Nord',
                'waktu_keberangkatan' => '13:15', 'waktu_kedatangan' => '16:35',
                'harga_tiket' => 99.00, 'warna' => '#8B0000', 'kode' => 'THA',
            ],
            [
                'id_jadwal' => 'KA-008', 'nama_kereta' => 'Bernina Express',
                'stasiun_awal' => 'Chur', 'stasiun_tujuan' => 'St. Moritz',
                'waktu_keberangkatan' => '14:00', 'waktu_kedatangan' => '16:02',
                'harga_tiket' => 63.00, 'warna' => '#006633', 'kode' => 'BEX',
            ],
        ];

        foreach ($jadwal as $item) {
            // Pakai foto JPG asli kalau sudah ada di storage; jangan
            // timpa dengan placeholder SVG. SVG hanya fallback kalau
            // file JPG-nya belum ada (mis. deploy tanpa foto).
            $jpgPath = 'jadwal/' . strtolower($item['id_jadwal']) . '.jpg';
            $gambar = Storage::disk('public')->exists($jpgPath)
                ? $jpgPath
                : $this->buatGambarPlaceholder($item);
            JadwalKereta::updateOrCreate(
                ['id_jadwal' => $item['id_jadwal']],
                [
                    'gambar' => $gambar,
                    'nama_kereta' => $item['nama_kereta'],
                    'stasiun_awal' => $item['stasiun_awal'],
                    'stasiun_tujuan' => $item['stasiun_tujuan'],
                    'waktu_keberangkatan' => $item['waktu_keberangkatan'],
                    'waktu_kedatangan' => $item['waktu_kedatangan'],
                    'harga_tiket' => $item['harga_tiket'],
                ]
            );
        }
    }

    /** Buat gambar placeholder SVG lokal untuk satu kereta. */
    protected function buatGambarPlaceholder(array $item): string
    {
        $nama = htmlspecialchars($item['nama_kereta'], ENT_QUOTES);
        $rute = htmlspecialchars($item['stasiun_awal'] . ' → ' . $item['stasiun_tujuan'], ENT_QUOTES);
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450">
  <rect width="800" height="450" fill="{$item['warna']}"/>
  <rect y="300" width="800" height="150" fill="#1f2937"/>
  <circle cx="220" cy="330" r="34" fill="#111827"/><circle cx="220" cy="330" r="14" fill="#9ca3af"/>
  <circle cx="580" cy="330" r="34" fill="#111827"/><circle cx="580" cy="330" r="14" fill="#9ca3af"/>
  <rect x="90" y="180" width="620" height="130" rx="24" fill="#ffffff"/>
  <rect x="120" y="210" width="90" height="55" rx="8" fill="#dbeafe"/>
  <rect x="230" y="210" width="90" height="55" rx="8" fill="#dbeafe"/>
  <rect x="340" y="210" width="90" height="55" rx="8" fill="#dbeafe"/>
  <rect x="450" y="210" width="90" height="55" rx="8" fill="#dbeafe"/>
  <rect x="560" y="210" width="90" height="55" rx="8" fill="#dbeafe"/>
  <text x="400" y="90" font-family="Arial, sans-serif" font-size="52" font-weight="bold" fill="#ffffff" text-anchor="middle">{$nama}</text>
  <text x="400" y="140" font-family="Arial, sans-serif" font-size="24" fill="#ffffff" text-anchor="middle">{$rute}</text>
  <text x="400" y="420" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#ffffff" text-anchor="middle">{$item['kode']} • {$item['id_jadwal']}</text>
</svg>
SVG;
        $path = 'jadwal/' . strtolower($item['id_jadwal']) . '.svg';
        Storage::disk('public')->put($path, $svg);
        return $path;
    }
}
