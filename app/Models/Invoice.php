<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoice';

    protected $primaryKey = 'id_invoice';

    public $timestamps = false;

    protected $fillable = [
        'id_berlangganan',
        'tanggal_invoice',
        'jatuh_tempo',
        'bulan_tagihan',
        'tahun_tagihan',
        'jumlah_tagihan',
        'status',
        'tanggal_bayar',
        'metode_bayar',
        'id_pelanggan',
    ];

    protected $casts = [
        'tanggal_invoice' => 'date',
        'jatuh_tempo' => 'date',
        'tanggal_bayar' => 'date',
        'jumlah_tagihan' => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(
            Pelanggan::class,
            'id_pelanggan',
            'id'
        );
    }


    public function berlangganan()
    {
        return $this->belongsTo(
            Berlangganan::class,
            'id_berlangganan',
            'id_berlangganan'
        );
    }
}
