@extends('layouts.master')

@section('title', 'Tambah Monitoring Sistem — ArsipNet')
@section('page-title', 'Tambah Monitoring Sistem')
@section('breadcrumb', 'Tambah')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Tambah Monitoring Sistem Baru</h3>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <strong>Kesalahan!</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <ul class="mt-2 mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('monitoring-sistems.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="tanggal_monitoring">Tanggal Monitoring <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_monitoring') is-invalid @enderror" 
                               id="tanggal_monitoring" name="tanggal_monitoring" 
                               value="{{ old('tanggal_monitoring') }}" required>
                        @error('tanggal_monitoring')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kondisi_sistem">Kondisi Sistem <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kondisi_sistem') is-invalid @enderror" 
                               id="kondisi_sistem" name="kondisi_sistem" 
                               value="{{ old('kondisi_sistem') }}"
                               placeholder="Contoh: Normal, Warning, Critical" required>
                        @error('kondisi_sistem')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" name="keterangan" rows="3" 
                                  placeholder="Catatan monitoring tambahan">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="update_status_id">Update Status <span class="text-danger">*</span></label>
                        <select class="form-control @error('update_status_id') is-invalid @enderror" 
                                id="update_status_id" name="update_status_id" required>
                            <option value="">-- Pilih Update Status --</option>
                            @foreach(\App\Models\UpdateStatus::all() as $status)
                                <option value="{{ $status->id }}" {{ old('update_status_id') == $status->id ? 'selected' : '' }}>
                                    {{ $status->status_pekerjaan }}
                                </option>
                            @endforeach
                        </select>
                        @error('update_status_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('monitoring-sistems.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary float-right">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection