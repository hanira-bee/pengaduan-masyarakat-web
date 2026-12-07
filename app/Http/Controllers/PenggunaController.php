<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengguna;
use App\Models\Pengaduan;
use App\Models\User;

class PenggunaController extends Controller
{
    public function index()
    {
        $penggunas = Pengguna::all();
        return view('index', compact('penggunas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|string|max:255',
        ]);

        Pengguna::create([
            'nama_pengguna' => $request->nama_pengguna,
        ]);

        return redirect('/')->with('success', 'Nama anda berhasil disimpan.');
    }
}
