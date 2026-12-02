<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;

class UjianController extends Controller
{
    public function index (){
        $ujian = Ujian::with([
            'mataPelajaran',
            'kelas',
            'guru',
        ])->latest()->get();
    return view('admin.ujian.index', compact('ujian'));
    }
}
