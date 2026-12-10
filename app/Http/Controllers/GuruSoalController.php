<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;
use App\Models\Soal;

class GuruSoalController extends Controller
{
    public function index ($ujian_id){
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($ujian_id);
        $soals = $ujian->soals()->latest()->get();
        return view('guru.soal.index', compact('ujian', 'soals'));
    }

    public function create($ujian_id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($ujian_id);
        return view('guru.soal.create', compact('ujian'));
    }

    public function store(Request $request, $ujian_id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($ujian_id);
        $request->validate([
            'pertanyaan' => 'required|string',
            'jenis_soal' => 'required|in:pilihan_ganda',
            'pilihan_a' => 'required|string',
            'pilihan_b' => 'required|string',
            'pilihan_c' => 'required|string',
            'pilihan_d' => 'required|string',
            'kunci_jawaban' => 'required|in:A,B,C,D',
        ]);
        $ujian->soals()->create([
            'pertanyaan' => $request->pertanyaan,
            'jenis_soal' => $request->jenis_soal,
            'pilihan_a' => $request->pilihan_a,
            'pilihan_b' => $request->pilihan_b,
            'pilihan_c' => $request->pilihan_c,
            'pilihan_d' => $request->pilihan_d,
            'kunci_jawaban' => $request->kunci_jawaban,
        ]);
        return redirect()->route('guru.soal.index', $ujian->id)->with('success', 'soal berhasil ditambahkan!');
    }

    public function edit($ujian_id, $soal_id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrfail($ujian_id);
        $soal = $ujian->soals()->findOrFail($soal_id);
        return view('guru.soal.edit', compact('ujian', 'soal'));
    }

    public function update(Request $request, $ujian_id, $soal_id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($ujian_id);
        $soal = $ujian->soals()->findOrFail($soal_id);
        $request->validate([
            'pertanyaan' => 'required|string',
            'jenis_soal' => 'required|in:pilihan_ganda',
            'pilihan_a' => 'required|string',
            'pilihan_b' => 'required|string',
            'pilihan_c' => 'required|string',
            'pilihan_d' => 'required|string',
            'kunci_jawaban' => 'required|in:A,B,C,D',
        ]);
        $soal->update([
            'pertanyaan' => $request->pertanyaan,
            'jenis_soal' => $request->jenis_soal,
            'pilihan_a' => $request->pilihan_a,
            'pilihan_b' => $request->pilihan_b,
            'pilihan_c' => $request->pilihan_c,
            'pilihan_d' => $request->pilihan_d,
            'kunci_jawaban' => $request->kunci_jawaban,
        ]);
        return redirect()->route('guru.soal.index', $ujian->id)->with('success', 'Soal berhasil diperbarui!');
    }

    public function destroy($ujian_id, $soal_id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($ujian_id);
        $soal = $ujian->soals()->findOrFail($soal_id);
        $soal->delete();
        return redirect()->route('guru.soal.index', $ujian->id)->with('success', 'Soal berhasil dihapus!');
    }
}
