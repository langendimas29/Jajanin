<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenarikanSaldo extends Model
{
    use HasFactory;

    protected $table = 'tabel_penarikan_saldo';
    protected $primaryKey = 'id_penarikan';
    public $timestamps = false; // Custom timestamps handled manually if needed, or use default

    protected $fillable = [
        'id_kantin',
        'jumlah_penarikan',
        'biaya_layanan',
        'saldo_diterima',
        'status',
        'tanggal_pengajuan',
        'tanggal_disetujui',
        'bukti_transfer',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_disetujui' => 'datetime',
    ];

    public function kantin()
    {
        return $this->belongsTo(Kantin::class, 'id_kantin', 'id_kantin');
    }
}