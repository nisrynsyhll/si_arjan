@extends('layouts.master')

@section('title', 'Pekerjaan — ArsipNet')
@section('page-title', 'Data Pekerjaan')
@section('breadcrumb', 'Pekerjaan')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Pekerjaan</h3>
                <a href="{{ route('pekerjaans.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Tambah Pekerjaan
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
                                <th>Nama Pekerjaan</th>
                                <th width="12%">Status</th>
                                <th>Pemilik</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pekerjaans as $pekerjaan)
                                <tr>
                                    <td>{{ $pekerjaan->id }}</td>
                                    <td>{{ $pekerjaan->nama_pekerjaan }}</td>
                                    <td>
                                        @if($pekerjaan->status === 'aktif')
                                            <span class="badge badge-success">{{ ucfirst($pekerjaan->status) }}</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($pekerjaan->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $pekerjaan->user->name ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('pekerjaans.show', $pekerjaan) }}" class="btn btn-xs btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('pekerjaans.edit', $pekerjaan) }}" class="btn btn-xs btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('pekerjaans.destroy', $pekerjaan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus pekerjaan ini?');">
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
                                        <p class="mt-2">Belum ada pekerjaan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($pekerjaans->hasPages())
                <div class="card-footer">
                    {{ $pekerjaans->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection