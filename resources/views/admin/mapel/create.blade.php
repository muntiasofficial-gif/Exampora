@extends('layouts.admin')
@section('title', 'Tambah Mapel')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Mapel</h4>
        <p class="text-muted mb-0">Tambahkan mata pelajaran baru ke dalam sistem Exampora.</p>
    </div>
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
            <form action="{{ route('admin.mapel.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label fw-semibold">Kode Mapel</label>
                    <input type="text" name="kode_mapel" class="form-control" placeholder="BJP01" value="{{ old('kode_mapel') }}">
                    @error('kode_mapel')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                    <div class="mb-3">
                        <label for="" class="form-label fw-semibold">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel" class="form-control" placeholder="Contoh: Bahasa Jepang"
                        value="{{ old('nama_mapel') }}">
                        @error('nama_mapel')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>                                    
                    <div class="mb-4">
                        <label for="" class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="form-control"
                        placeholder="Masukan deskripsi mata pelajaran">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.mapel.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Mapel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection