<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoMenu extends Model
{
    protected $table = 'tabel_foto_menu';
    protected $primaryKey = 'id_foto';

    protected $fillable = [
        'id_menu',
        'path_foto',
        'urutan',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
}
