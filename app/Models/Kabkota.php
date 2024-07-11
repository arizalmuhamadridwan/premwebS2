<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kabkota extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'kabkota';

    protected $fillable = ['id','nama','latitude','longitude','provinsi_id'];
    
}
