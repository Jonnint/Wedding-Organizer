<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'paket';
    protected $primaryKey = 'id_paket';

    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'harga',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_paket', 'id_paket');
    }
}
