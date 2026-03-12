<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanSistem extends Model
{
    protected $table = 'tabel_pengaturan_sistem';
    protected $primaryKey = 'id_pengaturan';

    protected $fillable = [
        'nama_pengaturan',
        'nilai_pengaturan',
    ];
}
