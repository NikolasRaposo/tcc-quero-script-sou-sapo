<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nick',
        'bio',
        'email',
        'profile_photo_path',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function tweets() {
        return $this->hasMany(Tweet::class);
    }

    public function likes(){
        return $this->hasMany(Like::class);
    }

    public function respostas() {
        return $this->hasMany(Resposta::class);
    }

    public function artes() {
        return $this->hasMany(Arte::class);
    }
}
