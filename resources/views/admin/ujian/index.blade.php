@extends('layouts.admin')
@section('title', 'Data Ujian')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Data Ujian</h4>
        <p class="text-muted mb-0">Kelola dan pantau seluruh data ujian.</p>
    </div>
</div>
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Daftar Ujian</h6>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ujian</th>
                        <th>Mapel</th>
                        <th>Kelas</th>
                        <th>Guru</th>
                        <th>Jadwal</th>
                        <th>Durasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ujian as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->nama_ujian }}</td>
                            <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $item->guru->name ?? '-' }}</td>
                            <td>{{ date('d-m-Y H:i', strtotime($item->waktu_mulai)) }}</td>
                            <td>{{ $item->durasi }} menit</td>
                            <td>{{ ucfirst($item->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada ujian</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection