@extends('layouts.guru')
@section('title', 'Ujian Saya')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Ujian Saya</h4>
        <p class="text-muted mb-0">Kelola ujian yang telah Anda buat.</p>
    </div>
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Daftar Ujian</h6>
                <a href="{{ route('guru.ujian.create') }}" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-plus-lg me-1"></i>Buat Ujian
                </a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ujian</th>
                            <th>Mapel</th>
                            <th>Kelas</th>
                            <th>Jadwal</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ujian as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->nama_ujian }}</td>
                                <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td>{{ $item->kelas->tingkat ?? '' }} {{ $item->kelas->nama_kelas ?? '-' }}</td>                                
                                <td>{{ date('d-m-Y H:i', strtotime($item->waktu_mulai)) }}</td>
                                <td>{{ $item->durasi }} menit</td>
                                <td>{{ ucfirst($item->status) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('guru.ujian.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Kamu belum membuat ujian nih o_o</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection