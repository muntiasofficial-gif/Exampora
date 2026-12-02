@extends('layouts.admin')
@section('title', 'Tambah Guru')
@section('styles')
<style>
    .from-card {
        background: white;
        border: none;
        border-radius: 13px;
        padding: 28px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.03);
    }

    .from-label {
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        padding: 11px 14px;
        border-radius: 9px;
        font-size: 13px;
    }
</style>
@endsection
@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Tambah Guru</h4>
    <p class="text-secondary small">Tambahkan akun guru baru ke sistem Exampora</p>
</div>
<div class="card border-0 shadow-sm" style="border-radius: 13px;">
<div class="card-body py-4">
    <form action="{{ route('admin.guru.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control @error('name')
                is-invalid
            @enderror" placeholder="Masukan nama lengkap guru" value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email')
                is-invalid
            @enderror" placeholder="exampledoang@email.com" value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password')
                is-invalid
            @enderror" placeholder="Minimal 8 karakter ya">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="" class="from-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password tadi !">
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.guru.index') }}" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Simpan Guru</button>
        </div>
    </form>
</div>
</div>
@endsection