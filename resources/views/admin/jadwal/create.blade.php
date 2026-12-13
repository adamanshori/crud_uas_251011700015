@extends('layouts.app')

@section('title', 'Tambah Jadwal Kereta')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header text-white" style="background: var(--navy);"><strong>Tambah Jadwal Kereta</strong></div>
            <div class="card-body">
                <p class="text-muted small">ID jadwal dibuat otomatis (KA-001, KA-002, ...). Harga tiket dalam Euro.</p>
                <form method="POST" action="{{ route('admin.jadwal.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('admin.jadwal.form')
                    <button class="btn btn-red fw-bold">Simpan Jadwal</button>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
