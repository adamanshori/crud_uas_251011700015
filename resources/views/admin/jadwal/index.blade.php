@extends('layouts.app')

@section('title', 'Kelola Jadwal Kereta')

@push('styles')
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Kelola Jadwal Kereta</h2>
    <div>
        <a href="{{ route('admin.jadwal.export-pdf') }}" class="btn btn-danger">⬇ Export PDF</a>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-red">+ Tambah Jadwal</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table id="tabel-jadwal" class="table table-sm table-striped table-bordered align-middle w-100">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Gambar</th><th>Nama Kereta</th><th>Rute</th>
                    <th>Berangkat</th><th>Tiba</th><th>Harga</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jadwal as $item)
                    <tr>
                        <td>{{ $item->id_jadwal }}</td>
                        <td>@if ($item->gambar)<img src="{{ file_exists(public_path('jadwal/' . basename($item->gambar))) ? asset('jadwal/' . basename($item->gambar)) : asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_kereta }}" width="72" style="height: 46px; object-fit: cover;" class="rounded">@else - @endif</td>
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
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        $('#tabel-jadwal').DataTable({
            pageLength: 10,
            order: [[4, 'asc']],
            columnDefs: [
                { orderable: false, searchable: false, targets: [1, 7] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data yang ditampilkan',
                infoFiltered: '(difilter dari _MAX_ total data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada jadwal. Silakan tambah jadwal baru.',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
</script>
@endpush
