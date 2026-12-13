@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="hero p-4 p-md-5 mb-4">
    <h1 class="fw-bold">Tentang Kereta Eropa</h1>
    <p class="mb-0">Portal informasi jadwal perjalanan kereta cepat dan panoramik antar kota utama di Eropa, lengkap dengan fitur pengelolaan jadwal admin.</p>
</section>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-3" style="color: var(--navy);">Tentang Aplikasi</h3>
                <p>
                    <strong>Kereta Eropa</strong> adalah aplikasi web berbasis Laravel 12 yang dirancang untuk menyajikan informasi jadwal keberangkatan, kedatangan, durasi perjalanan, dan estimasi harga tiket berbagai layanan kereta ternama di Eropa seperti <em>TGV inOui</em>, <em>ICE 4</em>, <em>Eurostar</em>, <em>Railjet</em>, <em>Frecciarossa</em>, <em>AVE</em>, <em>Eurostar Thalys</em>, dan <em>Bernina Express</em>.
                </p>
                <p>
                    Saat ini tersedia <strong>{{ $totalJadwal }} jadwal aktif</strong> yang dapat dicari dan difilter berdasarkan nama kereta, kode jadwal, stasiun awal, maupun stasiun tujuan melalui halaman beranda tanpa perlu login.
                </p>

                <h5 class="fw-bold mt-4 mb-3" style="color: var(--navy);">Fitur Utama</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <div class="fw-bold mb-1">🔍 Pencarian &amp; Filter Rute</div>
                            <small class="text-muted">Cari kereta atau filter stasiun asal dan tujuan langsung dari halaman depan.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <div class="fw-bold mb-1">🚆 Detail Perjalanan Lengkap</div>
                            <small class="text-muted">Menampilkan foto asli kereta, jam keberangkatan/kedatangan, durasi, dan harga tiket Euro.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <div class="fw-bold mb-1">🔐 Panel Admin &amp; DataTables</div>
                            <small class="text-muted">Pengelolaan CRUD jadwal (Tambah, Lihat, Edit, Hapus) yang dilindungi autentikasi admin.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <div class="fw-bold mb-1">📄 Export Laporan PDF</div>
                            <small class="text-muted">Cetak rekap seluruh jadwal kereta ke dalam dokumen PDF yang rapi dan siap cetak.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background: var(--navy);">
                <strong>Profil Pengembang</strong>
            </div>
            <div class="card-body p-4">
                <h5 class="fw-bold mb-1">Saiful Adam Anshori</h5>
                <p class="text-muted small mb-3">Mahasiswa Program Studi Sistem Informasi S-1</p>
                <ul class="list-unstyled small mb-4">
                    <li class="mb-2"><strong>NIM:</strong> 251011700015</li>
                    <li class="mb-2"><strong>Kelas:</strong> 03SIFE004</li>
                    <li class="mb-2"><strong>Mata Kuliah:</strong> Rekayasa Web</li>
                    <li class="mb-2"><strong>Fakultas:</strong> Ilmu Komputer</li>
                    <li><strong>Kampus:</strong> Universitas Pamulang</li>
                </ul>
                <a href="{{ route('home') }}" class="btn btn-red w-100 fw-bold mb-2">Lihat Jadwal Kereta</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-secondary w-100">Hubungi Kami</a>
            </div>
        </div>
    </div>
</div>
@endsection
