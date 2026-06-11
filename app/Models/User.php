<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 1. Memaksa Laravel menggunakan nama tabel tunggal di database
    protected $table = 'user';

    // 2. Memberitahu nama Primary Key asli agar tidak memicu error 'id is null'
    protected $primaryKey = 'id_user'; 

    // 3. MATIKAN TIMESTAMPS (Karena tabelmu tidak punya kolom created_at & updated_at)
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}