<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier'; // ← Tambahkan ini!
    protected $primaryKey = 'id_supplier';
    public $timestamps = true;

    protected $fillable = ['nama_supplier', 'alamat', 'kontak'];
}