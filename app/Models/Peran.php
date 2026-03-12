<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peran extends Model
{
    protected $table = 'tabel_peran';
    protected $primaryKey = 'id_peran';
    protected $fillable = ['nama_peran'];

    public function pengguna()
    {
        return $this->hasMany(Pengguna::class, 'id_peran', 'id_peran');
    }
}
