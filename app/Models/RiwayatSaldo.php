<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatSaldo extends Model
{
    protected $table = 'tabel_riwayat_saldo';
    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'id_pengguna',
        'jenis_transaksi',
        'nominal',
        'waktu',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
