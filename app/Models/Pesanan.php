<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_users',
        'id_paket',
        'tanggal_acara',
        'lokasi_acara',
        'deskripsi_tambahan',
        'upacara_adat',
        'jumlah_tamu',
        'status',
        'total_harga',
        'bukti_bayar',
        'tanggal_pemesanan',
    ];

    protected $casts = [
        'tanggal_acara' => 'date',
        'tanggal_pemesanan' => 'datetime',
        'total_harga' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }
}
