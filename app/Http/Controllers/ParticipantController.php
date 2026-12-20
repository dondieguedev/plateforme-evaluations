<?php

namespace App\Http\Controllers;

use App\Models\Participation;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ParticipantController extends Controller{
    /**
     * Afficher la liste des quizzes disponibles
     */
    public function index() {
        $user   = Auth::user();
        $quizzes = Quiz::with(['user', 'questions'])
            ->accessibleBy($user)
            ->latest()
            ->paginate(12);

        $userParticipations = Participation::where('user_id', Auth::id())
            ->whereIn('status', ['completed', 'graded'])
            ->pluck('quiz_id')
            ->toArray();

        return view('participant.quizzes.index', compact('quizzes', 'userParticipations'));
    }

    public function show(Quiz $quiz) {
        // Vérifier l'accès au quiz (public ou invité pour privé)
        $this->checkAccess($quiz);

        // Récupérer la participation de l'utilisateur (peut être null)
        $participation = $quiz->getUserParticipation(Auth::id());

        // Vérifier que la participation existe avant toute action
        if ($participation) {

            // Vérifier si le quiz doit être auto-complété
            if ($participation->shouldAutoComplete()) {
                $participation->autoComplete();
                $participation->save();

                return redirect()
                    ->route('quiz.results', [
                        'quiz' => $quiz,
                        'participation' => $participation,
                    ])
                    ->with(
                        'info',
                        'Le temps est écoulé. Votre quiz a été soumis automatiquement.'
                    );
            }
        }

        // Affichage normal (quiz pas encore commencé ou en cours)
        return view('participant.quizzes.show', compact('quiz', 'participation'));
    }

    /**
     * Commencer un quiz
     */
    public function start(Quiz $quiz)
    {
        // Vérifier l'accès (visibilité / invitation)
        $this->checkAccess($quiz);

        // Brouillon interdit
        if ($quiz->visibility === 'draft') {
            abort(403, 'Cette évaluation n\'est pas encore disponible.');
        }

        // Verrou ou fenetre temporelle
        $blockReason = $quiz->accessBlockReason();
        if ($blockReason) {
            return redirect()
                ->route('participant.quizzes.show', $quiz)
                ->with('error', $blockReason);
        }

        // Vérifier si l'utilisateur a déjà une participation en cours
        $existingParticipation = $quiz->getUserParticipation(Auth::id());

        if ($existingParticipation) {
            // Si la participation est bloquee mais une reprise est autorisee,
            // chercher la nouvelle tentative deja creee
            if ($existingParticipation->cheating_detected) {
                $newAttempt = \App\Models\Participation::where('quiz_id', $quiz->id)
                    ->where('user_id', Auth::id())
                    ->where('repass_authorized', true)
                    ->where('status', 'in_progress')
                    ->whereNull('started_at')
                    ->latest()
                    ->first();

                if ($newAttempt) {
                    // Demarrer la nouvelle tentative
                    $newAttempt->update(['started_at' => Carbon::now()]);
                    return redirect()->route('participant.quizzes.take', [
                        'quiz'          => $quiz,
                        'participation' => $newAttempt,
                    ]);
                }
                // Pas de reprise autorisee : rediriger vers le resultat
                return redirect()->route('participant.quizzes.result', [
                    'quiz'          => $quiz,
                    'participation' => $existingParticipation,
                ])->with('error', 'Votre copie a ete bloquee. Contactez votre evaluateur.');
            }

            // Rediriger vers la participation existante en cours
            return redirect()->route('participant.quizzes.take', [
                'quiz'          => $quiz,
                'participation' => $existingParticipation,
            ]);
        }

        // Vérifier le nombre max de tentatives
        if ($quiz->max_attempts !== null) {
            $attemptsDone = \App\Models\Participation::where('quiz_id', $quiz->id)
                ->where('user_id', Auth::id())
                ->count();
            if ($attemptsDone >= $quiz->max_attempts) {
                return redirect()
                    ->route('participant.quizzes.show', $quiz)
                    ->with('error', 'Vous avez atteint le nombre maximum de tentatives autorisees ('.$quiz->max_attempts.').');
            }
        }

        // Créer une nouvelle participation
        $participation = Participation::create([
            'quiz_id' => $quiz->id,
            'user_id' => Auth::id(),
            'started_at' => Carbon::now(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('participant.quizzes.take', [
            'quiz' => $quiz,
            'participation' => $participation
        ]);
    }

    /**
     * Afficher le quiz avec les questions
     */
    public function take(Quiz $quiz, Participation $participation)
    {
        // Vérifier les autorisations
        if ($participation->user_id !== Auth::id() || $participation->quiz_id !== $quiz->id) {
            abort(403);
        }

        // Vérifier si le quiz est encore en cours
        if ($participation->status !== 'in_progress') {
            return redirect()->route('participant.quizzes.show', $quiz)
                ->with('error', 'Ce quiz a déjà été terminé.');
        }

        // Calculer le temps restant
        $startTime = $participation->started_at;
        $duration = $quiz->duration; // en minutes
        $endTime = $startTime->copy()->addMinutes($duration);
        $now = Carbon::now();
        
        $remainingSeconds = $now->greaterThan($endTime) ? 0 : $now->diffInSeconds($endTime);

        // Récupérer les questions avec l'ordre aléatoire fixé pour cette tentative
        $allQuestions = $quiz->questions()->with('answers', function ($query) use ($participation) {
            $query->where('participation_id', $participation->id);
        })->get();

        if ($quiz->randomize_questions) {
            if ($participation->question_order) {
                // Ordre déjà fixé pour cette tentative — on l'applique
                $order = $participation->question_order;
                $questions = $allQuestions
                    ->filter(fn($q) => in_array($q->id, $order))
                    ->sortBy(fn($q) => array_search($q->id, $order))
                    ->values();
            } else {
                // Nouvelle tentative : mélanger et éventuellement tronquer
                $shuffled = $allQuestions->shuffle();
                $limit = $quiz->questions_per_attempt;
                if ($limit && $limit < $shuffled->count()) {
                    $shuffled = $shuffled->take($limit)->values();
                }
                $questions = $shuffled->values();
                $participation->update(['question_order' => $questions->pluck('id')->toArray()]);
            }
        } else {
            // Ordre fixe — on applique éventuellement la limite
            $limit = $quiz->questions_per_attempt;
            $questions = ($limit && $limit < $allQuestions->count())
                ? $allQuestions->take($limit)->values()
                : $allQuestions;
        }

        return view('participant.quizzes.take', compact('quiz', 'participation', 'questions', 'remainingSeconds'));
    }

    /**
     * Soumettre les réponses
     */
    public function submit(Request $request, Quiz $quiz, Participation $participation){
            // Vérifier les autorisations
            if ($participation->user_id !== Auth::id() || $participation->quiz_id !== $quiz->id) {
                    abort(403);
                }

                if ($participation->shouldAutoComplete()) {
                $participation->autoComplete();
                $participation->save();
                
                return redirect()->route('quiz.results', ['quiz' => $quiz, 'participation' => $participation])
                    ->with('info', 'Le temps est écoulé. Votre quiz a été soumis automatiquement.');
            }

        // Vérifier si le quiz est encore en cours
        if ($participation->status !== 'in_progress') {
            return response()->json([
                'success' => false,
                'message' => 'Ce quiz a déjà été terminé.'
            ], 400);
        }

        // Vérifier si le temps est écoulé
        $startTime = $participation->started_at;
        $duration = $quiz->duration;
        $endTime = $startTime->copy()->addMinutes($duration);
        
        if (Carbon::now()->greaterThan($endTime)) {
            $participation->update([
                'status' => 'completed',
                'completed_at' => Carbon::now()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Le temps est écoulé. Le quiz a été soumis automatiquement.'
            ], 400);
        }

        try {
            // Traiter les réponses
            $answers = $request->input('answers', []);
            $files = $request->file('files', []);
            
            foreach ($answers as $questionId => $answer) {
                $question = Question::find($questionId);
                
                if ($question && $question->quiz_id === $quiz->id) {
                    // Vérifier si une réponse existe déjà
                    $existingAnswer = $participation->answers()->where('question_id', $questionId)->first();
                    
                    if ($existingAnswer) {
                        // Mettre à jour la réponse existante
                        $existingAnswer->update([
                            'answer_content' => $this->formatAnswerContent($question->type, $answer),
                        ]);
                    } else {
                        // Créer une nouvelle réponse
                        $participation->answers()->create([
                            'question_id' => $questionId,
                            'answer_content' => $this->formatAnswerContent($question->type, $answer),
                        ]);
                    }
                }
            }

            // Gérer les fichiers uploadés
            foreach ($files as $questionId => $file) {
                $question = Question::find($questionId);
                
                if ($question && $question->quiz_id === $quiz->id && $question->type === 'file' && $file) {
                    $path = $file->store('quiz_answers', 'public');
                    
                    $existingAnswer = $participation->answers()->where('question_id', $questionId)->first();
                    
                    if ($existingAnswer) {
                        // Supprimer l'ancien fichier si existe
                        if ($existingAnswer->file_path && \Storage::disk('public')->exists($existingAnswer->file_path)) {
                            \Storage::disk('public')->delete($existingAnswer->file_path);
                        }
                        
                        $existingAnswer->update([
                            'file_path' => $path,
                        ]);
                    } else {
                        $participation->answers()->create([
                            'question_id' => $questionId,
                            'file_path' => $path,
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Réponses sauvegardées avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Recevoir un chunk vidéo/audio du navigateur et le stocker
     */
    public function uploadMedia(Request $request, Quiz $quiz, Participation $participation)
    {
        if ($participation->user_id !== Auth::id() || $participation->quiz_id !== $quiz->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'chunk' => 'required|file|max:51200', // 50 Mo max par chunk
            'type'  => 'required|in:camera,screen,audio',
        ]);

        $type = $request->input('type');
        $file = $request->file('chunk');
        $ext  = $file->getClientOriginalExtension() ?: 'webm';

        $path = $file->storeAs(
            "media/{$participation->id}/{$type}",
            now()->format('His_') . uniqid() . '.' . $ext,
            'local'
        );

        \App\Models\MediaStream::create([
            'participation_id' => $participation->id,
            'type'             => $type,
            'path'             => $path,
            'mime'             => $file->getMimeType(),
            'size'             => $file->getSize(),
        ]);

        return response()->json(['ok' => true]);
    }

    /**
     * Signaler une violation anti-triche depuis le navigateur (AJAX)
     */
    public function reportViolation(Request $request, Quiz $quiz, Participation $participation)
    {
        // Vérifications
        if ($participation->user_id !== Auth::id() || $participation->quiz_id !== $quiz->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($participation->status !== 'in_progress') {
            return response()->json(['status' => 'already_finished']);
        }

        // Incrémenter les violations
        $newViolations = $participation->violations + 1;
        $maxViolations = $quiz->max_violations ?? 3;

        $participation->violations = $newViolations;

        // Logger la violation
        $description = \App\Models\ViolationLog::describe($reason ?? 'unknown');
        $isFatal     = $newViolations >= $maxViolations;

        \App\Models\ViolationLog::create([
            'participation_id' => $participation->id,
            'reason'           => $reason ?? 'unknown',
            'description'      => $description,
            'violation_number' => $newViolations,
            'is_fatal'         => $isFatal,
        ]);

        // Blocage si seuil atteint
        if ($newViolations >= $maxViolations) {
            $participation->cheating_detected = true;
            $participation->blocked_at        = now();
            $participation->status            = 'completed';
            $participation->completed_at      = now();

            // Appliquer 0 si configuré
            if ($quiz->zero_on_cheat) {
                $participation->score = 0;
            } else {
                // Calculer ce qui a été fait
                $this->autoGrade($participation);
            }

            $participation->save();

            return response()->json([
                'blocked'     => true,
                'violations'  => $newViolations,
                'message'     => 'Votre évaluation a été bloquée pour triche. Résultat définitif enregistré.',
                'redirect'    => route('participant.quizzes.result', [$quiz, $participation]),
            ]);
        }

        $participation->save();

        $remaining = $maxViolations - $newViolations;

        return response()->json([
            'blocked'    => false,
            'violations' => $newViolations,
            'remaining'  => $remaining,
            'message'    => "Avertissement {$newViolations}/{$maxViolations} : vous avez quitté l'écran de l'évaluation. Encore {$remaining} violation(s) avant blocage automatique.",
        ]);
    }

    /**
     * Terminer le quiz
     */
    public function finish(Request $request, Quiz $quiz, Participation $participation)
    {
        // Vérifier les autorisations
        if ($participation->user_id !== Auth::id() || $participation->quiz_id !== $quiz->id) {
            abort(403);
        }

        // Vérifier si le quiz est encore en cours
        if ($participation->status !== 'in_progress') {
            return redirect()->route('participant.quizzes.show', $quiz)
                ->with('error', 'Ce quiz a déjà été terminé.');
        }

        // Sauvegarder les réponses une dernière fois
        $this->submit($request, $quiz, $participation);

        // Mettre à jour la participation
        $participation->update([
            'status'       => 'completed',
            'completed_at' => Carbon::now(),
        ]);

        // Correction automatique pour les QCM
        $this->autoGrade($participation);

        // Si auto_grade activé : rediriger directement vers les résultats
        return redirect()->route('participant.quizzes.result', [$quiz, $participation])
            ->with('success', $quiz->auto_grade
                ? 'Évaluation terminée. Votre note est disponible.'
                : 'Évaluation terminée. Votre copie a été transmise pour correction.');
    }

    /**
     * Afficher les résultats
     */
    public function result(Quiz $quiz, Participation $participation)
    {
        // Vérifier les autorisations
        if ($participation->user_id !== Auth::id() || $participation->quiz_id !== $quiz->id) {
            abort(403);
        }

        // Vérifier si le quiz est terminé
        if ($participation->status !== 'completed' && $participation->status !== 'graded') {
            return redirect()->route('participant.quizzes.take', [$quiz, $participation]);
        }

        // Charger les questions avec les réponses
        $questions = $quiz->questions()->with(['answers' => function ($query) use ($participation) {
            $query->where('participation_id', $participation->id);
        }])->get();

        return view('participant.quizzes.result', compact('quiz', 'participation', 'questions'));
    }

    /**
     * Formater le contenu de la réponse selon le type
     */
    private function formatAnswerContent($type, $answer)
    {
        switch ($type) {
            case 'multiple_choice':
                return (int) $answer;
            case 'multiple_answer':
                return array_map('intval', (array) $answer);
            case 'text':
                return (string) $answer;
            default:
                return $answer;
        }
    }

    /**
     * Correction automatique pour les QCM + calcul note correcte
     * Note = points_obtenus / points_total (ex: 14/20)
     * Score = note * 100 / points_total (ex: 70%)
     */
    private function autoGrade(Participation $participation)
    {
        $pointsEarned = 0;
        $answers = $participation->answers()->with('question')->get();

        foreach ($answers as $answer) {
            $question = $answer->question;
            if (!$question) continue;

            if ($question->type === 'multiple_choice') {
                if ($answer->answer_content == $question->correct_answer) {
                    $answer->update(['score' => $question->points]);
                    $pointsEarned += $question->points;
                } else {
                    $answer->update(['score' => 0]);
                }
            } elseif ($question->type === 'multiple_answer') {
                $userAnswers    = (array) $answer->answer_content;
                $correctAnswers = (array) $question->correct_answer;
                sort($userAnswers);
                sort($correctAnswers);
                if ($userAnswers == $correctAnswers) {
                    $answer->update(['score' => $question->points]);
                    $pointsEarned += $question->points;
                } else {
                    $answer->update(['score' => 0]);
                }
            }
        }

        $pointsTotal  = $participation->quiz->questions()->sum('points');
        $scorePercent = $pointsTotal > 0
            ? round(($pointsEarned / $pointsTotal) * 100, 2)
            : 0;

        $participation->update([
            'points_earned' => round($pointsEarned, 2),
            'points_total'  => $pointsTotal,
            'score'         => $scorePercent,
        ]);
    }

    /**
     * Vérifie que l'utilisateur connecté a accès au quiz.
     * - draft   → accès refusé aux participants
     * - public  → accès libre
     * - private → accès uniquement si invité
     */
    private function checkAccess(Quiz $quiz): void  {
        $user = Auth::user();

        // Le créateur a toujours accès
        if ($quiz->user_id === $user->id) {
            return;
        }

        if ($quiz->visibility === 'draft') {
            abort(403, 'Cette évaluation n\'est pas encore disponible.');
        }

        if ($quiz->visibility === 'private' && ! $quiz->userIsInvited($user)) {
            abort(403, 'Vous n\'avez pas été invité(e) à cette évaluation.');
        }
    }
}