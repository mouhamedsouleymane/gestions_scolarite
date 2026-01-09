<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Affiche le formulaire d'édition du profil utilisateur
     *
     * @param Request $request La requête contenant les données utilisateur
     * @return View
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Met à jour les informations du profil utilisateur
     *
     * @param ProfileUpdateRequest $request Les données validées du formulaire
     * @return RedirectResponse
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Remplit le modèle utilisateur avec les données validées
        $request->user()->fill($request->validated());

        // Si l'email a été modifié, réinitialise la vérification email
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Sauvegarde les modifications
        $request->user()->save();

        // Redirection avec message de succès
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Supprime le compte utilisateur
     *
     * @param Request $request La requête contenant le mot de passe de confirmation
     * @return RedirectResponse
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Validation du mot de passe actuel pour confirmer la suppression
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Déconnexion de l'utilisateur
        Auth::logout();

        // Suppression du compte utilisateur
        $user->delete();

        // Invalidation de la session pour sécurité
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirection vers la page d'accueil
        return Redirect::to('/');
    }
}
