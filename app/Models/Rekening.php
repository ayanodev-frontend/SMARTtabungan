<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekening extends Model
{
    protected $table = 'rekening';
    protected $primaryKey = 'id_rekening';
    protected $fillable = ['id_user', 'nomor_rekening', 'nama_bank', 'saldo'];

    public $timestamps = false;

    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function transaksi() {
        return $this->hasMany(Transaksi::class, 'id_rekening', 'id_rekening');
    }
}