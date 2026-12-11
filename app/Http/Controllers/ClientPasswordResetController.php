<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class ClientPasswordResetController extends Controller
{
    // Afficher le formulaire de demande
    public function formulaireEmail()
    {
        return view('auth.client.password-email');
    }

    // Envoyer le lien de réinitialisation
    public function envoyerLien(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::broker('clients')->sendResetLink([
            'email' => $request->email,
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Un lien de réinitialisation a été envoyé à votre adresse email.'
            );
        }

        return back()->with(
            'error',
            'Impossible de trouver un compte correspondant à cette adresse email.'
        );
    }

    // Afficher le formulaire du nouveau mot de passe
    public function formulaireReset(Request $request, $token)
    {
        return view('auth.client.password-reset', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Enregistrer le nouveau mot de passe
    public function reinitialiser(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::broker('clients')->reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($dossier, $password) {

                $dossier->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($dossier));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('LoginClient')
                ->with(
                    'success',
                    'Votre code d’accès a été réinitialisé. Vous pouvez maintenant vous connecter.'
                );
        }

        return back()->with(
            'error',
            'Le lien de réinitialisation est invalide ou a expiré.'
        );
    }
}
