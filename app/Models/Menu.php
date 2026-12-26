<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'cabang',
        'nama',
        'foto',
        'harga',
        'deskripsi',
        'status',
        'unggulan',
    ];
}