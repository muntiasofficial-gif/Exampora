@extends('layouts.admin')
@section('title', 'Edit Kelas')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Kelas</h4>
        <p class="text-muted mb-0">Perbarui informasi kelas</p>
    </div>
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
            <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="" class="form-label fw-semibold">Nama Kelas</label>
                    <input type="text" name="nama_kelas" class="form-control" 
                    value="{{ old('nama_kelas', $kelas->nama_kelas) }}" placeholder="Contoh: PPLG 2">
                    @error('nama_kelas')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label fw-semibold">Tingkat</label>
                    <select name="tingkat" id="" class="form-select">
                        <option value="Pilih Tingkat"></option>
                        <option value="X" {{ old('tingkat', $kelas->tingkat) == 'X' ? 'selected' : '' }}>X</option>
                        <option value="XI" {{ old('tingkat', $kelas->tingkat) == 'XI' ? 'selected' : '' }}>XI</option>
                        <option value="XII" {{ old('tingkat', $kelas->tingkat) == 'XII' ? 'selected' : '' }}>XII</option>
                    </select>
                    @error('tingkat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="" class="form-label fw-semibold">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" placeholder="Contoh: PPLG" value="{{ old('jurusan', $kelas->jurusan) }}">
                    @error('jurusan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection