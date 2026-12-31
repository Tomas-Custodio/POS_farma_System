<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Registar novo utilizador (operador / gerente)

    public function register(Request $request)
    {
        $dados = $request->validate([

            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed', // exige campo password_confirmation
        ]);

        $user = User::create([
            'name'     => $dados['name'],
            'email'    => $dados['email'],
            'password' => Hash::make($dados['password']),
        ]);

        $token = $user->createToken('pos_token')->plainTextToken;

        return response()->json([
            'message' => 'Utilizador registado com sucesso!',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    // 2. Login (entra no sistema e devolve o Token + dados do User)

    public function login(Request $request) {

        $dados = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $dados['email'])->first();

        if (!$user || !Hash::check($dados['password'], $user->password)) {
            return response()->json([
                'message' => 'Email ou palavra-passe incorretos.'
            ], 401);
        }

        // Cria o token para o React guardar no localStorage
        $token = $user->createToken('pos_token')->plainTextToken;

        return response()->json([
            
            'message' => 'Login efetuado com sucesso!',
            'user'    => $user,
            'token'   => $token,
        ]);
    }

    // 3. Perfil do utilizador logado (para a tua página de Perfil no React)
    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }

    // 4. Logout (apaga o token atual)
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sessão encerrada com sucesso!'
        ]);
    }
}
