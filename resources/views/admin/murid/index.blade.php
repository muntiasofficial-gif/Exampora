@extends('layouts.admin')
@section('title', 'Manajemen Murid')
@section('content')

<div class="d-flex justify-content-betrween align-items-center flex-warp gap-3 mb-4">
    <div>
    <h4 class="fw-bold">Manajemen Murid</h4>
    <p class="text-secondary small">
        Kelola data murid yang terdaftar di sistem Exampora.
    </p>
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
<div class="card border-0 shadow-sm" style="border-radius: 13px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Data Murid</h5>
                <small class="text-secondary">
                    Total {{ $murid->count() }} murid terdaftar
                </small>
            </div>
            <a href="{{ route('admin.murid.create') }}" class="btn btn-primary btn-sm px-3">+ Tambah Murid</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kelas</th>
                        <th>Tanggal Terdaftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($murid as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">
                                {{ $item->name }}
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->kelas->tingkat ?? '' }} {{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td>
                                {{ $item->created_at->format('d-m-Y') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.murid.edit', $item->id) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteMuridModal"
                                    data-delete-url="{{ route('admin.murid.destroy', $item->id) }}"
                                    onclick="document.getElementById('deleteMuridForm').action = this.getAttribute('data-delete-url')">
                                    <i class="bi bi-trash3-fill"></i>
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <h6 class="text-secondary">
                                    Belum Ada Data Murid
                                </h6>
                                <small class="text-secondary">
                                    Data murid yang terdaftar akan muncul di sini.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteMuridModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow"
            style="border-radius: 15px;">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                        style="width: 65px; height: 65px; background: #fff0f0;">
                        <i class="bi bi-trash3-fill text-danger"
                            style="font-size: 27px;"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-2">Hapus Data Murid?</h5>
                <p class="text-secondary small mb-4">
                    Apakah kamu yakin ingin menghapus data murid ini?
                    Data yang sudah dihapus tidak dapat dikembalikan.
                </p>
                <form action="" id="deleteMuridForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button"
                            class="btn btn-light px-4"
                            data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit"
                            class="btn btn-danger px-4">
                            Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection