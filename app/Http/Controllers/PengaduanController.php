<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    public function pengaduan()
    {
        return view('pengaduan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pengguna_id' => 'required|exists:penggunas,id',
            'judul_pengaduan' => 'required|string|max:255',
            'tgl_lapor' => 'required|date',
            'status_laporan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        return redirect('pengaduan')->with('success', 'Pengaduan berhasil dibuat.');
    }
}
