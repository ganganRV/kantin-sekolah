<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan'; // ← Tambahkan ini!
    protected $primaryKey = 'id_karyawan';
    public $timestamps = true;

    protected $fillable = ['nama', 'jabatan', 'kontak'];
}