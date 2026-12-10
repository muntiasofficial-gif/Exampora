@extends('layouts.guru')
@section('title', 'Edit soal')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Soal</h4>
    <p class="text-muted mb-0">Perbarui pertanyaan untuk ujian {{ $ujian->nama_ujian }}</p>
</div>
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <form action="{{ route('guru.soal.update', [$ujian->id, $soal->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="" class="form-label fw-semibold">Pertanyaan</label>
                <textarea name="pertanyaan" class="form-control" id="" rows="5" placeholder="Tuliskan pertanyaan disini..." required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
                @error('pertanyaan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-4">
                <label for="" class="form-label fw-semibold">Jenis Soal</label>
                <select name="jenis_soal" class="form-select" id="" required>
                    <option value="pilihan_ganda" {{ old('jenis_soal', $soal->jenis_soal) == 'pilihan_ganda' ? 'selected' : '' }}>Pilihan Ganda</option>
                </select>
                @error('jenis_soal')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label fw-semibold">Pilihan_A</label>
                <textarea name="pilihan_a" class="form-control" id="" rows="2" placeholder="Masukan pilihan A..." required>{{ old('pilihan_a', $soal->pilihan_a) }}</textarea>
                @error('pilihan_a')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label fw-semibold">Pilihan_B</label>
                <textarea name="pilihan_b" class="form-control" id="" rows="2" placeholder="Masukan pilihan B..." required>{{ old('pilihan_b', $soal->pilihan_b) }}</textarea>
                @error('pilihan_b')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label fw-semibold">Pilihan_C</label>
                <textarea name="pilihan_c" class="form-control" id="" rows="2" placeholder="Masukan pilihan C..." required>{{ old('pilihan_c', $soal->pilihan_c) }}</textarea>
                @error('pilihan_c')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label fw-semibold">Pilihan_D</label>
                <textarea name="pilihan_d" class="form-control" id="" rows="2" placeholder="Masukan pilihan D..." required>{{ old('pilihan_d', $soal->pilihan_d) }}</textarea>
                @error('pilihan_d')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-4">
                <label for="" class="form-label fw-semibold">Kunci Jawaban</label>
                <select name="kunci_jawaban" class="form-select" required id="">
                    <option value="">-- Pilih Jawaban Benar --</option>
                    <option value="A" {{ old('kunci_jawaban', $soal->kunci_jawaban) == 'A' ? 'selected' : '' }}>A</option>
                    <option value="B" {{ old('kunci_jawaban', $soal->kunci_jawaban) == 'B' ? 'selected' : '' }}>B</option>
                    <option value="C" {{ old('kunci_jawaban', $soal->kunci_jawaban) == 'C' ? 'selected' : '' }}>C</option>
                    <option value="D" {{ old('kunci_jawaban', $soal->kunci_jawaban) == 'D' ? 'selected' : '' }}>D</option>
                </select>
                @error('kunci_jawaban')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('guru.soal.index', $ujian->id) }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Perbarui Soal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection