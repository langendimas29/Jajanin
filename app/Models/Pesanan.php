<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'tabel_pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_pengguna',
        'id_kantin',
        'waktu_pesan',
        'total_harga',
        'status_pesanan',
        'nomor_antrean',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pesan' => 'datetime',
        ];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kantin()
    {
        return $this->belongsTo(Kantin::class, 'id_kantin', 'id_kantin');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_pesanan', 'id_pesanan');
    }
}
