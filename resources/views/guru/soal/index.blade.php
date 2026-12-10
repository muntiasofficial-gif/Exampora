@extends('layouts.guru')
@section('title', 'Daftar Soal')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Daftar Soal</h4>
        <p class="text-muted mb-0">Kelola soal untuk ujian {{ $ujian->nama_ujian }}.</p>
    </div>
    <a href="{{ route('guru.ujian.index') }}" class="btn btn-outline-secondary me-2 " style="margin-left: 680px;">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <a href="{{ route('guru.soal.create', $ujian->id) }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Soal
    </a>
</div>
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>                        
                        <th>Pertanyaan</th>                        
                        <th width="180" class="text-center">Jenis Soal</th>                        
                        <th width="200" class="text-center">Aksi</th>                        
                    </tr>
                </thead>
                <tbody>
                    @forelse ($soals as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->pertanyaan }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary">{{ ucfirst(str_replace('-', '', $item->jenis_soal)) }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('guru.soal.edit', [$ujian->id, $item->id]) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>                               
                           <button type="button" class="btn btn-sm btn-danger"
                           data-bs-toggle="modal" data-bs-target="#deleteSoalModal"
                           data-delete-url="{{ route('guru.soal.destroy', [$ujian->id, $item->id]) }}">
                                <i class="bi bi-trash3-fill"></i> Delete
                            </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada soal untuk ujian ini o_o</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteSoalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 65px; height: 65px; background: #fff0f0;">
                        <i class="bi-trash3-fill text-danger" style="font-size: 27px;"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-2">Hapus Soal?</h5>
                <p class="text-secondary small mb-4">Apakah kamu yakin ingin menghapus soal ini? Data yang sudah dihapus tidak dapat dikembalikan</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <form action="" id="deleteSoalForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('[data-delete-url]').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.getAttribute('data-delete-url');
            document.getElementById('deleteSoalForm').setAttribute('action', url);
        });
    });
</script>
@endsection