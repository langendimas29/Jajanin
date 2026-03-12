<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'tabel_pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'id_peran',
        'nama_lengkap',
        'email',
        'kata_sandi',
        'saldo',
        'limit_harian',
        'limit_terakhir_diubah',
        'id_kelas',
        'id_jurusan',
        'foto_profil',
        'terkunci',
        'profil_sudah_diisi',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
            'terkunci' => 'boolean',
            'profil_sudah_diisi' => 'boolean',
            'limit_terakhir_diubah' => 'datetime',
        ];
    }

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    public function peran()
    {
        return $this->belongsTo(Peran::class, 'id_peran', 'id_peran');
    }

    public function kantin()
    {
        return $this->hasOne(Kantin::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna', 'id_pengguna');
    }

    public function riwayatSaldo()
    {
        return $this->hasMany(RiwayatSaldo::class, 'id_pengguna', 'id_pengguna');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_pengguna', 'id_pengguna');
    }

    public function permohonanTopup()
    {
        return $this->hasMany(PermohonanTopup::class, 'id_pengguna', 'id_pengguna');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan', 'id_jurusan');
    }

    public function apakahAdmin(): bool
    {
        return $this->peran->nama_peran === 'Admin';
    }

    public function apakahPetugas(): bool
    {
        return $this->peran->nama_peran === 'Petugas Kantin';
    }

    public function apakahGuru(): bool
    {
        return $this->peran->nama_peran === 'Guru';
    }

    public function apakahPenjual(): bool
    {
        return $this->peran->nama_peran === 'Penjual';
    }

    public function apakahSiswa(): bool
    {
        return $this->peran->nama_peran === 'Siswa';
    }
}
