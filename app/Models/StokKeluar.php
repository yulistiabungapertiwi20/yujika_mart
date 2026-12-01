<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokKeluar extends Model
{
    protected $table = 'stok_keluars';

    protected $fillable = [
        'produk_id',
        'user_id',
        'nomor_pengeluaran',
        'jumlah',
        'alasan',
        'tanggal_keluar',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_keluar' => 'date',
            'jumlah' => 'integer',
        ];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
