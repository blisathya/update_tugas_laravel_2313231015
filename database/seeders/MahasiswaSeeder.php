<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        // buat 10 data mahasiswa acak
        Mahasiswa::factory()->count(10)->create();
    }
}
