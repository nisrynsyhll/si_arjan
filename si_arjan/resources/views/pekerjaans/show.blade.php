@extends('layouts.master')

@section('title', 'Detail Pekerjaan — ArsipNet')
@section('page-title', 'Detail Pekerjaan')
@section('breadcrumb', 'Detail')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-briefcase mr-2"></i>Informasi Pekerjaan</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-hashtag text-muted mr-2"></i>ID</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $pekerjaan->id }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-tasks text-primary mr-2"></i>Nama Pekerjaan</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $pekerjaan->nama_pekerjaan }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-flag mr-2"></i>Status</strong>
                    </div>
                    <div class="col-md-8">
                        @if($pekerjaan->status === 'aktif')
                            <span class="badge badge-success">{{ ucfirst($pekerjaan->status) }}</span>
                        @elseif($pekerjaan->status === 'proses')
                            <span class="badge badge-warning">{{ ucfirst($pekerjaan->status) }}</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($pekerjaan->status) }}</span>
                        @endif
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-user text-info mr-2"></i>Pemilik</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $pekerjaan->user->name ?? 'Tidak diketahui' }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-calendar-alt text-warning mr-2"></i>Dibuat Pada</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $pekerjaan->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <strong><i class="fas fa-sync-alt text-danger mr-2"></i>Diperbarui</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $pekerjaan->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('pekerjaans.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('pekerjaans.edit', $pekerjaan) }}" class="btn btn-primary float-right">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-light">
            <span class="info-box-icon bg-primary"><i class="fas fa-briefcase"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Status</span>
                <span class="info-box-number">{{ ucfirst($pekerjaan->status) }}</span>
            </div>
        </div>
        <div class="info-box bg-light">
            <span class="info-box-icon bg-info"><i class="fas fa-user"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pemilik</span>
                <span class="info-box-number" style="font-size: 14px;">{{ $pekerjaan->user->name ?? 'N/A' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection