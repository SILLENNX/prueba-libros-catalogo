<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validar que el frontend envíe los datos obligatorios
        $request->validate([
            'username' => 'required',
            'passwd' => 'required'
        ]);

        // 2. Buscar al usuario en phpMyAdmin por su campo 'username'
        $user = User::where('username', $request->username)->first();

        // 3. Si el usuario no existe o la contraseña no coincide con el Hash, denegar acceso
        if (!$user || !Hash::check($request->passwd, $user->passwd)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        // 4. Si todo está bien, generar el Token de acceso con Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Responder al frontend con el token de seguridad y los datos del usuario
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 200);
    }
}
