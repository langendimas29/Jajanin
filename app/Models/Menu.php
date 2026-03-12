<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'tabel_menu';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'id_kantin',
        'id_kategori',
        'nama_menu',
        'deskripsi',
        'harga',
        'margin_keuntungan',
        'foto_menu',
        'status_tersedia',
        'jenis_menu',
    ];

    protected function casts(): array
    {
        return [
            'status_tersedia' => 'boolean',
        ];
    }

    public function kantin()
    {
        return $this->belongsTo(Kantin::class, 'id_kantin', 'id_kantin');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_menu', 'id_menu');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_menu', 'id_menu');
    }

    public function fotoMenu()
    {
        return $this->hasMany(FotoMenu::class, 'id_menu', 'id_menu')->orderBy('urutan');
    }
}
