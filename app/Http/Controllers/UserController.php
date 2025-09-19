<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Page Blade qui monte le composant Vue pour afficher le profil public

    // API publique qui retourne des champs sûrs de l'utilisateur
    public function apiShow($id)
    {
        $user = User::select('id','name','prenom','email','bio','phone','created_at')
                    ->findOrFail($id);

        return response()->json($user, 200);
    }

        public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validation simple (tu peux ajouter plus de règles si tu veux)
        $request->validate([
            'name'   => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'bio'    => 'nullable|string',
            'phone'  => 'nullable|string|max:20',
            'email'  => 'required|email|unique:users,email,'.$id,
        ]);

        // Mise à jour
        $user->update($request->only(['name','prenom','bio','phone','email']));

        return response()->json([
            'message' => 'Profil mis à jour avec succès',
            'user' => $user
        ], 200);
    }

}
