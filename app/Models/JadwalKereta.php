<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKereta extends Model
{
    protected $table = 'jadwal_kereta';

    protected $primaryKey = 'id_jadwal';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_jadwal',
        'gambar',
        'nama_kereta',
        'stasiun_awal',
        'stasiun_tujuan',
        'waktu_keberangkatan',
        'waktu_kedatangan',
        'harga_tiket',
    ];

    protected $casts = [
        'harga_tiket' => 'decimal:2',
    ];

    /** Durasi perjalanan dalam menit. */
    public function durasiMenit(): int
    {
        $berangkat = strtotime($this->waktu_keberangkatan);
        $datang = strtotime($this->waktu_kedatangan);
        if ($datang < $berangkat) {
            $datang += 86400; // perjalanan melewati tengah malam
        }
        return (int) round(($datang - $berangkat) / 60);
    }

    /** Durasi perjalanan, contoh: "2j 02m". */
    public function durasiLabel(): string
    {
        $menit = $this->durasiMenit();
        return sprintf('%dj %02dm', intdiv($menit, 60), $menit % 60);
    }

    /** Harga tiket dengan format Euro, contoh: "€ 79,00". */
    public function hargaLabel(): string
    {
        return '€ ' . number_format((float) $this->harga_tiket, 2, ',', '.');
    }
}
