<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $user = User::all(); // Mengambil semua data produk
        return view('home.user.index', compact('user')); // Menampilkan data ke view
    }

    // Menampilkan form untuk menambah produk
    public function create()
    {
        return view('home.user.create'); // Menampilkan form create
    }

    // Menyimpan data produk baru
    public function store(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|integer|min:0',

        ]);




        // Menyimpan produk baru ke database
        User::create([
            'name'=>$request->name,
            'username' => $request->username,
            'password' => $request->password,

        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }

    // Menampilkan form untuk mengedit produk
    public function edit($id)
    {
        $user = User::findOrFail($id); // Mencari produk berdasarkan ID
        return view('home.user.edit', compact('user')); // Menampilkan form edit
    }

    // Memperbarui data produk
    public function update(Request $request, $id)
    {
        // Validasi inputan
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|integer|min:0',

        ]);

         $user = User::findOrFail($id);


        // Mencari produk berdasarkan ID dan memperbarui data
        $user = User::findOrFail($id);
        $user->update([
          'name'=>$request->name,
            'username' => $request->username,
            'password' => $request->password,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $user = User::findOrFail($id); // Mencari produk berdasarkan ID
        $user->delete(); // Menghapus produk

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }
}
