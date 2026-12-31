<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use App\Support\Perimetre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $donnees = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'appareil' => ['required', 'string', 'max:120'],
        ]);

        $utilisateur = User::where('email', $donnees['email'])->first();
        if ($utilisateur === null || ! Hash::check($donnees['password'], $utilisateur->password)) {
            return response()->json(['message' => 'Identifiants incorrects.'], 401);
        }

        return response()->json([
            'token' => ApiToken::creer($utilisateur, $donnees['appareil']),
            'expire_dans_jours' => ApiToken::DUREE_JOURS,
            'utilisateur' => $this->profil($utilisateur),
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($this->profil($request->user()));
    }

    public function logout(Request $request)
    {
        $request->attributes->get('jeton_api')->update(['expire_le' => now()]);

        return response()->noContent();
    }

    private function profil(User $utilisateur): array
    {
        $perimetre = Perimetre::pour($utilisateur);

        return [
            'id' => $utilisateur->id,
            'nom' => $utilisateur->name,
            'email' => $utilisateur->email,
            'roles' => $utilisateur->roles->pluck('name'),
            'super_admin' => $utilisateur->isSuperAdmin(),
            'permissions' => $utilisateur->permissionNames(),
            'profil' => $perimetre->profil(),
            'perimetre' => $perimetre->description(),
        ];
    }
}
