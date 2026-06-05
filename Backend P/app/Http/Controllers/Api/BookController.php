<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Endpoint: Listar libros activos (y filtrar opcionalmente por género)
     */
    public function index(Request $request)
    {
        // Iniciamos la consulta cargando la relación 'genere' para tener el nombre de la categoría
        $query = Book::with('genere')->where('state', 'ACT');

        // Si el frontend envía un parámetro en la URL como ?gen_id=2, filtramos de inmediato
        if ($request->has('gen_id') && $request->gen_id != '') {
            $query->where('gen_id', $request->gen_id);
        }

        return response()->json($query->get(), 200);
    }

    /**
     * Endpoint: Ver el detalle de un solo libro por su ID
     */
    public function show($id)
    {
        $book = Book::with('genere')->find($id);

        if (!$book) {
            return response()->json(['message' => 'Libro no encontrado o inexistente'], 404);
        }

        return response()->json($book, 200);
    }

    /**
     * Endpoint: Actualizar la información del libro (Formulario de edición)
     */
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        // Validaciones estrictas antes de guardar en la base de datos
        $request->validate([
            'name' => 'required|string|max:150',
            'summary' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'gen_id' => 'required|exists:generes,id' // Valida que el género exista en phpMyAdmin
        ]);

        // Actualizamos los campos con la información limpia del request
        $book->update($request->all());

        return response()->json([
            'message' => 'Libro modificado exitosamente',
            'book' => $book
        ], 200);
    }
}
