<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kantin extends Model
{
    protected $table = 'tabel_kantin';
    protected $primaryKey = 'id_kantin';

    protected $fillable = [
        'id_pengguna',
        'nama_kantin',
        'deskripsi',
        'status_buka',
        'tagihan_margin',
        'margin_keuntungan',
    ];

    public function penarikanSaldo()
    {
        return $this->hasMany(PenarikanSaldo::class, 'id_kantin', 'id_kantin');
    }

    protected function casts(): array
    {
        return [
            'status_buka' => 'boolean',
        ];
    }

    public function penjual()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function pengguna()
    {
        return $this->penjual();
    }

    public function menu()
    {
        return $this->hasMany(Menu::class, 'id_kantin', 'id_kantin');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_kantin', 'id_kantin');
    }
}
