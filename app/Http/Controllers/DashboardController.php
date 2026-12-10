<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $pengaduan = Pengaduan::with(['pengguna', 'user'])->get();
        return view('dashboard', compact('pengaduan'));
    }

    public function edit(String $id)
    {
        $users = User::all();
        $penggunas = Pengguna::all();
        $pengaduans = Pengaduan::find($id);
        return view('dashboard.edit', compact('users', 'pengaduans', 'penggunas'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'user_id'           => 'nullable',
            'pengguna_id'       => 'required',
            'judul_pengaduan'   => 'required|string|max:255',
            'tgl_lapor'         => 'required|date',
            'status_laporan'    => 'required|in:diterima,proses,selesai,ditolak',
            'lokasi'            => 'required|string|max:255',
            'kategori'          => 'required|in:fasilitas_rusak,kebersihan,laka_lantas,lainnya',
            'deskripsi'         => 'required|string',
            'lampiran'          => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $lampiranName = $pengaduan->lampiran;
        $lampiran = $request->file('lampiran');
        $lampiranName = Str::random(10) . '.' . $lampiran->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('lampiran', $lampiran, $lampiranName);

        $pengaduan->update([
            'user_id' => $request->user_id,
            'pengguna_id' => $request->pengguna_id,
            'judul_pengaduan' => $request->judul_pengaduan,
            'tgl_lapor' => $request->tgl_lapor,
            'status_laporan' => $request->status_laporan,
            'lokasi' => $request->lokasi,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'lampiran' => $lampiranName,
        ]);

        return redirect('dashboard')->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function destroy(String $id)
    {
        $pengaduan = Pengaduan::find($id);

        if ($pengaduan->lampiran != null) {
            Storage::disk('public')->delete('lampiran/' . $pengaduan->lampiran);
        }

        $pengaduan->delete();

        return redirect()->route('dashboard')->with('success', 'Data Pengaduan berhasil dihapus');
    }
}
