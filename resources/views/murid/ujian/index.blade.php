@extends('layouts.murid')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Daftar Ujian</h4>
        <p class="text-muted mb-0">Pilih ujian yang tersedia untuk kelas kamu.</p>
    </div>
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ujians as $ujian)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $ujian->nama_ujian }}</td>
                                <td>{{ $ujian->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td>{{ $ujian->guru->name ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($ujian->waktu_mulai)->format('d M Y, H:i') }}</td>
                                <td>{{ $ujian->durasi }} menit</td>
                                <td>
                                    @php
                                        $hasil = $ujian->hasilUjians->first();
                                    @endphp
                                    @if ($hasil && $hasil->status === 'selesai')
                                        <a href="{{ route('murid.ujian.hasil', $hasil->id) }}" class="btn btn-success btn-sm">
                                            <i class="bi bi-eye me-1"></i> Lihat Hasil
                                        </a>
                                        @elseif ($hasil && $hasil->status === 'sedang_dikerjakan')
                                        <a href="{{ route('murid.ujian.mulai', $ujian->id) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-arrow-repeat me-1"></i> Lanjutkan
                                        </a>
                                        @else
                                        <a href="{{ route('murid.ujian.mulai', $ujian->id) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-play-fill me-1"></i> Mulai
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-journal-x fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">Belum ada ujian yang tersedia o_o</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection