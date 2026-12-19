<?php

namespace App\Http\Controllers;

use App\Imports\InvitationsImport;
use App\Mail\QuizInvitationMail;
use App\Models\Quiz;
use App\Models\QuizInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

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
    // ÉTAPE 1 : analyse du fichier → aperçu (aucun envoi)
    // ──────────────────────────────────────────────
    public function importExcel(Request $request, Quiz $quiz): RedirectResponse{
        $this->authorizeOwner($quiz);

        $request->validate([
           'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'], // 5 Mo max
        ]);

        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        try {
            $emails = InvitationsImport::extract($request->file('file'));
        } 
        catch (\Throwable $e) {
            report($e);

            $message = "Impossible de lire ce fichier. Vérifiez qu'il n'est pas corrompu ou protégé par mot de passe.";

            if (config('app.debug')) {
                $message .= ' [Détail : ' . $e->getMessage() . ']';
            }

            return back()->with('error', $message);
        }

        if (empty($emails)) {
            return back()->with('error', 'Aucune adresse email trouvée dans le fichier.');
        }

        // On garde la liste 30 minutes en cache pour l'aperçu
        $token = Str::random(40);
        Cache::put($this->cacheKey($quiz, $token), $emails, now()->addMinutes(30));

        return redirect()->route('quizzes.invitations.preview', [$quiz, $token]);
    }

    // ──────────────────────────────────────────────
    // Page d'aperçu des emails détectés
    // ──────────────────────────────────────────────
    public function preview(Quiz $quiz, string $token): View|RedirectResponse
    {
        $this->authorizeOwner($quiz);

        $emails = Cache::get($this->cacheKey($quiz, $token));

        if (! is_array($emails) || empty($emails)) {
            return redirect()
                ->route('quizzes.invitations', $quiz)
                ->with('error', "L'aperçu a expiré. Veuillez réimporter votre fichier.");
        }

        $existing = $this->existingEmails($quiz);

        $rows = array_map(fn (string $email) => [
            'email'  => $email,
            'exists' => isset($existing[$email]),
        ], $emails);

        $newCount      = count(array_filter($rows, fn ($r) => ! $r['exists']));
        $existingCount = count($rows) - $newCount;

        return view('quizzes.invitations-preview', compact('quiz', 'token', 'rows', 'newCount', 'existingCount'));
    }

    // ──────────────────────────────────────────────
    // ÉTAPE 2 : confirmation → envoi des invitations
    // ──────────────────────────────────────────────
    public function confirm(Request $request, Quiz $quiz, string $token): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        $key    = $this->cacheKey($quiz, $token);
        $cached = Cache::get($key);

        if (! is_array($cached) || empty($cached)) {
            return redirect()
                ->route('quizzes.invitations', $quiz)
                ->with('error', "L'aperçu a expiré. Veuillez réimporter votre fichier.");
        }

        $request->validate([
            'selected' => ['nullable', 'string'],
        ]);

        // Emails cochés (un par ligne) — on ne garde que ceux qui étaient dans l'aperçu
        $selected = preg_split('/\R/', (string) $request->input('selected'), -1, PREG_SPLIT_NO_EMPTY);
        $selected = array_map(fn ($e) => strtolower(trim($e)), $selected);
        $emails   = array_values(array_intersect($cached, $selected));

        if (empty($emails)) {
            return back()->with('error', 'Aucun email sélectionné.');
        }

        @set_time_limit(300);

        [$sent, $skipped] = $this->sendInvitation($quiz, $emails);

        Cache::forget($key);

        $message = "{$sent} invitation(s) envoyée(s).";
        if ($skipped > 0) {
            $message .= " {$skipped} adresse(s) ignorée(s) (déjà invitées).";
        }

        return redirect()
            ->route('quizzes.invitations', $quiz)
            ->with('success', $message);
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

        $existing = $this->existingEmails($quiz);

        foreach ($emails as $email) {
            if (isset($existing[$email])) {
                $skipped++;
                continue;
            }

            $invitation = QuizInvitation::create([
                'quiz_id' => $quiz->id,
                'email'   => $email,
                'token'   => Str::random(64),
            ]);

            $existing[$email] = true;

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
    // Emails déjà invités pour ce quiz (clé = email)
    // ──────────────────────────────────────────────
    private function existingEmails(Quiz $quiz): array
    {
        return QuizInvitation::where('quiz_id', $quiz->id)
            ->pluck('email')
            ->map(fn ($e) => strtolower($e))
            ->flip()
            ->all();
    }

    // ──────────────────────────────────────────────
    // Clé de cache liée à l'utilisateur, au quiz et au token
    // ──────────────────────────────────────────────
    private function cacheKey(Quiz $quiz, string $token): string
    {
        return 'invitation_import:' . auth()->id() . ':' . $quiz->id . ':' . $token;
    }

    // ──────────────────────────────────────────────
    // Vérification propriétaire
    // ──────────────────────────────────────────────
    private function authorizeOwner(Quiz $quiz): void  {

        $user = Auth::user();

        // Le créateur a toujours accès
        if ($quiz->user_id === $user->id) {
            return;
        }

        if ($quiz->visibility === 'draft') {
            abort(403, 'Cette évaluation n\'exite plus.');
        }

        if ($quiz->visibility === 'private' && ! $quiz->userIsInvited($user)) {
            abort(403, 'Vous n\'avez pas été invité(e) à cette évaluation.');
        }

        if ($quiz->user_id !== auth()->id()) {
            abort(403, "Vous n'êtes pas le propriétaire de cette évaluation.");
        }
    }
}