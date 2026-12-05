<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;

class PenggunaController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|string|max:255',
        ]);

        Pengguna::create([
            'nama_pengguna' => $request->nama_pengguna,
        ]);

        return redirect('/');
    }
}
