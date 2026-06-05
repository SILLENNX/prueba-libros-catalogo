<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genere extends Model
{
    protected $table = 'generes';
    public $timestamps = false;
    protected $fillable = ['name'];
}
