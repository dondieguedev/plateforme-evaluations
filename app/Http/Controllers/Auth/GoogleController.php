<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    /**
     * Redirige l'utilisateur vers la page d'authentification Google.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Gère le callback de Google après authentification.
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Authentification Google échouée. Veuillez réessayer.']);
        }

        // Cherche un compte existant par google_id ou par email
        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            // Met à jour le google_id si le compte a été trouvé par email
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        } else {
            // Crée un nouveau compte
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'email_verified_at' => now(), // Google vérifie déjà l'email
                'password'          => null,
            ]);
        }

        Auth::login($user, remember: true);

        request()->session()->regenerate();

        // Lier les invitations apprenants en attente
        $redirectUrl = null;
        \App\Models\QuizInvitation::where('email', $user->email)
            ->whereNull('accepted_at')
            ->each(function ($inv) use (&$redirectUrl) {
                $inv->accept(Auth::user());
                if (session('invitation_token') === $inv->token) {
                    $redirectUrl = route('participant.quizzes.show', $inv->quiz_id);
                }
            });

        // Lier les invitations collaborateurs en attente
        \App\Models\QuizCollaborator::where('email', $user->email)
            ->whereNull('accepted_at')
            ->each(function ($collab) use (&$redirectUrl) {
                $collab->accept(Auth::user());
                if (session('invitation_token') === $collab->token) {
                    $redirectUrl = route('quizzes.participations', $collab->quiz_id);
                }
            });

        // Fallback token en session
        if (!$redirectUrl && session('invitation_token')) {
            $inv = \App\Models\QuizInvitation::where('token', session('invitation_token'))->first();
            if ($inv) {
                $redirectUrl = route('participant.quizzes.show', $inv->quiz_id);
            }
            $col = \App\Models\QuizCollaborator::where('token', session('invitation_token'))->first();
            if ($col) {
                $redirectUrl = route('quizzes.participations', $col->quiz_id);
            }
        }

        request()->session()->forget('invitation_token');
        return redirect($redirectUrl ?? route('dashboard'));
    }
}
