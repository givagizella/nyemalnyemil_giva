@extends('layouts.master') {{-- pastikan nama folder/file sesuai --}}

@section('content')
<div class="container">
    <h2>Edit Produk</h2>

   <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST" enctype="multipart/form-data">


        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="{{ $pelanggan->nama_pelanggan }}">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ $pelanggan->alamat }}">
        </div>

        <div class="mb-3">
            <label>Nomor Telepon</label>
            <input type="number" name="no_tlp" class="form-control" value="{{ $pelanggan->no_tlp }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Pelanggan</button>
    </form>
</div>
@endsection
