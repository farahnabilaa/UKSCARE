<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswas';

    protected $fillable = [
        'nama',
        'kelas',
        'jenis_kelamin',
    ];

    // Relasi siswa dengan kunjungan
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'siswa_id');
    }
}
