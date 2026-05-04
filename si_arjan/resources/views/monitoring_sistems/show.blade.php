@extends('layouts.master')

@section('title', 'Detail Monitoring Sistem — ArsipNet')
@section('page-title', 'Detail Monitoring Sistem')
@section('breadcrumb', 'Detail')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-desktop mr-2"></i>Informasi Monitoring Sistem</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-hashtag text-muted mr-2"></i>ID</strong>
                    </div>
                    <div class="col-md-9">
                        <p>{{ $monitoringSistem->id }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-calendar text-warning mr-2"></i>Tanggal Monitoring</strong>
                    </div>
                    <div class="col-md-9">
                        <p>{{ $monitoringSistem->tanggal_monitoring->format('d M Y') }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-heartbeat text-danger mr-2"></i>Kondisi Sistem</strong>
                    </div>
                    <div class="col-md-9">
                        @if(strtolower($monitoringSistem->kondisi_sistem) === 'normal')
                            <span class="badge badge-success">{{ $monitoringSistem->kondisi_sistem }}</span>
                        @elseif(strtolower($monitoringSistem->kondisi_sistem) === 'warning')
                            <span class="badge badge-warning">{{ $monitoringSistem->kondisi_sistem }}</span>
                        @else
                            <span class="badge badge-danger">{{ $monitoringSistem->kondisi_sistem }}</span>
                        @endif
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-align-left text-info mr-2"></i>Keterangan</strong>
                    </div>
                    <div class="col-md-9">
                        <p style="white-space: pre-wrap;">{{ $monitoringSistem->keterangan ?? '-' }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-sync-alt text-primary mr-2"></i>Update Status</strong>
                    </div>
                    <div class="col-md-9">
                        <p>{{ $monitoringSistem->updateStatus->status_pekerjaan ?? '-' }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="fas fa-calendar-alt text-success mr-2"></i>Dibuat Pada</strong>
                    </div>
                    <div class="col-md-9">
                        <p>{{ $monitoringSistem->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-3">
                        <strong><i class="fas fa-sync-alt text-muted mr-2"></i>Diperbarui</strong>
                    </div>
                    <div class="col-md-9">
                        <p>{{ $monitoringSistem->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('monitoring-sistems.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('monitoring-sistems.edit', $monitoringSistem) }}" class="btn btn-primary float-right">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection