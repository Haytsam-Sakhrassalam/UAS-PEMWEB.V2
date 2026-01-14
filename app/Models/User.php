<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'users';

    public $timestamps = false; // karena tabel cuma punya created_at

    protected $fillable = [
        'email',
        'hashed_password',
        'reset_token',
        'created_at',
    ];

    protected $hidden = [
        'hashed_password',
        'reset_token',
    ];

    // Penting: Laravel auth akan ambil password dari field ini
    public function getAuthPasswordName(): string
    {
        return 'hashed_password';
    }
}
