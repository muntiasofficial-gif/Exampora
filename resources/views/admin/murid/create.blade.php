@extends('layouts.admin')
@section('title', 'Tambah Murid')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Tambah Murid</h4>
    <p class="text-secondary small">
        Tambahkan akun murid baru ke sistem Exampora.
    </p>
</div>
<div class="card border-0 shadow-sm" style="border-radius: 13px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.murid.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Murid</label>
                <input type="text" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama murid">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" id="" class="form-select @error('kelas_id') is-invalid @enderror">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}" {{ old('kelas_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->tingkat }} {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Minimal 8 karakter">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password">
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.murid.index') }}"
                    class="btn btn-light border">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Murid
                </button>
            </div>
        </form>
    </div>
</div>
@endsection