@extends('layouts.master')

@section('content')
    <div class="pc-container">
        <h3>Data Produk</h3>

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
                       <div class="mb-3">
                    <a href="{{ route('produk.create') }}" class="btn btn-success">Tambah Produk</a>
                </div>
                    <h3>Daftar Produk</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produk as $p)
                                <tr>
                                       <td>
                                 @if($p->gambar)
                                <img src="{{ asset('images/produk/'.$p->gambar) }}" width="80">
                                @else
                              Tidak ada
                              @endif
                              </td>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->nama_produk }}</td>
                                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                    <td>{{ $p->stok }}</td>
                                    <td>
                                        <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning">Edit</a>
                                       <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                       @csrf
                                       @method('DELETE')
                                       <button type="submit" class="btn btn-danger">Hapus</button>
                                       </form>




                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection
