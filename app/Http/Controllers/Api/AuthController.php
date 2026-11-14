<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validar los datos de entrada
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Buscar al usuario por su correo electrónico
        $user = User::where('email', $request->email)->first();

        // 3. Verificar si el usuario existe y si la contraseña es correcta
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        // 4. Crear un token de acceso con Sanctum (puedes asignarle un nombre descriptivo como 'PostmanToken')
        $token = $user->createToken('PostmanToken')->plainTextToken;

        // 5. Retornar la respuesta en formato JSON con el token y los roles del usuario
        return response()->json([
            'message' => '¡Autenticación exitosa en Pimos!',
            'token' => $token,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames() // Útil para verificar qué rol tiene asignado
            ]
        ], 200);
    }
}