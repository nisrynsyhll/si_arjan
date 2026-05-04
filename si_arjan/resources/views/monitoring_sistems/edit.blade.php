@extends('layouts.master')

@section('title', 'Ubah Monitoring Sistem — ArsipNet')
@section('page-title', 'Ubah Monitoring Sistem')
@section('breadcrumb', 'Edit')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Ubah Monitoring Sistem</h3>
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

            <form action="{{ route('monitoring-sistems.update', $monitoringSistem) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="tanggal_monitoring">Tanggal Monitoring <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_monitoring') is-invalid @enderror" 
                               id="tanggal_monitoring" name="tanggal_monitoring" 
                               value="{{ old('tanggal_monitoring', $monitoringSistem->tanggal_monitoring->format('Y-m-d')) }}" required>
                        @error('tanggal_monitoring')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kondisi_sistem">Kondisi Sistem <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kondisi_sistem') is-invalid @enderror" 
                               id="kondisi_sistem" name="kondisi_sistem" 
                               value="{{ old('kondisi_sistem', $monitoringSistem->kondisi_sistem) }}" required>
                        @error('kondisi_sistem')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $monitoringSistem->keterangan) }}</textarea>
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
                                <option value="{{ $status->id }}" {{ old('update_status_id', $monitoringSistem->update_status_id) == $status->id ? 'selected' : '' }}>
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
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection