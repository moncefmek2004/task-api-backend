<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // POST /api/register
     public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',     
            'email'    => 'required|email|unique:users', 
            'password' => 'required|min:8|confirmed',     
        ]);

        
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']), 
        ]);

        
        $token = $user->createToken('auth_token')->plainTextToken;
        
        return response()->json([        
            'user'         => $user,     
            'access_token' => $token,     
            'token_type'   => 'Bearer',   
        ], 201);                          
    }

    // POST /api/login
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // attempt() vérifie email + password et connecte l'user si correct
        if (!Auth::attempt($request->only('email', 'password'))) {
            // Si échec : on lève une exception qui renvoie automatiquement une erreur 422
            throw ValidationException::withMessages([
                'email' => ['Les identifiants sont incorrects.'],
            ]);
        }

        $user = Auth::user(); // Récupère l'utilisateur maintenant authentifié

        // Supprime tous les anciens tokens de cet user (bonne pratique : un seul token actif)
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user'         => $user,
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ]);
    }

    // POST /api/logout  (protégé par auth:sanctum)
    public function logout(Request $request): JsonResponse
    {
        // currentAccessToken() retourne le token utilisé dans cette requête
        $request->user()->currentAccessToken()->delete(); // On le supprime de la BDD (révocation)

        return response()->json(['message' => 'Déconnexion réussie.']);
    }

}
