@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- <div class="row justify-content-center mb-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{ __('You are logged in!') }}
                    </div>
                </div>
            </div>
        </div> --}}

        {{-- pesan sukses --}}
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Data Pengaduan</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelapor</th>
                            <th>Judul Pengaduan</th>
                            <th>tgl Lapor</th>
                            <th>Status Laporan</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Lampiran</th>
                            <th>Admin</th>
                            <th>Aksi</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengaduan as $index => $item)
                            <tr>
                                <td> {{ $index + 1 }} </td>
                                <td> {{ $item->pengguna->nama_pengguna }}</td>
                                <td> {{ $item->judul_pengaduan }}</td>
                                <td> {{ $item->tgl_lapor }}</td>
                                <td> {{ $item->status_laporan }}</td>
                                <td> {{ $item->lokasi }}</td>
                                <td> {{ $item->kategori }}</td>
                                <td> {{ $item->deskripsi }}</td>
                                <td> {{ $item->lampiran }}</td>
                                <td> {{ $item->user->name ?? 'Belum di proses' }}</td>
                                <td>
                                    <div>
                                        <a href="{{ route('dashboard.edit', $item->id) }}" class="btn btn-warning">edit</a>
                                        <form action="{{ route('dashboard.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>

                                    </div>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
