<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'tabel_jurusan';
    protected $primaryKey = 'id_jurusan';

    protected $fillable = [
        'nama_jurusan',
    ];

    public function pengguna()
    {
        return $this->hasMany(Pengguna::class, 'id_jurusan', 'id_jurusan');
    }
}
