@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="hero p-4 p-md-5 mb-4">
    <h1 class="fw-bold">Hubungi Kami</h1>
    <p class="mb-0">Punya pertanyaan seputar jadwal kereta, saran rute baru, atau kendala akses? Kirimkan pesan Anda melalui formulir di bawah ini.</p>
</section>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background: var(--navy);">
                <strong>Informasi Kontak</strong>
            </div>
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="color: var(--navy);">Layanan Jadwal Kereta Eropa</h5>
                <div class="mb-3">
                    <div class="fw-bold small text-muted">Penanggung Jawab</div>
                    <div>Saiful Adam Anshori (NIM 251011700015)</div>
                </div>
                <div class="mb-3">
                    <div class="fw-bold small text-muted">Program Studi / Kampus</div>
                    <div>Sistem Informasi S-1 — Universitas Pamulang<br>Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan</div>
                </div>
                <div class="mb-3">
                    <div class="fw-bold small text-muted">Email</div>
                    <div>admin@kereta-eropa.local</div>
                </div>
                <div class="mb-0">
                    <div class="fw-bold small text-muted">Jam Layanan Informasi</div>
                    <div>Senin – Minggu, 06:00 – 22:00 WIB</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background: var(--navy);">
                <strong>Kirim Pesan</strong>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali isian berikut:</strong>
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama Anda" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Alamat Email *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@email.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subjek *</label>
                        <input type="text" name="subjek" class="form-control @error('subjek') is-invalid @enderror" value="{{ old('subjek') }}" placeholder="cth: Pertanyaan Jadwal TGV inOui" required>
                        @error('subjek')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan *</label>
                        <textarea name="pesan" rows="4" class="form-control @error('pesan') is-invalid @enderror" placeholder="Tulis pesan atau pertanyaan Anda (minimal 10 karakter)..." required>{{ old('pesan') }}</textarea>
                        @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-red fw-bold px-4">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
