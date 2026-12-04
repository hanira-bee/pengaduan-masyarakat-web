<?php

namespace Database\Factories;

use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengaduan>
 */
class PengaduanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Pengaduan::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'pengguna_id' => Pengguna::factory(),
            'judul_pengaduan' => $this->faker->sentence(),
            'tgl_lapor' => $this->faker->date(),
            'status_laporan' => $this->faker->randomElement(['diterima', 'proses', 'selesai', 'ditolak']),
            'lokasi' => $this->faker->city(),
            'kategori' => $this->faker->randomElement(['fasilitas_rusak', 'kebersihan', 'laka_lantas', 'lainnya']),
            'deskripsi' => $this->faker->sentence(),
            'lampiran' => $this->faker->image(),


        ];
    }
}
