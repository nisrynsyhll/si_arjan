@extends('layouts.master')

@section('title', 'Laporan Gangguan — ArsipNet')
@section('page-title', 'Laporan Gangguan')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Laporan Gangguan</h3>
                <a href="{{ route('laporan-gangguans.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Tambah Laporan
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">ID</th>
                                <th width="12%">Tanggal</th>
                                <th>Lokasi</th>
                                <th>Pekerjaan</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporanGangguans as $laporan)
                                <tr>
                                    <td>{{ $laporan->id }}</td>
                                    <td>{{ $laporan->tanggal->format('d M Y') }}</td>
                                    <td>{{ $laporan->lokasi }}</td>
                                    <td>{{ $laporan->pekerjaan->nama_pekerjaan ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('laporan-gangguans.show', $laporan) }}" class="btn btn-xs btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('laporan-gangguans.edit', $laporan) }}" class="btn btn-xs btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('laporan-gangguans.destroy', $laporan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus laporan ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox text-muted" style="font-size: 2em;"></i>
                                        <p class="mt-2">Belum ada laporan gangguan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($laporanGangguans->hasPages())
                <div class="card-footer">
                    {{ $laporanGangguans->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection