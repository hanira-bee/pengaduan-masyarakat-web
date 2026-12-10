@extends('layouts.app')

@section('title')
    Edit Pengaduan Masyarakat
@endsection

@section('content')
    <div>
        <div class="container">
            {{-- pesan sukses --}}
            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- EDIT PENGADUAN --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title my-2">Edit Pengaduan</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->keys() as $field)
                                    <li>Kolom bermasalah: <strong>{{ $field }}</strong></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('dashboard.update', $pengaduans->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group my-2">
                            <label for="user_id">Admin yg memproses pengaduan</label>
                            <select name="user_id" id="user_id" class="form-control">
                                <option value="">Pilih Admin</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">
                                       {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group my-2">
                            <label for="pengguna_id">Nama Pengguna</label>
                            <select class="form-control" name="pengguna_id" id="pengguna_id" required>
                                <option value="">Nama Pengguna</option>
                                @foreach ($penggunas as $pengguna)
                                    <option value="{{ $pengguna->id }}" {{ old('pengguna_id', $pengaduans->pengguna_id) == $pengguna->id ? 'selected' : '' }}>
                                        {{ $pengguna->nama_pengguna }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group my-2">
                            <label for="judul_pengaduan">Judul Pengaduan</label>
                            <input type="text" class="form-control" id="judul_pengaduan" name="judul_pengaduan"
                                placeholder="Masukkan judul pengaduan anda..." value="{{ old('judul_pengaduan', $pengaduans->judul_pengaduan) }}" required
                                autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="tgl_lapor">Tanggal Lapor</label>
                            <input type="date" class="form-control" id="tgl_lapor" name="tgl_lapor"
                                value="{{ old('tgl_lapor', $pengaduans->tgl_lapor) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="kategori">Kategori</label>
                            <select class="form-control" id="kategori" name="kategori" required autofocus>
                                <option value="">Pilih Kategori</option>
                                <option value="fasilitas_rusak" {{ old('kategori', $pengaduans->kategori) == 'fasilitas_rusak' ? 'selected' : '' }}>Fasilitas Rusak</option>
                                <option value="kebersihan" {{ old('kategori', $pengaduans->kategori) == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                <option value="laka_lantas" {{ old('kategori', $pengaduans->kategori) == 'laka_lantas' ? 'selected' : '' }}>Laka lantas</option>
                                <option value="lainnya" {{ old('kategori', $pengaduans->kategori) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group my-2">
                            <label for="status_laporan">Status Laporan</label>
                            <select name="status_laporan" id="status_laporan" class="form-control">
                                <option value="diterima">Diterima</option>
                                <option value="proses">Proses</option>
                                <option value="selesai">Selesai</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>


                        <div class="form-group my-2">
                            <label for="lokasi">Lokasi</label>
                            <input type="url" class="form-control" id="lokasi" name="lokasi"
                                placeholder="Masukkan lokasi pengaduan anda atau link url gmaps..."
                                value="{{ old('lokasi', $pengaduans->lokasi) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                                placeholder="Masukkan deskripsi pengaduan anda..." required autofocus>{{ old('deskripsi', $pengaduans->deskripsi) }}</textarea>
                        </div>

                        <div class="form-group my-2">
                            <label for="lampiran">Lampiran</label>
                            <input type="file" class="form-control" id="lampiran" name="lampiran"
                                value="{{ old('lampiran', $pengaduans->lampiran) }}" required autofocus>

                            <p>
                                File saat ini: {{ $pengaduans->lampiran }}
                            </p>
                        </div>

                        <div class="my-2 d-flex justify-content-between">
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
                            <button class="btn btn-primary" type="submit">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
