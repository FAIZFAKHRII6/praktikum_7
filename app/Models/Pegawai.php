<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel mencari tabel 'pegawais' (sesuai SQL tadi)
    protected $table = 'pegawais';

    protected $fillable = [
        'nama', 'email', 'no_hp', 'alamat', 'jenis_kelamin', 
        'tanggal_lahir', 'jabatan', 'tanggal_masuk', 'gaji', 
        'foto_ktp', 'foto'
    ];
}