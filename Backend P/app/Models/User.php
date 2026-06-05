<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens; // Esto nos permite generar tokens para las APIs

    protected $table = 'users';
    public $timestamps = false; // Como no pusimos $table->timestamps() en la migración

    protected $fillable = [
        'fullname',
        'username',
        'passwd',
        'state',
    ];

    protected $hidden = [
        'passwd', // Oculta la contraseña cuando la API devuelva los datos del usuario
    ];

    // Le aclaramos a Laravel que nuestra contraseña se llama 'passwd' y no 'password'
    public function getAuthPassword()
    {
        return $this->passwd;
    }
}
