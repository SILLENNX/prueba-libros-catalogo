<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    public $timestamps = false;
    protected $fillable = ['name', 'summary', 'price', 'state', 'image', 'gen_id', 'usr_id'];

    // Relación: Un libro pertenece a un Género
    public function genere()
    {
        return $this->belongsTo(Genere::class, 'gen_id');
    }
}
