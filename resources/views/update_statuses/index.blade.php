@extends('layouts.master')

@section('title', 'Update Status — ArsipNet')
@section('page-title', 'Update Status')
@section('breadcrumb', 'Status')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Update Status</h3>
                <a href="{{ route('update-statuses.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Tambah Status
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
                                <th>Status Pekerjaan</th>
                                <th>Pekerjaan</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statusUpdates as $status)
                                <tr>
                                    <td>{{ $status->id }}</td>
                                    <td>
                                        <span class="badge badge-primary">{{ $status->status_pekerjaan }}</span>
                                    </td>
                                    <td>{{ $status->pekerjaan->nama_pekerjaan ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('update-statuses.show', $status) }}" class="btn btn-xs btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('update-statuses.edit', $status) }}" class="btn btn-xs btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('update-statuses.destroy', $status) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus status update?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox text-muted" style="font-size: 2em;"></i>
                                        <p class="mt-2">Belum ada status update.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($statusUpdates->hasPages())
                <div class="card-footer">
                    {{ $statusUpdates->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection