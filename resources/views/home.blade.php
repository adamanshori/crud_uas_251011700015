@extends('layouts.app')

@section('title', 'Jadwal Kereta Eropa')

@section('content')
{{-- Hero pencarian — terinspirasi tata letak pencarian Deutsche Bahn / SNCF Connect / Eurostar --}}
<section class="hero p-4 p-md-5 mb-4">
    <h1 class="fw-bold">Cari Jadwal Kereta Eropa</h1>
    <p class="mb-4">TGV, ICE, Eurostar, Railjet, Frecciarossa, AVE, Thalys, dan Bernina Express — lengkap dengan jam, durasi, dan harga tiket.</p>
    <form method="GET" action="{{ route('home') }}" class="row g-2 bg-white p-3 rounded-3 shadow">
        <div class="col-md-4">
            <label class="form-label text-dark small fw-bold">Cari kereta / stasiun</label>
            <input type="text" name="cari" class="form-control" placeholder="cth: TGV, Paris, KA-003" value="{{ request('cari') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label text-dark small fw-bold">Stasiun Awal</label>
            <select name="stasiun_awal" class="form-select">
                <option value="">Semua stasiun</option>
                @foreach ($stasiun as $s)
                    <option value="{{ $s }}" {{ request('stasiun_awal') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label text-dark small fw-bold">Stasiun Tujuan</label>
            <select name="stasiun_tujuan" class="form-select">
                <option value="">Semua stasiun</option>
                @foreach ($stasiun as $s)
                    <option value="{{ $s }}" {{ request('stasiun_tujuan') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-red w-100 fw-bold">🔍 Cari</button>
        </div>
    </form>
</section>

@if ($jadwal->count())
    <div class="row g-4">
        @foreach ($jadwal as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card schedule-card h-100 shadow-sm">
                    @if ($item->gambar)
                        <img src="{{ file_exists(public_path('jadwal/' . basename($item->gambar))) ? asset('jadwal/' . basename($item->gambar)) : asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_kereta }}" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-train">{{ $item->id_jadwal }}</span>
                            <span class="badge bg-danger">{{ $item->nama_kereta }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="time-big">{{ substr($item->waktu_keberangkatan, 0, 5) }}</div>
                                <small class="text-muted">{{ $item->stasiun_awal }}</small>
                            </div>
                            <div class="flex-grow-1 px-3 text-center">
                                <small class="text-muted d-block">{{ $item->durasiLabel() }}</small>
                                <div class="route-line my-1"></div>
                                <small class="text-muted">Langsung</small>
                            </div>
                            <div class="text-end">
                                <div class="time-big">{{ substr($item->waktu_kedatangan, 0, 5) }}</div>
                                <small class="text-muted">{{ $item->stasiun_tujuan }}</small>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="fs-5">{{ $item->hargaLabel() }}</strong>
                            <a href="{{ route('jadwal.show', $item->id_jadwal) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $jadwal->links() }}</div>
@else
    <div class="alert alert-warning">Tidak ada jadwal yang cocok dengan pencarian Anda. <a href="{{ route('home') }}">Tampilkan semua jadwal</a>.</div>
@endif
@endsection
