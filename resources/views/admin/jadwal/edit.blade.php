@extends('layouts.app')

@section('title', 'Edit Jadwal ' . $jadwal->id_jadwal)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header text-white" style="background: var(--navy);"><strong>Edit Jadwal {{ $jadwal->id_jadwal }} — {{ $jadwal->nama_kereta }}</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id_jadwal) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    @include('admin.jadwal.form')
                    <button class="btn btn-red fw-bold">Perbarui Jadwal</button>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
