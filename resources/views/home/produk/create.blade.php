@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Tambah Produk</h2>

      <div class="pc-content">
            <div class="card">
                <div class="card-body">
                @if(session('success'))
                <script>
                Swal.fire({
                icon: 'success',
                 title: 'Berhasil',
                 text: '{{ session('success') }}',
                 timer: 2000,
                  showConfirmButton: false
                });
                </script>
                @endif


    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">

        @csrf
          <div class="mb-3">
            <label>Gambar Produk</label>
            <input type="file" name="gambar" class="form-control" value="{{ old('gambar') }}">
        </div>
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga') }}">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ old('stok') }}">
        </div>
         <div class="mb-3">
            <label>Diskon(%)</label>
            <input type="number" name="diskon" class="form-control" min="0" max="99" value="0" required>
        </div>

        <button type="submit" class="btn btn-primary">Tambah Produk</button>
    </form>
</div>
@endsection
