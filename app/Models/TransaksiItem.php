<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiItem extends Model
{
    use HasFactory;

    protected $fillable = ['transaksi_id', 'buku_id', 'judul', 'jumlah', 'harga', 'total'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
