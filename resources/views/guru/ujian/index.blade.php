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
                                <td style="color: green;" class="fw-semibold">{{ ucfirst($item->status) }}</td>
                                {{-- <td class="text-center">
                                    <a href="{{ route('guru.ujian.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                </td> --}}
                                <td class="text-center">
                                    @if ($item->status == 'draft')
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                        data-bs-target="#publishUjianModal" data-publish-url="{{ route('guru.ujian.publish', $item->id) }}"
                                        data-ujian-name="{{ $item->nama_ujian }}">
                                            <i class="bi bi-send-fill"></i> Terbitkan
                                        </button>
                                    @else
                                        {{-- <span class="badge bg-success">Terbit</span> --}}
                                    @endif
                                    <a href="{{ route('guru.ujian.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                     <a href="{{ route('guru.soal.index', $item->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-list-check"></i> Kelola Soal
                                </a>
                                <form action="{{ route('guru.ujian.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger"
                                data-bs-toggle="modal" data-bs-target="#deleteUjianModal" data-delete-url="{{ route('guru.ujian.destroy', $item->id) }}"
                                data-ujian-name="{{ $item->nama_ujian }}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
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
<div class="modal fade" id="publishUjianModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width: 65px; height: 65px; background: #eff6ff;">
                <i class="bi bi-send-fill text-primary" style="font-size: 30px;"></i></div>
                </div>
                <h5 class="fw-bold mb-2">Terbitkan Ujian?</h5>
                <p class="text-secondary small mb-4">Apakah kamu ingin menrbitkan ujian <strong id="publishUjianName" class="text-dark"></strong>? Setelah diterbitkan, ujian akan tersedia sesuai kelas ujian.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                        <form action="" id="publishUjianForm" method="POST">
                        @csrf                        
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-send-fill me-1"></i> Terbitkan!
                        </button>                        
                    </form>
                    </div>                    
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteUjianModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle"
                    style="width: 65px; height: 65px;">
                <i class="bi bi-trash3-fill text-danger" style="font-size: 30px;"></i></div>
                </div>
                <h5 class="fw-bold mb-2">Hapus Ujian?</h5>
                <p class="text-muted mb-4">Apakah kamu ingin menghapus ujian <strong id="deleteUjianName" class="text-dark"></strong>?
                semua soal dalam ujian juga akan terhapus dan tidak dapat dikembalikan.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4"
                        data-bs-dismiss="modal">Cancel</button>
                        <form action="" id="deleteUjianForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="bi bi-trash3-fill me-1"> Hapus!</i>
                            </button>
                        </form>
                    </div>
            </div>
        </div>
    </div>
</div>
<script>
    const publishUjianModal = document.getElementById('publishUjianModal');
    publishUjianModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-publish-url');
        const namaUjian = button.getAttribute('data-ujian-name');
    document.getElementById('publishUjianForm')
        .setAttribute('action', url);
    document.getElementById('publishUjianName') .textContent = namaUjian;
    });
    const deleteUjianModal = document.getElementById('deleteUjianModal');
    deleteUjianModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-delete-url');
        const namaUjian = button.getAttribute('data-ujian-name');
    document.getElementById('deleteUjianForm')
        .setAttribute('action', url);
    document.getElementById('deleteUjianName') .textContent = namaUjian;
    })
</script>
@endsection