@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali isian berikut:</strong>
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Nama Kereta *</label>
    <input type="text" name="nama_kereta" class="form-control @error('nama_kereta') is-invalid @enderror" value="{{ old('nama_kereta', $jadwal->nama_kereta ?? '') }}" placeholder="cth: TGV inOui" required>
    @error('nama_kereta')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Stasiun Awal *</label>
        <input type="text" name="stasiun_awal" class="form-control @error('stasiun_awal') is-invalid @enderror" value="{{ old('stasiun_awal', $jadwal->stasiun_awal ?? '') }}" placeholder="cth: Paris Gare de Lyon" required>
        @error('stasiun_awal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stasiun Tujuan *</label>
        <input type="text" name="stasiun_tujuan" class="form-control @error('stasiun_tujuan') is-invalid @enderror" value="{{ old('stasiun_tujuan', $jadwal->stasiun_tujuan ?? '') }}" placeholder="cth: Lyon Part-Dieu" required>
        @error('stasiun_tujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Waktu Keberangkatan *</label>
        <input type="time" name="waktu_keberangkatan" class="form-control @error('waktu_keberangkatan') is-invalid @enderror" value="{{ old('waktu_keberangkatan', isset($jadwal) ? substr($jadwal->waktu_keberangkatan, 0, 5) : '') }}" required>
        @error('waktu_keberangkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Waktu Kedatangan *</label>
        <input type="time" name="waktu_kedatangan" class="form-control @error('waktu_kedatangan') is-invalid @enderror" value="{{ old('waktu_kedatangan', isset($jadwal) ? substr($jadwal->waktu_kedatangan, 0, 5) : '') }}" required>
        @error('waktu_kedatangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Harga Tiket (Euro) *</label>
        <input type="number" step="0.01" min="0" name="harga_tiket" class="form-control @error('harga_tiket') is-invalid @enderror" value="{{ old('harga_tiket', $jadwal->harga_tiket ?? '') }}" placeholder="cth: 79.00" required>
        @error('harga_tiket')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Gambar Kereta {{ isset($jadwal) ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @isset($jadwal)
        @if ($jadwal->gambar)<div class="mt-2"><img src="{{ file_exists(public_path('jadwal/' . basename($jadwal->gambar))) ? asset('jadwal/' . basename($jadwal->gambar)) : asset('storage/' . $jadwal->gambar) }}" width="160" alt="Gambar saat ini"></div>@endif
    @endisset
</div>
