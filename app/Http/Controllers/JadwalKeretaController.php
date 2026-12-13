<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JadwalKeretaController extends Controller
{
    /** Daftar jadwal (admin). */
    public function index()
    {
        $jadwal = JadwalKereta::orderBy('waktu_keberangkatan')->get();
        return view('admin.jadwal.index', compact('jadwal'));
    }

    /** Form tambah jadwal. */
    public function create()
    {
        return view('admin.jadwal.create');
    }

    /** Simpan jadwal baru. */
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['id_jadwal'] = $this->generateId();
        $data['gambar'] = $this->handleGambar($request);

        JadwalKereta::create($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kereta ' . $data['id_jadwal'] . ' berhasil ditambahkan.');
    }

    /** Detail satu jadwal. */
    public function show(JadwalKereta $jadwal)
    {
        return view('jadwal.show', compact('jadwal'));
    }

    /** Form edit jadwal. */
    public function edit(JadwalKereta $jadwal)
    {
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    /** Update jadwal. */
    public function update(Request $request, JadwalKereta $jadwal)
    {
        $data = $this->validateData($request);
        $gambarBaru = $this->handleGambar($request);
        if ($gambarBaru) {
            $this->hapusGambarLama($jadwal);
            $data['gambar'] = $gambarBaru;
        }

        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kereta ' . $jadwal->id_jadwal . ' berhasil diperbarui.');
    }

    /** Hapus jadwal. */
    public function destroy(JadwalKereta $jadwal)
    {
        $this->hapusGambarLama($jadwal);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kereta ' . $jadwal->id_jadwal . ' berhasil dihapus.');
    }

    /** Export seluruh jadwal ke PDF. */
    public function exportPdf()
    {
        $jadwal = JadwalKereta::orderBy('waktu_keberangkatan')->get();
        $pdf = Pdf::loadView('pdf.laporan', compact('jadwal'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-jadwal-kereta-eropa.pdf');
    }

    /** Aturan validasi input form jadwal. */
    protected function validateData(Request $request): array
    {
        return $request->validate([
            'nama_kereta' => 'required|string|max:100',
            'stasiun_awal' => 'required|string|max:100',
            'stasiun_tujuan' => 'required|string|max:100|different:stasiun_awal',
            'waktu_keberangkatan' => 'required|date_format:H:i',
            'waktu_kedatangan' => 'required|date_format:H:i|different:waktu_keberangkatan',
            'harga_tiket' => 'required|numeric|min:0|max:9999',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ], [
            'stasiun_tujuan.different' => 'Stasiun tujuan harus berbeda dari stasiun awal.',
            'waktu_kedatangan.different' => 'Waktu kedatangan harus berbeda dari waktu keberangkatan.',
            'gambar.image' => 'File gambar harus berupa gambar (jpg, jpeg, png, webp, atau svg).',
        ]);
    }

    /** Generate ID jadwal otomatis: KA-001, KA-002, dst. */
    protected function generateId(): string
    {
        $terakhir = JadwalKereta::orderBy('id_jadwal', 'desc')->first();
        $nomor = $terakhir ? (int) substr($terakhir->id_jadwal, 3) + 1 : 1;
        return 'KA-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
    }

    /** Simpan upload gambar, kembalikan path relatif atau null. */
    protected function handleGambar(Request $request): ?string
    {
        if ($request->hasFile('gambar')) {
            return $request->file('gambar')->store('jadwal', 'public');
        }
        return null;
    }

    /** Hapus file gambar lama (kecuali gambar bawaan seeder). */
    protected function hapusGambarLama(JadwalKereta $jadwal): void
    {
        if ($jadwal->gambar && ! preg_match('/^jadwal\/ka-\d+\.(jpg|svg)$/i', $jadwal->gambar)) {
            Storage::disk('public')->delete($jadwal->gambar);
        }
    }
}
