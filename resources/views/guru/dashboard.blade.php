@extends('layouts.guru')
@section('title', 'Dashboard')
@section('content')
<div class="mb-4">
    
        <h4 class="fw-bold mb-2">Welcome to Exampora!</h4>
        <p class="text-muted mb-0">Hello, {{ auth()->user()->name }}! Selamat datang di Dashboard Guru.</p>
   
</div>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Ujian</p>
                        <h3 class="fw-bold mb-0">{{ $totalUjian }}</h3>
                    </div>
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="bi bi-file-earmark-text fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Soal</p>
                        <h3 class="fw-bold mb-0">{{ $totalSoal }}</h3>
                    </div>
                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="bi bi-patch-question fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <div class="mb-3">
            <h5 class="fw-bold mb-1">Ujian Terbaru</h5>
            <p class="text-muted small mb-0">5 Ujian Terbaru</p>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ujians as $key => $ujian)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $ujian->nama_ujian }}</td>
                            <td>{{ $ujian->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $ujian->kelas->tingkat ?? '' }} {{ $ujian->kelas->nama_kelas ?? '-' }}</td>
                            <td>
                                <span class="badge b-primary-subtle text-primary">{{ ucfirst($ujian->status) }}</span>    
                            </td>                            
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada ujian yang dibuat</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection