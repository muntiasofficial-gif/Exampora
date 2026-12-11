@extends('layouts.murid')
@section('content')
<div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
    <span class="fw-semibold">
        <i class="bi bi-clock me-2"></i> Sisa Hidupmu!
    </span>
    <span id="timerUjian" class="fw-bold fs-4">Memuat...</span>
</div>
<div class="container-fluid">
    <form action="{{ route('murid.ujian.jawaban', $ujian->id) }}" method="POST">
    @csrf
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-2">{{ $ujian->nama_ujian }}</h4>
            <div class="text-muted">
                <span class="me-3">
                    <i class="bi bi-book me-1"></i> {{ $ujian->mataPelajaran->nama_mapel ?? '-' }}
                </span>
                <span>
                    <i class="bi bi-book me-1"></i> {{ $ujian->durasi }} menit
                </span>
            </div>
        </div>
    </div>
    @forelse ($ujian->soals as $soal)
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Soal {{ $loop->iteration }}</h6>
                <p class="mb-4">{{ $soal->pertanyaan }}</p>
                @foreach ([
                    'A' => $soal->pilihan_a,
                    'B' => $soal->pilihan_b,
                    'C' => $soal->pilihan_c,
                    'D' => $soal->pilihan_d,
                ] as $opsi => $teks)
                    <div class="form-check mb-3">
                        <input type="radio" class="form-check-input" name="jawaban[{{ $soal->id }}]" id="soal{{ $soal->id }}{{ $opsi }}" 
                        value="{{ $opsi }}" {{ ($jawabanTersimpan[$soal->id] ?? '') === $opsi ? 'checked' : '' }}>
                        <label for="soal{{ $soal->id }}{{ $opsi }}" class="form-check-label">
                            <strong>{{ $opsi }}.</strong>{{ $teks }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body text-center py-5">
                <i class="bi bi-journal-x fs-1 text-muted"></i>
                <p class="text-muted mt-2 mb-0">Belum ada soal untuk ujian ini o_o</p>
            </div>
        </div>
    @endforelse
    <div class="d-flex justify-content-end gap-2 mt-4 mb-4">
        <button class="btn btn-primary px-4" type="submit">
            <i class="bi bi-save me-1"></i> Simpan Jawaban
        </button>
    </div>
    </form>
    
    <div class="text-end mb-4">
        <button type="button" class="btn btn-success px-4"
        data-bs-toggle="modal" data-bs-target="#selesaikanUjianModal">
    <i class="bi bi-check-circle me-1"></i> Selesaikan Ujian</button>
    </div>
</div>
<div class="modal fade" id="selesaikanUjianModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Selesaikan Ujian?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted">Apakah kamu yakin ingin menyelesaikan ujian ini? Setelah selesai jawaban tidak bisa diubah lagi...</div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('murid.ujian.selesaikan', $ujian->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success px-4">Selesaikan!</button>
                </form>
            </div>
        </div>
    </div>
</div>
<form id="formWaktuHabis" action="{{ route('murid.ujian.selesaikan', $ujian->id) }}" method="POST" class="d-none">
        @csrf
</form>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timer = document.getElementById('timerUjian');
        const formWaktuHabis = document.getElementById('formWaktuHabis');
        let sisaWaktu = {{ max(0, now()->diffInSeconds($batasWaktu, false)) }};
        function updateTimer() {
            if (sisaWaktu <= 0) {
                timer.textContent = '00:00';
                timer.classList.add('text-danger');
                formWaktuHabis.submit();
                return;
            }
        const menit = Math.floor(sisaWaktu / 60);
        const detik = sisaWaktu % 60;
        timer.textContent = String(menit).padStart(2, '0') + ':' + String(detik).padStart(2, '0');
        if (sisaWaktu <= 30) {
            timer.classList.add('text-danger');
        }
        sisaWaktu--;
        }
        updateTimer();
        const intervalTimer = setInterval(function() {
            if (sisaWaktu < 0) {
                clearInterval(intervalTimer);
                return;
            }
            updateTimer();
        }, 1000);
    });
</script>
@endsection