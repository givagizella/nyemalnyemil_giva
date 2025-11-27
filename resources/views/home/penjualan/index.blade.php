@extends('layouts.master')

@section('content')
    <div class="pc-container">
        <h3>Data Penjualan</h3>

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
                    <a href="{{ route('penjualan.create') }}" class="btn btn-success">Tambah Penjualan</a>
                </div>
                    <h3>Daftar Penjualan</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Nama Pelanggan</th>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>jumlah</th>
                                <th>Total Harga</th>
                                <th>Diskon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualan as $p)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->tanggal }}</td>
                                    <td>{{ $p->pelanggan ?->nama_pelanggan ?? '-'}}</td>
                                    <td>{{ $p->produk->nama_produk }}</td>
                                    <td>Rp {{ number_format($p->produk->harga, 0, ',', '.') }}</td>
                                    <td>{{ $p->produk->diskon }}%</td>
                                    <td>{{ $p->jumlah }}</td>
                                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('penjualan.edit', $p->id) }}" class="btn btn-warning">Edit</a>
                                       <form action="{{ route('penjualan.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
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
