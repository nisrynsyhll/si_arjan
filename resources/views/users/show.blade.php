@extends('layouts.master')

@section('title', 'Detail Pengguna — ArsipNet')
@section('page-title', 'Detail Pengguna')
@section('breadcrumb', 'Detail')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-circle mr-2"></i>Informasi Pengguna</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-info-circle text-info mr-2"></i>ID</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $user->id }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-user text-primary mr-2"></i>Nama Lengkap</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $user->name }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-envelope text-success mr-2"></i>Email</strong>
                    </div>
                    <div class="col-md-8">
                        <p><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-calendar text-warning mr-2"></i>Dibuat Pada</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $user->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <strong><i class="fas fa-history text-danger mr-2"></i>Diperbarui</strong>
                    </div>
                    <div class="col-md-8">
                        <p>{{ $user->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('users.edit', $user) }}" class="btn btn-primary float-right">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-light">
            <span class="info-box-icon bg-secondary"><i class="fas fa-user-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Status Pengguna</span>
                <span class="info-box-number">Aktif</span>
            </div>
        </div>
    </div>
</div>
@endsection