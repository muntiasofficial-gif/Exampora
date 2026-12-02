@extends('layouts.admin')
@section('title', 'Edit Guru')
@section('styles')
<style>
    .form-card {
        background: white;
        border: none;
        border-radius: 13px;
        padding: 28px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.03);
    }

    .form-label {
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
    <h4 class="fw-bold">Edit Guru</h4>
    <p class="text-secondary small">
        Perbarui informasi akun guru di Exampora.
    </p>
</div>
<div class="form-card">
    <form action="{{ route('admin.guru.update', $guru->id) }}"
          method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $guru->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $guru->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.guru.index') }}"
               class="btn btn-light border">
                Batal
            </a>
            <button type="submit"
                    class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection