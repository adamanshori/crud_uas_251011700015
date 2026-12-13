@extends('layouts.app')

@section('title', 'Kelola Jadwal Kereta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Kelola Jadwal Kereta</h2>
    <div>
        <a href="{{ route('admin.jadwal.export-pdf') }}" class="btn btn-danger">⬇ Export PDF</a>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-red">+ Tambah Jadwal</a>
    </div>
</div>

<table class="table table-striped table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Gambar</th><th>Nama Kereta</th><th>Rute</th>
            <th>Berangkat</th><th>Tiba</th><th>Harga</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($jadwal as $item)
            <tr>
                <td>{{ $item->id_jadwal }}</td>
                <td>@if ($item->gambar)<img src="{{ file_exists(public_path('jadwal/' . basename($item->gambar))) ? asset('jadwal/' . basename($item->gambar)) : asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_kereta }}" width="90">@else - @endif</td>
                <td>{{ $item->nama_kereta }}</td>
                <td>{{ $item->stasiun_awal }} → {{ $item->stasiun_tujuan }}</td>
                <td>{{ substr($item->waktu_keberangkatan, 0, 5) }}</td>
                <td>{{ substr($item->waktu_kedatangan, 0, 5) }}</td>
                <td>{{ $item->hargaLabel() }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('jadwal.show', $item->id_jadwal) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('admin.jadwal.edit', $item->id_jadwal) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.jadwal.destroy', $item->id_jadwal) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal {{ $item->id_jadwal }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center">Belum ada jadwal. Silakan tambah jadwal baru.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $jadwal->links() }}
@endsection
