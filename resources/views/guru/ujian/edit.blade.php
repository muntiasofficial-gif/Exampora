@extends('layouts.guru')
@section('title', 'Edit Ujian')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Ujian</h4>
        <p class="text-muted mb-0">Perbarui informasi ujian yang telah dibuat.</p>
    </div>
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form action="{{ route('guru.ujian.update', $ujian->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="" class="form-label fw-semibold">Nama Ujian</label>
                    <input type="text" name="nama_ujian" class="form-control" value="{{ old('nama_ujian', $ujian->nama_ujian) }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="" class="from-label fw-semibold">Mata Pelajaran</label>
                        <select name="mata_pelajaran_id" class="form-select" required id="">
                            <option value="">Pilih Mata Pelajaran</option>
                            @foreach ($mataPelajaran as $mapel)
                                <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $ujian->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="" class="form-label fw-semibold">Kelas Tujuan</label>
                        <select name="kelas_id" class="form-select" required id="">
                            <option value="">Pilih kelas</option>
                            @foreach ($kelas as $item)
                                <option value="{{ $item->id }}" {{ old('kelas_id', $ujian->kelas_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->tingkat }}
                                    {{ $item->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="" class="from-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" id="" rows="3">{{ old('deskripsi', $ujian->deskripsi) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="" class="from-label fw-semibold">Waktu Mulai</label>
                        <input type="datetime-local" name="waktu_mulai" class="form-control" 
                        value="{{ old('waktu_mulai', \Carbon\Carbon::parse($ujian->waktu_mulai)->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="" class="form-label fw-semibold">Durasi (Menit)</label>
                        <input type="number" name="durasi" class="form-control" min="1" value="{{ old('durasi', $ujian->durasi) }}" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('guru.ujian.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Perbarui Ujian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection