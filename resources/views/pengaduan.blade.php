@extends('layouts.app')

@section('title')
    Pengaduan Masyarakat
@endsection

@section('content')
    <div>
        <div class="container">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Isi Pengaduan Disini</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengaduan.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="nama_pengguna" class="form-control">Nama</label>
                            <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna" value="{{ $nama_otomatis }}" readonly> 
                        </div>
                        <div class="form-group mb-3">
                            <label for="judul_pengaduan" class="form-control">Judul Pengaduan</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
