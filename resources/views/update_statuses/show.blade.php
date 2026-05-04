@extends('layouts.master')

@section('title', 'Detail Update Status — ArsipNet')
@section('page-title', 'Detail Update Status')
@section('breadcrumb', 'Detail')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-sync-alt mr-2"></i>Informasi Update Status</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-hashtag text-muted mr-2"></i>ID</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $updateStatus->id }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-flag text-warning mr-2"></i>Status Pekerjaan</strong>
                    </div>
                    <div class="col-md-8">
                        <span class="badge badge-primary">{{ $updateStatus->status_pekerjaan }}</span>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-tasks text-info mr-2"></i>Pekerjaan</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $updateStatus->pekerjaan->nama_pekerjaan ?? '-' }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-calendar-alt text-success mr-2"></i>Dibuat Pada</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $updateStatus->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <strong><i class="fas fa-sync-alt text-danger mr-2"></i>Diperbarui</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $updateStatus->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('update-statuses.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('update-statuses.edit', $updateStatus) }}" class="btn btn-primary float-right">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-light">
            <span class="info-box-icon bg-warning"><i class="fas fa-sync-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Status</span>
                <span class="info-box-number" style="font-size: 14px;">{{ $updateStatus->status_pekerjaan }}</span>
            </div>
        </div>
    </div>
</div>
@endsection