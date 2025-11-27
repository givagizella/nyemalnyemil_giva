@extends('layouts.master') {{-- pastikan nama folder/file sesuai --}}

@section('content')
<div class="container">
    <h2>Edit Produk</h2>

   <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">


        @csrf
        @method('PUT')

         <div class="mb-3">
        <label>Gambar Produk</label>
        <input type="file" name="gambar" class="form-control" value="{{ $produk->gambar }}">
    </div>

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Produk</button>
    </form>
</div>
@endsection
