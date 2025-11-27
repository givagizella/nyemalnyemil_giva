<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $produk = Produk::all(); // Mengambil semua data produk
        return view('home.produk.index', compact('produk')); // Menampilkan data ke view
    }

    // Menampilkan form untuk menambah produk
    public function create()
    {
        return view('home.produk.create'); // Menampilkan form create
    }

    // Menyimpan data produk baru
    public function store(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $gambarName = null;
        if($request->hasFile('gambar')){
        $gambarName = time().'_'.$request->file('gambar')->getClientOriginalName();
        $request->file('gambar')->move(public_path('images/produk'), $gambarName);
    }


        // Menyimpan produk baru ke database
        Produk::create([
            'gambar'=>$gambarName,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan form untuk mengedit produk
    public function edit($id)
    {
        $produk = Produk::findOrFail($id); // Mencari produk berdasarkan ID
        return view('home.produk.edit', compact('produk')); // Menampilkan form edit
    }

    // Memperbarui data produk
    public function update(Request $request, $id)
    {
        // Validasi inputan
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

         $produk = Produk::findOrFail($id);

    if($request->hasFile('gambar')){
        // Hapus gambar lama jika ada
        if($produk->gambar && file_exists(public_path('images/produk/'.$produk->gambar))){
            unlink(public_path('images/produk/'.$produk->gambar));
        }
        $gambarName = time().'_'.$request->file('gambar')->getClientOriginalName();
        $request->file('gambar')->move(public_path('images/produk'), $gambarName);
        $produk->gambar = $gambarName;
    }

        // Mencari produk berdasarkan ID dan memperbarui data
        $produk = Produk::findOrFail($id);
        $produk->update([
            'gambar'=>$gambarName,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id); // Mencari produk berdasarkan ID
        $produk->delete(); // Menghapus produk

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
