<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class MuridController extends Controller
{
    public function index() {
        $murid = User::where('role', 'murid')->orderBy('name', 'asc')->get();
        return view('admin.murid.index', compact('murid'));
    }

public function create()
{
    return view('admin.murid.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => 'murid',
    ]);

    return redirect()->route('admin.murid.index')
                     ->with('success', 'Murid berhasil ditambahkan!');
    }

    public function edit($id) {
        $murid = User::where('role', 'murid')->findOrFail($id);
        return view('admin.murid.edit', compact('murid'));
    }

    public function update(Request $request, $id) {
        $murid = User::where('role', 'murid')->findOrFail($id);
        $request->validate(['name' => 'required|string|max:255', 
        'email' => 'required|email|unique:users,email,' . $murid->id,]);
        $murid->update(['name' => $request->name, 'email' => $request->email]);
        return redirect()->route('admin.murid.index')->with('success', 'Data murid berhasil diupdate!');
    }

     public function destroy($id) {
        $murid = User::where('role', 'murid')->findOrFail($id);
        $murid->delete();
        return redirect()->route('admin.murid.index')->with('success', 'Data murid berhasil dihapus!');
    }
}
