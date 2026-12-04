<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Pengguna;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function create()
    {
        return view('home.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'nama_pengguna'     => 'required',
            'judul_pengaduan'   => 'required|max:100',
            'tgl_lapor'         => 'required|date',
            'status_laporan'    => 'required|in:diterima,proses,selesai,ditolak',
            'kategori'          => 'required|in:fasilitas_rusak,kebersihan,laka_lantas,lainnya',
            'lokasi'            => 'required',
            'deskripsi'         => 'required|max:1000',
            'lampiran'          => 'required'
        ]);

        Pengaduan::create([
            'nama_pengguna' => $request->nama_pengguna,
            'judul_pengaduan' => $request->judul_pengaduan,
            'tgl_lapor' => $request->tgl_lapor,
            'status_laporan' => $request->status_laporan,
            'kategori' => $request->kategori,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'lampiran' => $request->lampiran
        ]);

        // Pengaduan::create($request->all());

        return redirect()->route('home')->with('success', 'Pengaduan berhasil dibuat.');
    }
}
