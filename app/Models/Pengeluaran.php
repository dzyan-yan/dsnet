<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    protected $primaryKey = 'id_pengeluaran';

    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'bulan',
        'tahun',
        'kategori',
        'keterangan',
        'nominal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'bulan' => 'integer',
        'tahun' => 'integer',
        'nominal' => 'decimal:2',
    ];
}
