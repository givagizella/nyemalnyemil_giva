<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Pelanggan;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $penjualan = Penjualan::with('pelanggan', 'produk')->get();
        return view('home.penjualan.index', compact('penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produk = Produk::all();
        $pelanggan = Pelanggan::all();

        return view('home.penjualan.create', compact('pelanggan','produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_penjualan'=>'required|date',
            'id_pelanggan' => 'required|exists:id_pelanggan',
            'id_produk' => 'required|exists:id_produk',
            'jumlah'=>'required|numeric|min:1',

        ]);

         $produk = Produk::findOrFail($request->id_produk);
         if ($request->jumlah > $produk->stok) {
            return redirect()->back()->with('error,' ,'Stok Produk Tidak Cukup');
         }

         $total_harga = $produk->harga * $request->jumlah (1- $produk->diskon/100);


         $penjualan = Penjualan::create([
            'tanggal_penjualan'=>$request->tanggal_penjualan,
            'id_pelanggan'=>$request->id_pelanggan,
            'id_produk'=>$request->id_produk,
            'total_harga'=>$total_harga,
            'bayar'=>0,
            'kembalian'=>0

         ]);

         $produk->stok -= $penjualan->jumlah;
         $produk->save();

         return redirect()->route ('penjualan.index')->with('succes', 'penjualan berhasil');
    }

    public function detail($id)
    {
        $penjualan = Penjualan::with(['produk', 'pelanggan'])->findOrFail($id);
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'bayar'=>'required|numeric|min:0'
        ]);

        $penjualan= Penjualan::findOrFail($id);

        if ($request->bayar = $penjualan->total_harga){
            return redirect()->back()->with('eror', 'Uang Tidak Cukup' );
        }

        $penjualan->update([
            'bayar' => $request->bayar,
            'kembalian'=>$request->bayar - $penjualan->total_harga,
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Berhasil');
    }
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = Penjualan::with(relations: 'detail')->findOrFail($id);
        return view('home.penjualan.edit', compact('penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
