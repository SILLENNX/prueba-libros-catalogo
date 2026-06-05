<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genere;

class GenereController extends Controller
{
    public function index()
    {
        // Trae todos los géneros de la base de datos
        $generes = Genere::all();

        return response()->json($generes, 200);
    }
}
