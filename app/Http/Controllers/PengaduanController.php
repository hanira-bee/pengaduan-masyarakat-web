<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\User;

class PengaduanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'pengguna_id' => 'required',
            'judul_pengaduan' => 'required|string|max:255',
            'tgl_lapor' => 'required|date',
            'status_laporan' => 'nullable|in:diterima,proses,selesai,ditolak',
            'lokasi' => 'required|string|max:255',
            'kategori' => 'required|in:fasilitas_rusak,kebersihan,laka_lantas,lainnya',
            'deskripsi' => 'required|string',
            'lampiran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // user_id is admin to manage database Pengaduan, i set it to null cuz the report is submitted by pengguna, status_laporan is submitted by admin, pengguna_id get from the selected name in the form

        $lampiran = $request->file('lampiran');
        $lampiranName = Str::random(10) . '.' . $lampiran->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('lampiran', $lampiran, $lampiranName);

        Pengaduan::create([
            'user_id' => null,
            'pengguna_id' => $request->pengguna_id,
            'judul_pengaduan' => $request->judul_pengaduan,
            'tgl_lapor' => $request->tgl_lapor,
            'status_laporan' => $request->status_laporan ?? 'diterima',
            'lokasi' => $request->lokasi,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'lampiran' => $lampiranName,
        ]);

        return redirect('/')->with('success', 'Pengaduan anda berhasil disimpan.');
    }
}
