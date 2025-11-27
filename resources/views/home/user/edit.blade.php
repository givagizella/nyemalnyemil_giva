@extends('layouts.master') {{-- pastikan nama folder/file sesuai --}}

@section('content')
<div class="container">
    <h2>Edit User</h2>

   <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">


        @csrf
        @method('PUT')


        <div class="mb-3">
            <label>Nama User</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ $user->nama_produk }}">
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="number" name="harga" class="form-control" value="{{ $user->harga }}">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="number" name="stok" class="form-control" value="{{ $user->stok }}">
        </div>

        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
</div>
@endsection
