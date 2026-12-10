<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kelas;

class MuridController extends Controller
{
    public function index() {
        $murid = User::where('role', 'murid')->orderBy('name', 'asc')->get();
        return view('admin.murid.index', compact('murid'));
    }

public function create()
{
    $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
    return view('admin.murid.create', compact('kelas'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'kelas_id' => 'required|exists:kelas,id',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => 'murid',
        'kelas_id' => $request->kelas_id,
    ]);

    return redirect()->route('admin.murid.index')
                     ->with('success', 'Murid berhasil ditambahkan!');
    }

    public function edit($id) {
        $murid = User::where('role', 'murid')->findOrFail($id);
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('admin.murid.edit', compact('murid', 'kelas'));
    }

    public function update(Request $request, $id) {
        $murid = User::where('role', 'murid')->findOrFail($id);
        $request->validate(['name' => 'required|string|max:255', 
        'email' => 'required|email|unique:users,email,' . $murid->id,
        'kelas_id' => 'required|exists:kelas,id']);
        $murid->update(['name' => $request->name, 'email' => $request->email, 'kelas_id' => $request->kelas_id]);
        return redirect()->route('admin.murid.index')->with('success', 'Data murid berhasil diupdate!');
    }

     public function destroy($id) {
        $murid = User::where('role', 'murid')->findOrFail($id);
        $murid->delete();
        return redirect()->route('admin.murid.index')->with('success', 'Data murid berhasil dihapus!');
    }
}
