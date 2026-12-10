@extends('layouts.admin')
@section('title', 'Dashboard')
@section('styles')
<style>
    .topbar {
        background: white;
        padding: 18px 25px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-card {
        background: white;
        border: none;
        border-radius: 13px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 3px 15px rgba(0,0,0,0.03);
    }

    .stat-number {
        font-size: 27px;
        font-weight: 700;
        margin-top: 12px;
    }

    .stat-label {
        color: #94a3b8;
        font-size: 12px;
    }

    .content-card {
        background: white;
        border-radius: 13px;
        padding: 25px;
        border: none;
    }
</style>
@endsection
@section('content')
<div class="topbar">
    <div>
        <h5 class="fw-bold mb-1">Dashboard</h5>
        <small class="text-secondary">
            Welcome to Exampora!
        </small>
    </div>
    <div class="text-end">
        <div class="fw-semibold">
            {{ Auth::user()->name }}
        </div>
    </div>
</div>
<div class="mb-4">
    <h4 class="fw-bold">Hello, Administrator!</h4>
    <p class="text-secondary small">
        Berikut ringkasan aktivitas sistem Exampora ya...
    </p>
</div>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-5 g-4 mb-4">
    <div class="col">
        <div class="stat-card">
            <div class="stat-label">TOTAL GURU</div>
            <div class="stat-number text-primary">
                {{ $totalGuru }}
            </div>
            <small class="text-secondary">Guru terdaftar</small>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-label">TOTAL MURID</div>
            <div class="stat-number text-success">
                {{ $totalMurid }}
            </div>
            <small class="text-secondary">Murid terdaftar</small>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-label">TOTAL KELAS</div>
            <div class="stat-number text-warning">{{ $totalKelas }}</div>
            <small class="text-secondary">Kelas tersedia</small>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-label">TOTAL MAPEL</div>
            <div class="stat-number text-warning">{{ $totalMapel }}</div>
            <small class="text-secondary">Mapel tersedia</small>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-label">TOTAL UJIAN</div>
            <div class="stat-number text-danger">{{ $totalUjian }}</div>
            <small class="text-secondary">Ujian dibuat</small>
        </div>
    </div>
</div>
<div class="content-card">
    <h6 class="fw-bold mb-3">Aktivitas Terbaru</h6>
    <div class="text-center py-5">
        <h6 class="text-secondary">Belum Ada Aktivitas</h6>
        <p class="text-secondary small mb-0">
            Aktivitas sistem akan muncul di sini.
        </p>
    </div>
</div>
<div class="text-center mt-4">
    <small class="text-secondary">
        Copyright &copy; {{ date('Y') }} Exampora. Ini Punya Gw Ya...
    </small>
</div>
@endsection