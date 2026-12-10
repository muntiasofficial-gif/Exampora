<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kelas;
use App\Models\MataPelajaran;

class AdminController extends Controller
{
    public function index() {
        $totalGuru = User::where('role', 'guru')->count();
        $totalMurid = User::where('role', 'murid')->count();
        $totalMapel = MataPelajaran::count();
        $totalKelas = Kelas::count();
        $totalUjian = \App\Models\Ujian::count();
        return view('admin.dashboard', compact('totalGuru', 'totalMurid', 'totalKelas', 'totalMapel', 'totalUjian'));
    }
}
