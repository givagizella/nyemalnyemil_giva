@extends('layouts.master')

@section('content')
    <div class="pc-container">
        <h3>Data Pelanggan</h3>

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
                     <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">Tambah Pelanggan</a>
                    <h3>Daftar Pelanggan</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Pelanggan</th>
                                <th>Alamat</th>
                                <th>No Telpon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pelanggan as $p)
                                <tr>
                                     <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->nama_pelanggan }}</td>
                                     <td>{{ $p->alamat }}</td>
                                    <td>{{ $p->no_tlp }}</td>
                                    <td>
                                        <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')>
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
