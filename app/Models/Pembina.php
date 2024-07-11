<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembina extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'pembina';

    protected $fillable = ['id','nama','gender','tmp_lahir','tgl_lahir','keahlian'];
    
}