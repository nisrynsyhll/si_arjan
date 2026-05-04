@extends('layouts.master')

@section('title', 'Ubah Update Status — ArsipNet')
@section('page-title', 'Ubah Update Status')
@section('breadcrumb', 'Edit')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Ubah Update Status</h3>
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

            <form action="{{ route('update-statuses.update', $updateStatus) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="status_pekerjaan">Status Pekerjaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('status_pekerjaan') is-invalid @enderror" 
                               id="status_pekerjaan" name="status_pekerjaan" 
                               value="{{ old('status_pekerjaan', $updateStatus->status_pekerjaan) }}" required>
                        @error('status_pekerjaan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="pekerjaan_id">Pekerjaan <span class="text-danger">*</span></label>
                        <select class="form-control @error('pekerjaan_id') is-invalid @enderror" 
                                id="pekerjaan_id" name="pekerjaan_id" required>
                            <option value="">-- Pilih Pekerjaan --</option>
                            @foreach(\App\Models\Pekerjaan::all() as $pekerjaan)
                                <option value="{{ $pekerjaan->id }}" {{ old('pekerjaan_id', $updateStatus->pekerjaan_id) == $pekerjaan->id ? 'selected' : '' }}>
                                    {{ $pekerjaan->nama_pekerjaan }}
                                </option>
                            @endforeach
                        </select>
                        @error('pekerjaan_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('update-statuses.index') }}" class="btn btn-secondary">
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