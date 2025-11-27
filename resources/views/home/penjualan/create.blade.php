@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Tambah Penjualan</h2>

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


    <form action="{{ route('penjualan.store') }}" method="POST" enctype="multipart/form-data">

        @csrf
          <div class="mb-3">
            <label>Tanggal Penjualan</label>
            <input type="date" name="tanggal_penjualan" class="form-control" value="{{ old('tanggal_penjualan') }}">
        </div>
       <div class="mb-3">
              <label>Pelanggan</label>
          <select name="nama_pelanggan" class="form-control" required>
                <option value="">Pilih Pelanggan</option>
                @foreach($pelanggan as $p)
                <option value="{{ $p->id }}"> {{ $p->nama_pelanggan }}
                @endforeach
                </option>
            </select>
        </div>

        <div class="mb-3">
              <label>Produk</label>
          <select name="nama_produk" class="form-control" required>
                <option value="">Pilih Produk</option>
                @foreach($produk as $p)
                <option value="{{ $p->id }}">
                    {{ $p->nama_produk }}- Harga: {{ number_format($p->harga) }} - Diskon {{ $p->diskon }}%
                    @endforeach
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah') }}">
        </div>

        

        <button type="submit" class="btn btn-primary">Tambah Produk</button>
    </form>
</div>
@endsection
