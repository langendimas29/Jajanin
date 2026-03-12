<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'tabel_kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
    ];

    public function pengguna()
    {
        return $this->hasMany(Pengguna::class, 'id_kelas', 'id_kelas');
    }
}
