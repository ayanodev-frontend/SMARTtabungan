<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TargetImpian extends Model
{
    protected $table = 'target_impian';
    protected $primaryKey = 'id_target';
    protected $fillable = ['id_user', 'nama_target', 'nominal_target', 'nominal_terkumpul', 'deadline', 'status'];

    public $timestamps = false;

    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}