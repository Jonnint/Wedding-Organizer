<?php

namespace Database\Seeders;

use App\Models\Paket;
use Illuminate\Database\Seeder;

class PaketSeeder extends Seeder
{
    public function run(): void
    {
        $pakets = [
            [
                'nama_paket' => 'Paket Silver',
                'deskripsi' => 'Paket dasar untuk acara intimate',
                'harga' => 15000000,
            ],
            [
                'nama_paket' => 'Paket Gold',
                'deskripsi' => 'Paket menengah dengan fasilitas lengkap',
                'harga' => 25000000,
            ],
            [
                'nama_paket' => 'Paket Platinum',
                'deskripsi' => 'Paket premium dengan layanan eksklusif',
                'harga' => 50000000,
            ],
            [
                'nama_paket' => 'Paket Diamond',
                'deskripsi' => 'Paket ultimate untuk acara mewah',
                'harga' => 100000000,
            ],
        ];

        foreach ($pakets as $paket) {
            Paket::create($paket);
        }
    }
}
