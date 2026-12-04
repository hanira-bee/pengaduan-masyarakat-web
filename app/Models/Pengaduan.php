<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $fillable = [
        'user_id',
        'pengguna_id',
        'judul_pengaduan',
        'tgl_lapor',
        'status_laporan',
        'lokasi',
        'kategori',
        'deskripsi',
        'lampiran'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class);
    }

}
