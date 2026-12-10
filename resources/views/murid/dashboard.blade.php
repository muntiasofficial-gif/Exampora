@extends('layouts.murid')
@section('title', 'Dashboard')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Selamat Datang, {{ $murid->name }}!</h4>
    <p class="text-muted mb-0">Selamat datang di halaman Dashboard Exampora.</p>
</div>
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-2">
            <i class="bi bi-mortarboard-fill text-primary me-2"></i> Informasi Kelas
        </h5>
        <p class="text-muted mb-1">Kelas kamu saat ini:</p>
        <h4 class="fw-bold text-primary mb-0">{{ $murid->kelas->tingkat ?? '' }} {{ $murid->kelas->nama_kelas ?? 'Belum ditentukan' }}</h4>
    </div>
</div>
<div class="card border-0 shadow-sm mt-4" style="border-radius: 15px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold" mb-1>Ujian Tersedia</h5>
                <p class="text-muted small mb-0">Daftar ujian yang sudah diterbitkan oleh Guru untuk kelasmu.</p>
            </div>
            <span class="badge bg-primary rounded-pill px-3 py-2">{{ $ujians->count() }} Ujian</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Jadwal</th>
                        <th>Durasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ujians as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="fw-semibold">{{ $item->nama_ujian }}</td>
                            <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $item->guru->name ?? '-' }}</td>
                            <td>{{ date('d-m-Y H:i', strtotime($item->waktu_mulai)) }}</td>
                            <td>{{ $item->durasi }} menit</td>
                            <td><span class="badge bg-success">Diterbitkan</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center py-5" colspan="7">
                                <i class="bi bi-journal-x text-muted" style="font-size: 35px;"></i>
                                <p class="fw-semibold mt-2 mb-1">Belum Ada Ujian</p>
                                <p class="text-muted small mb-0">Belum ada ujian yang diterbitkan untuk kelasmu</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection