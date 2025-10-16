<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    public function definition()
    {
        $gender = $this->faker->randomElement(['L', 'P']);
        $nama = $this->faker->name($gender === 'L' ? 'male' : 'female');
        $angkatan = $this->faker->numberBetween(2018, 2025);

        // contoh NPM: 12 digit random (sesuaikan format kampus Anda)
        $nim = $this->faker->unique()->numerify('231323####');

        return [
            'nama' => $nama,
            'nim' => $nim,
            'jurusan' => $this->faker->randomElement([
                'Teknik Informatika', 'Sistem Informasi', 'Teknik Komputer',
                'Manajemen', 'Akuntansi'
            ]),
            'email' => $this->faker->unique()->safeEmail(),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '2004-01-01'),
            'jenis_kelamin' => $gender,
            'alamat' => $this->faker->address(),
            'no_hp' => $this->faker->phoneNumber(),
            'angkatan' => $angkatan,
        ];
    }
}
