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
    public function pengaduan()
    {
        return view('pengaduan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_pengaduan' => 'required|string|max:255',
            'tgl_lapor' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lampiran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pengguna = Pengguna::findOrFail($id);
        $pengguna_id = $pengguna->id;
        $user_id = User::where('email', $request->email)->first()?->id;

        $lampiran = $request->file('lampiran');
        $lampiran_name = Str::random(10) . '.' . $lampiran->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('lampiran', $lampiran, $lampiran_name);

        // model pengaduan
        Pengaduan::create([
            'user_id' => $user_id,
            'pengguna_id' => $pengguna_id,
            'judul_pengaduan' => $request->judul_pengaduan,
            'tgl_lapor' => $request->tgl_lapor,
            'lokasi' => $request->lokasi,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'lampiran' => $lampiran,
        ]);
    }
}
