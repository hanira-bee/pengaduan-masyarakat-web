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
                        <div class="form-group my-2 ">
                            <label for="judul_pengaduan">Judul Pengaduan</label>
                            <input type="text" class="form-control @error('judul_pengaduan') is-invalid @enderror"
                                id="judul_pengaduan" name="judul_pengaduan" placeholder="Masukkan judul pengaduan..."
                                value="{{ old('judul_pengaduan') }}" required autofocus>
                            @error('judul_pengaduan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group my-2 ">
                            <label for="tgl_lapor">Tanggal Lapor</label>
                            <input type="datetime-local" class="form-control @error('tgl_lapor') is-invalid @enderror"
                                id="tgl_lapor" name="tgl_lapor" value="{{ old('tgl_lapor') }}" required autofocus>
                            @error('tgl_lapor')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group my-2">
                            <label for="status_laporan">Status Laporan</label>
                            <select class="form-control  @error('status_laporan') is-invalid @enderror" id="status_laporan"
                                name="status_laporan" required autofocus>
                                <option value="">Pilih Status Laporan</option>
                                <option value="diterima" {{ old('status_laporan') == 'diterima' ? 'selected' : '' }}>
                                    Diterima</option>
                                <option value="proses" {{ old('status_laporan') == 'proses' ? 'selected' : '' }}>Proses
                                </option>
                                <option value="selesai" {{ old('status_laporan') == 'selesai' ? 'selected' : '' }}>Selesai
                                </option>
                                <option value="ditolak" {{ old('status_laporan') == 'ditolak' ? 'selected' : '' }}>Ditolak
                                </option>
                            </select>
                            @error('status_laporan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group my-2">
                            <label for="kategori">Kategori</label>
                            <select class="form-control @error('kategori') is-invalid @enderror" id="kategori"
                                name="kategori" required autofocus>
                                <option value="">Pilih Kategori</option>
                                <option value="fasilitas_rusak"
                                    {{ old('kategori') == 'fasilitas_rusak' ? 'selected' : '' }}>Fasilitas Rusak</option>
                                <option value="kebersihan" {{ old('kategori') == 'kebersihan' ? 'selected' : '' }}>
                                    Kebersihan</option>
                                <option value="laka_lantas" {{ old('kategori') == 'laka_lantas' ? 'selected' : '' }}>Laka
                                    lantas</option>
                                <option value="lainnya" {{ old('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya
                                </option>
                            </select>
                            @error('kategori')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group my-2">
                            <label for="lokasi">Lokasi Laporan</label>
                            <input type="url" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi"
                                name="lokasi" placeholder="https://maps.app.goo.gl/yKPr9t..." value="{{ old('lokasi') }}"
                                required>
                            @error('lokasi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group my-2">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" cols="2" rows="2">{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="form-group my-2">
                            <label for="Lampiran">Lampiran</label>
                            <input type="file" class="form-control" id="lampiran" name="lampiran"
                                value="{{ old('lampiran') }}" autofocus>
                            @error('lampiran')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="my-2 d-flex justify-content-between">
                            <button class="btn btn-primary" type="submit">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
