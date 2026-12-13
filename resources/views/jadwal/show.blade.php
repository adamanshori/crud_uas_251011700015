@extends('layouts.app')

@section('title', $jadwal->nama_kereta . ' — ' . $jadwal->id_jadwal)

@section('content')
<a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-3">← Kembali ke Beranda</a>
<div class="card shadow-sm">
    @if ($jadwal->gambar)
        <img src="{{ file_exists(public_path('jadwal/' . basename($jadwal->gambar))) ? asset('jadwal/' . basename($jadwal->gambar)) : asset('storage/' . $jadwal->gambar) }}" class="card-img-top" alt="{{ $jadwal->nama_kereta }}" style="max-height: 320px; object-fit: cover;">
    @endif
    <div class="card-body">
        <span class="badge bg-dark">{{ $jadwal->id_jadwal }}</span>
        <h2 class="mt-2">{{ $jadwal->nama_kereta }}</h2>
        <div class="row mt-4">
            <div class="col-md-4"><small class="text-muted">Keberangkatan</small><div class="fs-4 fw-bold">{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</div><div>{{ $jadwal->stasiun_awal }}</div></div>
            <div class="col-md-4 text-center"><small class="text-muted">Durasi</small><div class="fs-4 fw-bold">{{ $jadwal->durasiLabel() }}</div><div class="text-muted">Perjalanan langsung</div></div>
            <div class="col-md-4"><small class="text-muted">Kedatangan</small><div class="fs-4 fw-bold">{{ substr($jadwal->waktu_kedatangan, 0, 5) }}</div><div>{{ $jadwal->stasiun_tujuan }}</div></div>
        </div>
        <hr>
        <p class="mb-1"><strong>Harga Tiket:</strong> {{ $jadwal->hargaLabel() }} <span class="text-muted">(Euro)</span></p>
        <p class="text-muted small">Harga dapat berubah mengikuti ketersediaan kursi. Jadwal di atas adalah jadwal reguler harian.</p>
        @auth
            <a href="{{ route('admin.jadwal.edit', $jadwal->id_jadwal) }}" class="btn btn-warning">Edit Jadwal</a>
        @endauth
    </div>
</div>
@endsection
