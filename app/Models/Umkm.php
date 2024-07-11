<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'umkm';

    protected $fillable = ['id','nama','modal','pemilik','alamat','website','email','rating','kabkota_id','kategori_umum_id','pembina_id'];
}
