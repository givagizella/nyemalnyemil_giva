@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Tambah Pelanggan</h2>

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


    <form action="{{ route('pelanggan.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
        </div>

        <div class="mb-3">
            <label>No Telepon</label>
            <input type="number" name="no_tlp" class="form-control" value="{{ old('no_tlp') }}">
        </div>

        <button type="submit" class="btn btn-primary">Tambah Pelanggan</button>
    </form>
</div>
@endsection
