<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Participation;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Afficher la liste des quizzes
     * Inclut les evaluations dont l'utilisateur est createur OU collaborateur
     */
    public function index()
    {
        $userId = auth()->id();

        // IDs des quizzes ou l'utilisateur est collaborateur accepte
        $collaboratorQuizIds = \App\Models\QuizCollaborator::where('user_id', $userId)
            ->whereNotNull('accepted_at')
            ->pluck('quiz_id');

        $quizzes = Quiz::where(function ($q) use ($userId, $collaboratorQuizIds) {
                $q->where('user_id', $userId)
                  ->orWhereIn('id', $collaboratorQuizIds);
            })
            ->withCount(['questions', 'participations'])
            ->latest()
            ->paginate(10);

        return view('quizzes.index', compact('quizzes'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('quizzes.create');
    }

    /**
     * Enregistrer un nouveau quiz
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                => 'required|string|max:255',
            'description'          => 'nullable|string',
            'duration'             => 'required|integer|min:1',
            'visibility'           => 'required|in:draft,public,private',
            'starts_at'            => 'nullable|date',
            'ends_at'              => 'nullable|date|after_or_equal:starts_at',
            'auto_grade'           => 'nullable',
            'exam_mode'            => 'nullable',
            'zero_on_cheat'        => 'nullable',
            'max_violations'       => 'nullable|integer|min:1|max:10',
            'randomize_questions'  => 'nullable',
            'max_attempts'          => 'nullable|integer|min:1|max:20',
            'questions_per_attempt' => 'nullable|integer|min:1',
            'score_policy'          => 'required|in:best,worst,average,last',
        ]);

        $validated['user_id']               = auth()->id();
        $validated['is_published']          = $validated['visibility'] !== 'draft';
        $validated['auto_grade']            = $request->boolean('auto_grade');
        $validated['exam_mode']             = $request->boolean('exam_mode');
        $validated['zero_on_cheat']         = $request->boolean('zero_on_cheat');
        $validated['max_violations']        = (int) ($request->input('max_violations', 3));
        $validated['randomize_questions']   = $request->boolean('randomize_questions');
        $validated['max_attempts']          = $request->filled('max_attempts') ? (int)$request->input('max_attempts') : null;
        $validated['questions_per_attempt'] = $request->filled('questions_per_attempt') ? (int)$request->input('questions_per_attempt') : null;

        Quiz::create($validated);

        return redirect()->route('quizzes.index')
            ->with('success', 'Évaluation créée avec succès.');
    }

    /**
     * Afficher un quiz spécifique
     */
    public function show(Quiz $quiz)
    {
       // $this->authorize('view', $quiz);
        return view('quizzes.show', compact('quiz'));
    }

    /**
     * Afficher le formulaire d'édition
     * Accessible au createur ET aux collaborateurs
     */
    public function edit(Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);
        return view('quizzes.edit', compact('quiz'));
    }

        /**
     * Règles de validation communes (création + modification)
     */
    private function rules(): array
    {
        return [
            'title'                 => 'required|string|max:255',
            'description'           => 'nullable|string',
            'duration'              => 'required|integer|min:1|max:300',
            'visibility'            => 'required|in:draft,public,private',
            'starts_at'             => 'nullable|date',
            'ends_at'               => 'nullable|date|after_or_equal:starts_at',
            'auto_grade'            => 'nullable',
            'exam_mode'             => 'nullable',
            'zero_on_cheat'         => 'nullable',
            'max_violations'        => 'nullable|integer|min:1|max:10',
            'randomize_questions'   => 'nullable',
            'max_attempts'          => 'nullable|integer|min:1|max:20',
            'questions_per_attempt' => 'nullable|integer|min:1',
            'score_policy'          => 'required|in:best,worst,average,last',
        ];
    }

    /**
     * Messages d'erreur clairs en français
     */
    private function messages(): array
    {
        return [
            'title.required'                  => 'Le titre est obligatoire.',
            'title.max'                       => 'Le titre ne doit pas dépasser 255 caractères.',
            'duration.required'               => 'La durée est obligatoire.',
            'duration.integer'                => 'La durée doit être un nombre entier de minutes.',
            'duration.min'                    => 'La durée doit être d\'au moins 1 minute.',
            'duration.max'                    => 'La durée ne peut pas dépasser 300 minutes.',
            'visibility.required'             => 'Veuillez choisir une visibilité.',
            'visibility.in'                   => 'La visibilité choisie est invalide.',
            'starts_at.date'                  => 'La date de début de la fenêtre est invalide.',
            'ends_at.date'                    => 'La date de fin de la fenêtre est invalide.',
            'ends_at.after_or_equal'          => 'La fin de la fenêtre doit être postérieure ou égale au début.',
            'max_violations.integer'          => 'Le nombre de violations tolérées doit être un entier.',
            'max_violations.min'              => 'Le nombre de violations tolérées doit être d\'au moins 1.',
            'max_violations.max'              => 'Le nombre de violations tolérées ne peut pas dépasser 10.',
            'max_attempts.integer'            => 'Le nombre max de tentatives doit être un entier.',
            'max_attempts.min'                => 'Le nombre max de tentatives doit être d\'au moins 1.',
            'max_attempts.max'                => 'Le nombre max de tentatives ne peut pas dépasser 20.',
            'questions_per_attempt.integer'   => 'Le nombre de questions par tentative doit être un entier.',
            'questions_per_attempt.min'       => 'Le nombre de questions par tentative doit être d\'au moins 1.',
        ];
    }

    /**
     * Normaliser les données validées
     */
    private function normalize(Request $request, array $validated): array
    {
        $validated['is_published']          = $validated['visibility'] !== 'draft';
        $validated['auto_grade']            = $request->boolean('auto_grade');
        $validated['exam_mode']             = $request->boolean('exam_mode');
        $validated['zero_on_cheat']         = $request->boolean('zero_on_cheat');
        $validated['max_violations']        = (int) $request->input('max_violations', 3);
        $validated['randomize_questions']   = $request->boolean('randomize_questions');
        $validated['max_attempts']          = $request->filled('max_attempts') ? (int) $request->input('max_attempts') : null;
        $validated['questions_per_attempt'] = $request->filled('questions_per_attempt') ? (int) $request->input('questions_per_attempt') : null;
        $validated['starts_at']             = $request->filled('starts_at') ? $validated['starts_at'] : null;
        $validated['ends_at']               = $request->filled('ends_at') ? $validated['ends_at'] : null;
        $validated['score_policy']          = $validated['score_policy'] ?? 'best';

        return $validated;
    }

    /**
     * Mettre à jour un quiz
     * Accessible au créateur ET aux collaborateurs
     */
    public function update(Request $request, Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);

        $validated = $request->validate($this->rules(), $this->messages());
        $validated = $this->normalize($request, $validated);

        $quiz->update($validated);

        return redirect()->route('quizzes.index', $quiz)
            ->with('success', 'Évaluation mise à jour avec succès.');
    }

    /**
     * Recorriger toutes les tentatives de tous les apprenants
     * Applique les réponses correctes actuelles des questions
     */
    public function reCorrectAll(Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);

        $questions = $quiz->questions()->get()->keyBy('id');
        $count     = 0;

        $participations = $quiz->participations()
            ->whereIn('status', ['completed', 'graded'])
            ->with('answers')
            ->get();

        foreach ($participations as $participation) {
            $pointsEarned = 0;
            $pointsTotal  = 0;

            foreach ($participation->answers as $answer) {
                $question = $questions->get($answer->question_id);
                if (! $question) continue;

                $pointsTotal += $question->points;

                // Recalculer le score selon le type de question
                $newScore = match ($question->type) {
                    'multiple_choice' => $this->gradeMultipleChoice($question, $answer),
                    'multiple_answer' => $this->gradeMultipleAnswer($question, $answer),
                    default           => $answer->score ?? 0,
                };

                if (in_array($question->type, ['multiple_choice', 'multiple_answer'])) {
                    $answer->update([
                        'score'    => $newScore,
                        'feedback' => $newScore > 0 ? 'Corrigé automatiquement' : 'Réponse incorrecte',
                    ]);
                }

                $pointsEarned += $newScore;
            }

            $scorePercent = $pointsTotal > 0 ? round(($pointsEarned / $pointsTotal) * 100, 2) : 0;

            $participation->update([
                'points_earned' => round($pointsEarned, 2),
                'points_total'  => $pointsTotal,
                'score'         => $scorePercent,
                'status'        => 'graded',
            ]);

            $count++;
        }

        return redirect()->route('quizzes.participations', $quiz)
            ->with('success', "Recorrection terminée : {$count} participation(s) mise(s) à jour avec les réponses actuelles.");
    }

    private function gradeMultipleChoice($question, $answer): float
    {
        $userAnswer    = $answer->answer_content;
        $correctAnswer = $question->correct_answer;

        if (is_string($userAnswer)) {
            $decoded = json_decode($userAnswer, true);
            if (json_last_error() === JSON_ERROR_NONE) $userAnswer = $decoded;
        }

        return $userAnswer == $correctAnswer ? $question->points : 0;
    }

    private function gradeMultipleAnswer($question, $answer): float
    {
        $user    = $answer->answer_content;
        $correct = $question->correct_answer;

        if (is_string($user))    { $u = json_decode($user, true);    if (json_last_error() === JSON_ERROR_NONE) $user = $u; }
        if (is_string($correct)) { $c = json_decode($correct, true); if (json_last_error() === JSON_ERROR_NONE) $correct = $c; }

        $userArr    = is_array($user)    ? $user    : [];
        $correctArr = is_array($correct) ? $correct : [];

        sort($userArr);
        sort($correctArr);

        return $userArr == $correctArr ? $question->points : 0;
    }

    /**
     * Basculer le verrou d'un quiz (créateur ET collaborateurs)
     */
    public function toggleLock(Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);

        $quiz->update(['is_locked' => ! $quiz->is_locked]);

        $msg = $quiz->is_locked
            ? 'Évaluation bloquée. Les apprenants ne peuvent plus démarrer.'
            : 'Évaluation débloquée. Les apprenants peuvent à nouveau démarrer.';

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Supprimer un quiz
     */
    public function destroy(Quiz $quiz)
    {
       // $this->authorize('delete', $quiz);
        $quiz->delete();

        return redirect()->route('quizzes.index')
            ->with('success', 'Quiz supprimé avec succès.');
    }

    /**
     * Afficher les questions d'un quiz
     * Accessible au createur ET aux collaborateurs
     */
    public function questions(Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);
        $questions = $quiz->questions;
        return view('quizzes.questions', compact('quiz', 'questions'));
    }

    /**
     * Afficher les participations à un quiz (pour les corrections)
     * Accessible au createur ET aux collaborateurs
     */
    public function participations(Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);
        $participations = $quiz->participations()
            ->with('user')
            ->withCount('answers')
            ->latest()
            ->paginate(10);
        
        return view('quizzes.participations', compact('quiz', 'participations'));
    }

    /**
     * Autoriser un apprenant bloque a reprendre l'evaluation
     */
    public function authorizeRepass(Quiz $quiz, Participation $participation)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);

        $lastAttempt = \App\Models\Participation::where('quiz_id', $quiz->id)
            ->where('user_id', $participation->user_id)
            ->max('attempt_number') ?? 1;

        $newAttemptNumber = $lastAttempt + 1;

        \App\Models\Participation::create([
            'quiz_id'           => $quiz->id,
            'user_id'           => $participation->user_id,
            'started_at'        => null,
            'status'            => 'in_progress',
            'attempt_number'    => $newAttemptNumber,
            'repass_authorized' => true,
            'authorized_by'     => auth()->id(),
            'authorized_at'     => now(),
        ]);

        $participation->update([
            'repass_authorized' => true,
            'authorized_by'     => auth()->id(),
            'authorized_at'     => now(),
        ]);

        // Notifier l'apprenant par email
        $student = $participation->user;
        if ($student) {
            try {
                \Illuminate\Support\Facades\Mail::to($student->email)
                    ->send(new \App\Mail\NewAttemptAuthorizedMail(
                        $quiz,
                        $student,
                        $newAttemptNumber,
                        auth()->user()->name,
                    ));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('quizzes.participations', $quiz)
            ->with('success', ($student?->name ?? 'L\'apprenant').' a été averti par email et peut effectuer la tentative '.$newAttemptNumber.'.');
    }

    /**
     * Afficher les détails d'une participation (réponses)
     */
    public function showParticipation(Quiz $quiz, Participation $participation)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);

        $questions = $quiz->questions()->get();

        // Charger et décoder les réponses
        $answers = $participation->answers()
            ->with('question')
            ->get()
            ->map(function ($answer) {
                if (is_string($answer->answer_content)) {
                    $decoded = json_decode($answer->answer_content, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $answer->answer_content = $decoded;
                    }
                }
                return $answer;
            });

        $pointsEarned = $answers->sum('score');
        $pointsTotal  = $questions->sum('points');
        $scorePercent = $pointsTotal > 0 ? round(($pointsEarned / $pointsTotal) * 100, 1) : 0;

        $violationLogs = $participation->violationLogs()->get();

        $allAttempts = \App\Models\Participation::where('quiz_id', $quiz->id)
            ->where('user_id', $participation->user_id)
            ->orderBy('attempt_number')
            ->get();

        return view('quizzes.participation-details', compact(
            'quiz',
            'participation',
            'questions',
            'answers',
            'pointsEarned',
            'pointsTotal',
            'scorePercent',
            'violationLogs',
            'allAttempts',
        ));
    }

    /**
     * Corriger manuellement une réponse
     */
    public function correctAnswer(Request $request, Quiz $quiz, Participation $participation)
    {
       // $this->authorize('update', $quiz);
        
        $request->validate([
            'answer_id' => 'required|exists:answers,id',
            'score' => 'required|numeric|min:0',
            'feedback' => 'nullable|string|max:500',
        ]);
        
        $answer = Answer::findOrFail($request->answer_id);
        
        // Vérifier que la réponse appartient bien à cette participation
        if ($answer->participation_id !== $participation->id) {
            return redirect()->back()->with('error', 'Réponse invalide.');
        }
        
        // Mettre à jour le score et le feedback
        $answer->update([
            'score' => $request->score,
            'feedback' => $request->feedback,
        ]);
        
        // Recalculer le score total de la participation
        $this->calculateParticipationScore($participation);
        
        return redirect()->back()->with('success', 'Réponse corrigée avec succès.');
    }

    /**
     * Valider toutes les corrections d'une participation
     */
    public function validateCorrections(Quiz $quiz, Participation $participation)
    {
       // $this->authorize('update', $quiz);
        
        // Marquer la participation comme corrigée
        $participation->update(['status' => 'graded']);
        
        return redirect()->route('quizzes.participations', $quiz)
            ->with('success', 'Corrections validées avec succès.');
    }

    /**
     * Corriger automatiquement toutes les réponses d'une participation
     */
    public function autoCorrectAll(Quiz $quiz, Participation $participation)
    {
       // $this->authorize('update', $quiz);
        
        $questions = $quiz->questions;
        $answers = $participation->answers;
        
        foreach ($questions as $question) {
            $userAnswer = $answers->where('question_id', $question->id)->first();
            
            if ($userAnswer && !$userAnswer->score) {
                $score = $this->calculateAutoScore($question, $userAnswer);
                
                $userAnswer->update([
                    'score' => $score,
                    'feedback' => $score > 0 ? 'Corrigé automatiquement' : 'Réponse incorrecte',
                ]);
            }
        }
        
        // Recalculer le score total
        $this->calculateParticipationScore($participation);
        
        return redirect()->back()->with('success', 'Correction automatique terminée.');
    }

    /**
     * Calculer le score automatiquement pour une réponse
     */
    private function calculateAutoScore(Question $question, Answer $answer)
    {
        switch ($question->type) {
            case 'multiple_choice':
                // Pour QCM, comparer les réponses
                $userAnswer = $answer->answer_content;
                $correctAnswer = $question->correct_answer;
                
                // Si c'est un tableau, comparer les valeurs
                if (is_array($userAnswer) && is_array($correctAnswer)) {
                    sort($userAnswer);
                    sort($correctAnswer);
                    return $userAnswer == $correctAnswer ? $question->points : 0;
                }
                
                // Sinon, comparer directement
                return $userAnswer == $correctAnswer ? $question->points : 0;
                
            case 'true_false':
                // Vrai/Faux - simple comparaison
                return $answer->answer_content == $question->correct_answer ? $question->points : 0;
                
            case 'short_answer':
                // Réponse courte - peut nécessiter une correction manuelle
                return 0;
                
            case 'essay':
                // Dissertation - nécessite une correction manuelle
                return 0;
                
            default:
                return 0;
        }
    }

    /**
     * Recalculer le score total d'une participation
     * Note = points_obtenus / points_total  ex: 14/20
     * Score = note * 100 / points_total      ex: 70%
     */
    private function calculateParticipationScore(Participation $participation)
    {
        $pointsEarned = $participation->answers()->sum('score');
        $pointsTotal  = $participation->quiz->questions()->sum('points');

        $scorePercent = $pointsTotal > 0
            ? round(($pointsEarned / $pointsTotal) * 100, 2)
            : 0;

        $participation->update([
            'points_earned' => round($pointsEarned, 2),
            'points_total'  => $pointsTotal,
            'score'         => $scorePercent,
        ]);

        return $scorePercent;
    }
}