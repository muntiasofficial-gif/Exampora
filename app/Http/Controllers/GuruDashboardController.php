<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;
use App\Models\Soal;

class GuruDashboardController extends Controller
{
    public function index() {
        $totalUjian = Ujian::where('guru_id', auth()->id())->count();
        $totalSoal = Soal::whereHas('ujian', function($query) {
            $query->where('guru_id', auth()->id());})->count();
        $ujians = Ujian::with(['mataPelajaran', 'kelas'])->where('guru_id', auth()->id())->latest()->take(5)->get();
        return view('guru.dashboard', compact(
            'totalUjian',
            'totalSoal',
            'ujians',
        ));
    }
}
