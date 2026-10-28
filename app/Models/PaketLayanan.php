<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketLayanan extends Model
{
    protected $table = 'paket_layanan';

    protected $primaryKey = 'id_paket';

    public $timestamps = false;

    protected $fillable = [
        'nama_paket',
        'kecepatan',
        'harga',
        'deskripsi',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->hasMany(
            Pelanggan::class,
            'id_paket',
            'id_paket'
        );
    }

    public function berlangganan()
    {
        return $this->hasMany(
            Berlangganan::class,
            'id_paket',
            'id_paket'
        );
    }
}
