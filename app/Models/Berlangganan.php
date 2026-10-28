<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berlangganan extends Model
{
    protected $table = 'berlangganan';

    protected $primaryKey = 'id_berlangganan';

    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan',
        'id_paket',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function paket()
    {
        return $this->belongsTo(
            PaketLayanan::class,
            'id_paket',
            'id_paket'
        );
    }

    public function invoice()
    {
        return $this->hasMany(
            Invoice::class,
            'id_berlangganan',
            'id_berlangganan'
        );
    }
}
