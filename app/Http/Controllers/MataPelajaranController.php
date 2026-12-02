<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataPelajaran;

class MataPelajaranController extends Controller
{
    public function index() {
        $mapel = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
    return view('admin.mapel.index', compact('mapel'));
    }

    public function create() {
        return view('admin.mapel.create');
    }

    public function store(Request $request) {
        $request->validate(['kode_mapel' => 'required|string|max:50|unique:mata_pelajaran,kode_mapel', 
        'nama_mapel' => 'required|string|max:255', 'deskripsi' => 'required|string',]);
        MataPelajaran::create(['kode_mapel' => $request->kode_mapel, 'nama_mapel' => $request->nama_mapel,
         'deskripsi' => $request->deskripsi,]);
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function edit($id) {
        $mapel = MataPelajaran::findOrFail($id);
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, $id) {
        $mapel = MataPelajaran::findOrFail($id);
        $request->validate(['kode_mapel' => 'required|string|max:50|unique:mata_pelajaran,kode_mapel,'.$id,
        'nama_mapel' => 'required|string|max:255', 'deskripsi' => 'required|string',]);
        $mapel->update(['kode_mapel' => $request->kode_mapel,
                        'nama_mapel' => $request->nama_mapel,
                        'deskripsi' => $request->deskripsi,]);
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    public function destroy($id) {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajran berhasil dihapus!');
    }
}
