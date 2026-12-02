<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index() {
        $guru = User::where('role', 'guru')->orderBy('name', 'asc')->get();
        return view('admin.guru.index', compact('guru'));
    }

    public function create() {
        return view('admin.guru.create');
    }

    public function edit($id) {
        $guru=User::where('role', 'guru')->findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required|string|max:255', 
                            'email' => 'required|email|unique:users,email',
                            'password' => 'required|min:8|confirmed']);
        User::create(['name' => $request->name,
                      'email' => $request->email,
                      'password' => Hash::make($request->password), 'role' => 'guru']);
        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan');
    }

    public function update(Request $request, $id) {
        $guru = User::where('role', 'guru')->findOrFail($id);
        $request->validate(['name' => 'required|string|max:255',
                            'email' => 'required|email|unique:users,email,' . $guru->id]);
        $guru->update(['name' => $request->name, 'email' => $request->email,]);
        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil di Update!');
    }

    public function destroy($id) {
        $guru = User::where('role', 'guru')->findOrFail($id);
        $guru->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus!');
    }
}
