<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use Psy\TabCompletion\Matcher\VariablesMatcher;

class KelasController extends Controller
{
    public function index() {
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
    return view('admin.kelas.index', compact('kelas'));
    }

    public function create() {
        return view('admin.kelas.create');
    }

    public function store(Request $request) {
        $request->validate(['nama_kelas' => 'required|string|max:255',
        'tingkat' => 'required|in:X,XI,XII', 'jurusan' => 'required|string|max:255',]);
        kelas::create(['nama_kelas' => $request->nama_kelas,
         'tingkat' => $request->tingkat, 'jurusan' => $request->jurusan,]);
         return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function edit($id){
        $kelas =  Kelas::findOrFail($id);
        return view('admin.kelas.edit', compact('kelas'));
    }

    public function update(Request $request, $id) {
        $kelas =  Kelas::findOrFail($id);
        $request->validate(['nama_kelas' => 'required|string|max:255',
        'tingkat' => 'required|in:X,XI,XII', 'jurusan' => 'required|string|max:255',]);
        $kelas->update(['nama_kelas' => $request->nama_kelas, 'tingkat' => $request->tingkat,
        'jurusan' => $request->jurusan,]);
        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id) {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil dihapus!');
    }
}
