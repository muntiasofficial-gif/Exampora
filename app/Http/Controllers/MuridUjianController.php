<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;
use App\Models\HasilUjian;
use App\Models\JawabanUjian;
use Illuminate\Support\Facades\Auth;

class MuridUjianController extends Controller
{
    public function index() {
        $murid = auth()->user();
        $ujians = Ujian::with(['mataPelajaran', 'guru', 'kelas', 'hasilUjians' => function($query) use($murid) {
            $query->where('murid_id', $murid->id); 
        }])->where('kelas_id', $murid->kelas_id)
        ->where('status', 'published')->latest()->get();
    return view('murid.ujian.index', compact('ujians'));
    }



    public function mulai($id){
        $murid = auth()->user();
        $ujian = Ujian::where('kelas_id', $murid->kelas_id)->where('status', 'published')->findOrFail($id);
        $hasilUjian = HasilUjian::firstOrCreate([
            'ujian_id' => $ujian->id,
            'murid_id' => $murid->id,
        ],[
            'waktu_mulai' => now(),
            'status' => 'sedang_dikerjakan',
        ]);
        if ($hasilUjian->status !== 'sedang_dikerjakan') {
            return redirect()->route('murid.ujian.hasil', $hasilUjian)->with('error', 'Ujian ini sudah selesai dikerjakan');
        }
        $jawabanTersimpan = $hasilUjian->jawabanUjians()->pluck('jawaban', 'soal_id')->toArray();
        $batasWaktu = \Carbon\Carbon::parse($hasilUjian->waktu_mulai)->addMinutes((int) $ujian->durasi);
        return view('murid.ujian.mulai', compact('ujian', 'hasilUjian', 'jawabanTersimpan', 'batasWaktu'));
    }

    public function simpanJawaban(Request $request, $id) {
        $request->validate([
            'jawaban' =>'required|array|min:1',
            'jawaban.*' =>'required|in:A,B,C,D',
        ]);
        $murid = auth()->user();
        $ujian = Ujian::where('kelas_id', $murid->kelas_id)->where('status', 'published')->findOrFail($id);
        $hasilUjian = HasilUjian::where('ujian_id', $ujian->id)->where('murid_id', $murid->id)->where('status', 'sedang_dikerjakan')->firstOrFail();
        $jawaban = $request->jawaban;
        $soalIds = $ujian->soals()->whereIn('id', array_keys($jawaban))->pluck('id')->map(function ($id) {
            return (string) $id;
        })->all();
        if (count($soalIds) !== count($jawaban)) {
            abort(403);
        }
        foreach($jawaban as $soalId => $pilihan) {
            $hasilUjian->jawabanUjians()->updateOrCreate(
                ['soal_id' => $soalId],
                ['jawaban' => $pilihan],
            );
        }
        return back()->with('success', 'Jawaban berhasil disimpan!');
    }

    public function selesaikan($id) {
        $murid = auth()->user();
        $ujian = Ujian::where('kelas_id', $murid->kelas_id)->where('status', 'published')->findOrFail($id);
        $hasilUjian = HasilUjian::where('ujian_id', $ujian->id)->where('murid_id', $murid->id)->where('status', 'sedang_dikerjakan')->firstOrFail();
        $totalSoal = $ujian->soals()->count();
        $jawabanMurid = $hasilUjian->jawabanUjians()->with('soal')->get();
        $jumlahBenar = $jawabanMurid->filter(function($jawaban) {
            return $jawaban->soal && $jawaban->jawaban === $jawaban->soal->kunci_jawaban;
        })->count();
        $nilai = $totalSoal > 0 ? round(($jumlahBenar / $totalSoal) * 100, 2): 0;
        $hasilUjian->update([
            'nilai' => $nilai,
            'status' => 'selesai',
            'waktu_selesai' =>now(),
        ]);
        return redirect()->route('murid.ujian.hasil', $hasilUjian->id)->with('success', 'Ujian berhasil diselesaikan!');
    }

    public function hasil($id) {
        $hasilUjian = HasilUjian::with([
            'ujian.mataPelajaran',
            'ujian.guru'
        ])->where('murid_id', auth()->id())->where('status', 'selesai')->findOrFail($id);
        return view('murid.ujian.hasil', compact('hasilUjian'));
    }
    
}
