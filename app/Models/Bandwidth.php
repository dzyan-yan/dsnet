<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bandwidth extends Model
{
    protected $table = 'bandwidth';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan',
        'tanggal',
        'download',
        'upload',
        'total',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'download' => 'integer',
        'upload' => 'integer',
        'total' => 'integer',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(
            Pelanggan::class,
            'id_pelanggan',
            'id'
        );
    }
}
