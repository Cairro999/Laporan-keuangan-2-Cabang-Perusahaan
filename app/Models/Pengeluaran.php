<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    protected $fillable = [
        'cabang',
        'tanggal',
        'kategori',
        'nominal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    const KATEGORI = [
        'Gaji',
        'Sewa',
        'Internet',
        'Belanja',
        'Dana Darurat',
        'Lainnya',
    ];
}