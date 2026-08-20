<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AdminSettingsController extends Controller
{
    /**
     * Afficher la page des paramètres du compte admin
     */
    public function index()
    {
        $user = Auth::user();
        return view('admin.settings', compact('user'));
    }

    /**
     * Mettre à jour l'adresse email
     */
    public function updateEmail(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email'            => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['required', 'string'],
        ], [
            'email.required'            => 'L\'adresse email est obligatoire.',
            'email.email'               => 'L\'adresse email n\'est pas valide.',
            'email.unique'              => 'Cette adresse email est déjà utilisée.',
            'current_password.required' => 'Veuillez saisir votre mot de passe actuel pour confirmer.',
        ]);

        // Vérifier le mot de passe actuel
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Mot de passe incorrect.',
            ]);
        }

        $user->update(['email' => $request->email]);

        return redirect()->route('admin.settings')->with('success_email', 'Adresse email mise à jour avec succès.');
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password'  => ['required', 'string'],
            'password'          => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required' => 'Veuillez saisir votre mot de passe actuel.',
            'password.required'         => 'Le nouveau mot de passe est obligatoire.',
            'password.confirmed'        => 'Les mots de passe ne correspondent pas.',
            'password.min'              => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        // Vérifier le mot de passe actuel
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Mot de passe actuel incorrect.',
            ]);
        }

        $user->update(['password' => $request->password]);

        return redirect()->route('admin.settings')->with('success_password', 'Mot de passe modifié avec succès.');
    }
}
