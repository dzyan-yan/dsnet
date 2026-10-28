<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PaketLayanan;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'no_pelanggan',
        'nama',
        'alamat',
        'no_hp',
        'email',
        'tanggal_pemasangan',
        'status',
        'id_paket',
        'password',
        'password_changed',
    ];

    protected $casts = [
        'tanggal_pemasangan' => 'date',
        'password_changed' => 'boolean',
    ];


    public function invoice()
    {
        return $this->hasMany(
            Invoice::class,
            'id_pelanggan',
            'id'
        );
    }

    public function bandwidth()
    {
        return $this->hasMany(
            Bandwidth::class,
            'id_pelanggan',
            'id'
        );
    }
    public function paket()
    {
        return $this->belongsTo(
            PaketLayanan::class,
            'id_paket',
            'id_paket'
        );
    }
}
