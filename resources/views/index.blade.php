@extends('layouts.app')

@section('title')
    Pengaduan Masyarakat
@endsection

@section('content')
    <div>
        <div class="container">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title my-2">Isi Nama lebih dulu</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('index.store') }}" method="POST">
                        @csrf
                        <div class="form-group my-2 ">
                            <label for="nama_pengguna">Nama</label>
                            <input type="text" class="form-control @error('nama_pengguna') is-invalid @enderror"
                                id="nama_pengguna" name="nama_pengguna" placeholder="Masukkan nama anda..."
                                value="{{ old('nama_pengguna') }}" required autofocus>
                            @error('nama_pengguna')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="my-2 d-flex justify-content-between">
                            <button class="btn btn-primary" type="submit">Simpan Data</button>
                        </div>
                    </form>
                    <div class="card-pengaduan my-14">
                        <a href="{{  route('pengaduan') }}" class="btn btn-primary">Buat Pengaduan</a>
                    </div>
                </div>
            </div>
        @endsection
