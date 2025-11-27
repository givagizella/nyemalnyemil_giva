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
                    <a href="{{ route('user.create') }}" class="btn btn-success">Tambah User</a>
                </div>
                    <h3>Daftar User</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Password</th>

                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user as $u)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $u->name }}</td>
                                    <td>{{  $u->username}} </td>
                                    <td>{{ $u->password }}</td>
                                    <td>
                                        <a href="{{ route('user.edit', $u->id) }}" class="btn btn-warning">Edit</a>
                                       <form action="{{ route('user.destroy', $u->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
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
