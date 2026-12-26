<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TargetOmzet extends Model
{
    protected $table = 'target_omzet';

    protected $fillable = [
        'cabang',
        'bulan',
        'tahun',
        'target',
    ];
}