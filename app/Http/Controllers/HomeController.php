<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /** Halaman depan publik: daftar jadwal + pencarian + filter stasiun. */
    public function index(Request $request)
    {
        $query = JadwalKereta::query();

        if ($request->filled('cari')) {
            $cari = $request->input('cari');
            $query->where(function ($q) use ($cari) {
                $q->where('nama_kereta', 'like', "%{$cari}%")
                    ->orWhere('stasiun_awal', 'like', "%{$cari}%")
                    ->orWhere('stasiun_tujuan', 'like', "%{$cari}%")
                    ->orWhere('id_jadwal', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('stasiun_awal')) {
            $query->where('stasiun_awal', $request->input('stasiun_awal'));
        }

        if ($request->filled('stasiun_tujuan')) {
            $query->where('stasiun_tujuan', $request->input('stasiun_tujuan'));
        }

        $jadwal = $query->orderBy('waktu_keberangkatan')->paginate(9)->withQueryString();
        $stasiun = JadwalKereta::select('stasiun_awal')->distinct()->orderBy('stasiun_awal')->pluck('stasiun_awal');

        return view('home', compact('jadwal', 'stasiun'));
    }
}
