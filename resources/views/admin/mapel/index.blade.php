@extends('layouts.admin')
@section('title', 'Mata Pelajran')
@section('styles')
<style>
    .exampora-tooltip .tooltip-inner {
        background-color: hsl(0, 0%, 100%) !important;
        color: #343a40 !important;
        border-radius: 10px !important;
        padding: 10px 14px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12) !important;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        text-align: left;
        max-width: 300px;
    }

    .exampora-tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #ffffff !important;
    }
</style>
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold mb-1">Mata Pelajaran</h4>
            <p class="text-muted mb-0">Kelola mata pelajaran yang tersedia di Exampora.</p>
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
                    <h5 class="fw-bold mb-1">Daftar Mata Pelajaran</h5>
                    <small class="text-muted">Total: {{ $mapel->count() }} mata pelajaran</small>
                </div>
                <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary" 
                style="padding: 6px 14px; line-height: 1.2;">+ Tambah Mapel</a>
            </div>           
            <div class="table-responsive">
                <table class="table align-middle" style="table-layout: fixed; width: 100%;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 13%;">Kode Mapel</th>
                            <th style="width: 22%;">Nama Mata Pelajaran</th>
                            <th style="width: 35%;">Deskripsi</th>
                            <th style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mapel as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_mapel }}</td>
                                <td>{{ $item->nama_mapel }}</td>
                                <td>
                                    <span class="d-inline-block text-truncate align-middle"
                                    style="max-width: 100%;
                                     cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top"
                                                                          
                                    title="{{ $item->deskripsi }}">{{ $item->deskripsi ?? '-' }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.mapel.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#deleteMapelModal" data-delete-url="{{ route('admin.mapel.destroy', $item->id) }}"
                                    onclick="document.getElementById('deleteMapelForm').action = this.getAttribute('data-delete-url')">
                                    <i class="bi bi-trash"></i>
                                    Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada mata pelajaran</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteMapelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle"
                    style="width: 65px; height: 65px;">
                <i class="bi bi-trash3-fill text-danger fs-3"></i></div>
                </div>
                <h5 class="fw-bold mb-2">Hapus Mata Pelajaran?</h5>
                <p class="text-muted mb-4">Data mata pelajaran yang dihapus tidak dapat dikembalikan</p>
                    <form action="" id="deleteMapelForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-light border me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(element) {
        new bootstrap.Tooltip(element, {customClass: 'exampora-tooltip'});
    });
</script>
@endsection