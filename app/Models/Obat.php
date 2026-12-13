<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obats';

    protected $fillable = [
        'nama_obat',
        'jenis',
        'stok',
        'satuan',
        'deskripsi',
    ];

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}