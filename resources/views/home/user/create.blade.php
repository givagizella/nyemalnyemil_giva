@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Tambah User</h2>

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


    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Nama User</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="{{ old('username') }}">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="number" name="password" class="form-control" value="{{ old('password') }}">
        </div>


        <button type="submit" class="btn btn-primary">Tambah User</button>
    </form>
</div>
@endsection
