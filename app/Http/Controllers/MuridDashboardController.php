<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;

class MuridDashboardController extends Controller
{
    public function index() {
        $murid = auth()->user();
        $ujians = Ujian::with(['mataPelajaran', 'guru'])->where('kelas_id', $murid->kelas_id)->where('status', 'published')->latest()->get();
        return view('murid.dashboard', compact('murid', 'ujians'));
    }
}
