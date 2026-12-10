<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;
use App\Models\MataPelajaran;
use App\Models\Kelas;

class GuruUjianController extends Controller
{
    public function index() {
        $ujian = Ujian::with([
            'mataPelajaran',
            'kelas',
            'guru',
        ])->where('guru_id', auth()->id())->latest()->get();
    return view('guru.ujian.index', compact('ujian'));
    }

    public function create() {
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
    return view('guru.ujian.create', compact('mataPelajaran', 'kelas'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_ujian' => 'required|string|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kelas_id' => 'required|exists:kelas,id',
            'deskripsi' => 'nullable|string',
            'waktu_mulai' => 'required|date',
            'durasi' => 'required|integer|min:1',
        ]);
        Ujian::create([
            'nama_ujian' => $request->nama_ujian,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kelas_id' => $request->kelas_id,
            'guru_id' => auth()->id(),
            'deskripsi' => $request->deskripsi,
            'waktu_mulai' => $request->waktu_mulai,
            'durasi' => $request->durasi,
            'status' => 'draft',
        ]);
        return redirect()->route('guru.ujian.index')->with('success', 'Ujian berhasil dibuat!');
    }

    public function edit($id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($id);
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
    return view('guru.ujian.edit', compact(
        'ujian',
        'mataPelajaran',
        'kelas',
    ));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nama_ujian' => 'required|string|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kelas_id' => 'required|exists:kelas,id',
            'deskripsi' => 'nullable|string',
            'waktu_mulai' => 'required|date',
            'durasi' => 'required|integer|min:1',
        ]);
         $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($id);
         $ujian->update([
            'nama_ujian' => $request->nama_ujian,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kelas_id' => $request->kelas_id,
            'deskripsi' => $request->deskripsi,
            'waktu_mulai' => $request->waktu_mulai,
            'durasi' => $request->durasi,            
         ]);
    return redirect()->route('guru.ujian.index')->with('success', 'Ujian berhasil diperbarui!');
    }

    public function publish($id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($id);
        $ujian->update([
            'status' => 'published',
        ]);
        return redirect()->route('guru.ujian.index')->with('success', 'Ujian berhasil diterbitkan!');
    }

    public function destroy($id) {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($id);       
        $ujian->delete();
        return redirect()->route('guru.ujian.index', $ujian->id)->with('success', 'Ujian berhasil dihapus!');
    }
}
