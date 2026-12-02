@extends('layouts.admin')
@section('title', 'Edit Mapel')
@section('content')
<div class="container fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Mata Pelajaran</h4>
        <p class="text-muted mb-0">Perbarui informasi mata pelajaran.</p>
    </div>
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
            <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="" class="form-label fw-semibold">Kode Mapel</label>
                    <input type="text" name="kode_mapel" id="" class="form-control" value="{{ old('kode_mapel', $mapel->kode_mapel) }}">
                    @error('kode_mapel')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label fw-semibold">Nama Mata Pelajran</label>
                    <input type="text" name="nama_mapel" id="" class="form-control" value="{{ old('nama_mapel', $mapel->nama_mapel) }}">
                    @error('nama_mapel')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" id="" rows="4" class="form-control">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.mapel.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection