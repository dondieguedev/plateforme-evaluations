<?php

namespace App\Http\Controllers;

use App\Mail\QuizCollaboratorMail;
use App\Models\Quiz;
use App\Models\QuizCollaborator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QuizCollaboratorController extends Controller
{
    // ── Page de gestion des surveillants ──────────────────────────
    public function index(Quiz $quiz): View
    {
        $this->authorizeOwner($quiz);

        $collaborators = $quiz->collaborators()
            ->with('user', 'invitedBy')
            ->orderByDesc('created_at')
            ->get();

        return view('quizzes.collaborators', compact('quiz', 'collaborators'));
    }

    // ── Inviter un surveillant par email ──────────────────────────
    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($request->email));

        // Verifier que c'est pas le createur lui-meme
        if ($email === strtolower(auth()->user()->email)) {
            return back()->with('error', 'Vous ne pouvez pas vous inviter vous-meme.');
        }

        // Verifier doublon
        $exists = QuizCollaborator::where('quiz_id', $quiz->id)
            ->where('email', $email)
            ->exists();

        if ($exists) {
            return back()->with('warning', "{$email} est deja surveillant de cette evaluation.");
        }

        $collaborator = QuizCollaborator::create([
            'quiz_id'    => $quiz->id,
            'email'      => $email,
            'token'      => Str::random(64),
            'invited_by' => auth()->id(),
        ]);

        try {
            Mail::to($email)->send(
                new QuizCollaboratorMail($quiz, $collaborator, auth()->user()->name)
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', "Invitation envoyee a {$email}.");
    }

    // ── Renvoyer l'invitation ─────────────────────────────────────
    public function resend(Quiz $quiz, QuizCollaborator $collaborator): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        if ($collaborator->quiz_id !== $quiz->id) abort(403);

        try {
            Mail::to($collaborator->email)->send(
                new QuizCollaboratorMail($quiz, $collaborator, auth()->user()->name)
            );
            return back()->with('success', "Invitation renvoyee a {$collaborator->email}.");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', "Echec de l'envoi.");
        }
    }

    // ── Revoquer un surveillant ───────────────────────────────────
    public function destroy(Quiz $quiz, QuizCollaborator $collaborator): RedirectResponse
    {
        $this->authorizeOwner($quiz);

        if ($collaborator->quiz_id !== $quiz->id) abort(403);

        $collaborator->delete();

        return back()->with('success', 'Acces surveillant supprime.');
    }

    // ── Helper proprietaire ───────────────────────────────────────
    private function authorizeOwner(Quiz $quiz): void
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403, "Vous n'etes pas le proprietaire de cette evaluation.");
        }
    }
}
