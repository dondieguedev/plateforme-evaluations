<?php

namespace App\Http\Controllers;

use App\Imports\InvitationsImport;
use App\Mail\QuizInvitationMail;
use App\Models\Quiz;
use App\Models\QuizInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class QuizInvitationController extends Controller
{
    // ──────────────────────────────────────────────
    // Page de gestion des invitations d'un quiz
    // ──────────────────────────────────────────────
    public function index(Quiz $quiz): View
    {
        $this->authorizeOwner($quiz);

        $invitations = $quiz->invitations()
            ->orderByDesc('created_at')
            ->get();

        return view('quizzes.invitations', compact('quiz', 'invitations'));
    }

    // ──────────────────────────────────────────────
    // Invitation par un seul email
    // ──────────────────────────────────────────────
    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($request->email));

        [$sent, $skipped] = $this->sendInvitation($quiz, [$email]);

        if ($skipped > 0) {
            return back()->with('warning', "L'adresse {$email} a déjà été invitée.");
        }

        return back()->with('success', "Invitation envoyée à {$email}.");
    }

    // ──────────────────────────────────────────────
    // Import Excel / CSV
    // ──────────────────────────────────────────────
    public function importExcel(Request $request, Quiz $quiz): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'], // 5 Mo max
        ]);

        $import = new InvitationsImport();
        Excel::import($import, $request->file('file'));

        $emails = $import->getEmails();

        if (empty($emails)) {
            return back()->with('error', 'Aucun email valide trouvé dans le fichier. Vérifiez que votre fichier contient une colonne "email".');
        }

        [$sent, $skipped] = $this->sendInvitation($quiz, $emails);

        $message = "{$sent} invitation(s) envoyée(s).";
        if ($skipped > 0) {
            $message .= " {$skipped} adresse(s) ignorée(s) (déjà invitées).";
        }

        return back()->with('success', $message);
    }

    // ──────────────────────────────────────────────
    // Supprimer une invitation
    // ──────────────────────────────────────────────
    public function destroy(Quiz $quiz, QuizInvitation $invitation): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        if ($invitation->quiz_id !== $quiz->id) {
            abort(403);
        }

        $invitation->delete();

        return back()->with('success', 'Invitation supprimée.');
    }

    // ──────────────────────────────────────────────
    // Renvoyer une invitation
    // ──────────────────────────────────────────────
    public function resend(Quiz $quiz, QuizInvitation $invitation): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        if ($invitation->quiz_id !== $quiz->id) {
            abort(403);
        }

        Mail::to($invitation->email)->send(new QuizInvitationMail($quiz, $invitation));

        return back()->with('success', "Invitation renvoyée à {$invitation->email}.");
    }

    // ──────────────────────────────────────────────
    // Méthode privée : crée + envoie les invitations
    // Retourne [nbEnvoyées, nbIgnorées]
    // ──────────────────────────────────────────────
    private function sendInvitation(Quiz $quiz, array $emails): array
    {
        $sent    = 0;
        $skipped = 0;

        foreach ($emails as $email) {
            // Vérifie si l'invitation existe déjà
            $exists = QuizInvitation::where('quiz_id', $quiz->id)
                ->where('email', $email)
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $invitation = QuizInvitation::create([
                'quiz_id' => $quiz->id,
                'email'   => $email,
                'token'   => Str::random(64),
            ]);

            // Envoi de l'email
            try {
                Mail::to($email)->send(new QuizInvitationMail($quiz, $invitation));
            } catch (\Throwable $e) {
                // On garde l'invitation même si l'email échoue
                report($e);
            }

            $sent++;
        }

        return [$sent, $skipped];
    }

    // ──────────────────────────────────────────────
    // Vérification propriétaire
    // ──────────────────────────────────────────────
    private function authorizeOwner(Quiz $quiz): void
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403, 'Vous n\'êtes pas le propriétaire de cette évaluation.');
        }
    }
}
