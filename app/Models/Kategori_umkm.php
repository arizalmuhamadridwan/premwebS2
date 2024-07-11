<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori_umkm extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'kategori_umkm';

    protected $fillable = ['id','nama'];
}
