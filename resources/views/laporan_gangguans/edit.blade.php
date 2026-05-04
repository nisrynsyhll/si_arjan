@extends('layouts.master')

@section('title', 'Ubah Laporan Gangguan — ArsipNet')
@section('page-title', 'Ubah Laporan Gangguan')
@section('breadcrumb', 'Edit')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Ubah Laporan Gangguan</h3>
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

            <form action="{{ route('laporan-gangguans.update', $laporanGangguan) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                               id="tanggal" name="tanggal" 
                               value="{{ old('tanggal', $laporanGangguan->tanggal->format('Y-m-d')) }}" required>
                        @error('tanggal')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                               id="lokasi" name="lokasi" 
                               value="{{ old('lokasi', $laporanGangguan->lokasi) }}" required>
                        @error('lokasi')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $laporanGangguan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="pekerjaan_id">Pekerjaan <span class="text-danger">*</span></label>
                        <select class="form-control @error('pekerjaan_id') is-invalid @enderror" 
                                id="pekerjaan_id" name="pekerjaan_id" required>
                            <option value="">-- Pilih Pekerjaan --</option>
                            @foreach(\App\Models\Pekerjaan::all() as $pekerjaan)
                                <option value="{{ $pekerjaan->id }}" {{ old('pekerjaan_id', $laporanGangguan->pekerjaan_id) == $pekerjaan->id ? 'selected' : '' }}>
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
                    <a href="{{ route('laporan-gangguans.index') }}" class="btn btn-secondary">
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