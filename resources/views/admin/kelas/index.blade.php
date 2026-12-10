@extends('layouts.admin')
@section('title', 'Data Kelas')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Kelas</h4>
            <p class="text-muted mb-0">Kelola data kelas yang tersedia di Exampora.</p>
        </div>
         {{-- @if (session('success'))
            <div id="success-alert" class="alert alert-success alert-dismissible fade show mb-0 ms-auto"
            role="alert" style="width: 460px; max-width: 100%;">
        <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <script>
            setTimeout(function() {
                let alertElement = document.getElementById('success-alert');
            if(alertElement) {
                let alert = bootstrap.Alert.getOrCreateInstance(alertElement);
                alert.close();
            }
            }, 3000);
        </script>                   
        @endif --}}
    </div>
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Kelas</h5>
                    <small class="text-muted">Total: {{ $kelas->count() }} kelas</small>
                </div>
                <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary btn-sm px-3">+ Tambah Kelas</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>                            
                            <th>Tingkat</th>
                            <th>Jurusan</th>            
                            <th style="width: 180px;">Aksi</th>            
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kelas as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $item->nama_kelas }}</td>
                                <td>{{ $item->tingkat }}</td>
                                <td>{{ $item->jurusan }}</td>
                                <td>
                                    <a href="{{ route('admin.kelas.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button type="button"
                                        class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteKelasModal"
                                        data-delete-url="{{ route('admin.kelas.destroy', $item->id) }}"
                                        onclick="document.getElementById('deleteKelasForm').action = this.getAttribute('data-delete-url')">
                                        <i class="bi bi-trash3-fill"></i>
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada data kelas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Modal Hapus Kelas -->
<div class="modal fade" id="deleteKelasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-body text-center p-4">

                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle"
                         style="width: 65px; height: 65px;">
                        <i class="bi bi-trash3-fill text-danger fs-3"></i>
                    </div>
                </div>

                <h5 class="fw-bold mb-2">Hapus Data Kelas?</h5>

                <p class="text-muted mb-4">
                    Data kelas yang dihapus tidak dapat dikembalikan.
                </p>

                <form action="" id="deleteKelasForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="button"
                        class="btn btn-light border me-2"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-danger">
                        Ya, Hapus
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection