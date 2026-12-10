@extends('layouts.murid')
@section('title', 'Hasil Ujian')
@section('content')

<div class="container-fluid">
    <div class="mb-4">
        
        <h4 class="fw-bold mb-1">Hasil Ujian</h4>
        <p class="text-muted mb-0">Berikut adalah hasil ujian yang yang telah kamu selesaikan...</p>
        
    </div>
    <a href="{{ route('murid.ujian.index') }}" class="btn btn-primary px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 650px; border-radius: 15px;">
        
        <div class="card-body p-4 p-md-5 text-center">
            <div class="mb-3">
                <i class="bi bi-patch-check-fill text-success" style="font-size: 55;"></i>
            </div>
            <h5 class="fw-bold mb-1">{{ $hasilUjian->ujian->nama_ujian }}</h5>
            <p class="text-muted mb-4">{{ $hasilUjian->ujian->mataPelajaran->nama_mapel ?? '-' }}</p>
            <div class="bg-light rounded-4 py-4 mb-4">
                <p class="text-muted mb-1">Nilai Akhir</p>
                <h1 class="fw-bold text-primary mb-0">{{ number_format($hasilUjian->nilai, 2) }}</h1>
            </div>
            <div class="row text-start g-3 mb-4">
                <div class="col-6 text-center">
                    <small class="text-muted">Guru</small>
                    <p class="fw-semibold mb-0">{{ $hasilUjian->ujian->guru->name ?? '-' }}</p>
                </div>
                <div class="col-6 text-center">
                    <small class="text-muted">Status</small>
                    <p class="fw-semibold text-success mb-0">Selesai</p>
                </div>
                <div class="col-6 text-center">
                    <small class="text-muted">Waktu Mulai</small>
                    <p class="fw-semibold mb-0">{{ \Carbon\Carbon::parse($hasilUjian->waktu_mulai)->format('d M Y, H:i') }}</p>
                </div>
                <div class="col-6 text-center">
                    <small class="text-muted">Waktu Selesai</small>
                    <p class="fw-semibold mb-0">{{ \Carbon\Carbon::parse($hasilUjian->waktu_selesai)->format('d M Y, H:i') }}</p>
                </div>
            </div>            
        </div>
       
    </div>
     
</div>
@endsection