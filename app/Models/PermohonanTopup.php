<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermohonanTopup extends Model
{
    protected $table = 'tabel_permohonan_topup';
    protected $primaryKey = 'id_permohonan';

    protected $fillable = [
        'id_pengguna',
        'jumlah_topup',
        'bukti_transfer',
        'status',
        'keterangan_tolak',
        'tanggal_permohonan',
        'tanggal_diproses',
    ];

    protected $casts = [
        'tanggal_permohonan' => 'datetime',
        'tanggal_diproses' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
