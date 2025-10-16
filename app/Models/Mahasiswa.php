<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas'; // atau 'mahasiswa' sesuai preferensi
    protected $fillable = [
        'nama',
        'nim',
        'jurusan',
        'email',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'angkatan'
    ];
}
