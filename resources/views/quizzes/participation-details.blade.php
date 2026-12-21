@extends('layouts.app')

@section('title', 'Détails du participant')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Correction de {{ $participation->user->name ?? 'Utilisateur' }}</h2>
            <p class="text-muted mb-0">
                {{ $quiz->title }} -
                Note : <strong>{{ $pointsEarned }}/{{ $pointsTotal }}</strong>
                &nbsp;|&nbsp;
                Score : <strong>{{ $scorePercent }}%</strong>
                @if($participation->attempt_number > 1)
                    &nbsp;|&nbsp;
                    <span class="badge" style="background:var(--brand-tint);color:var(--brand);">Tentative {{ $participation->attempt_number }}</span>
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2 participation-actions">
            <a href="{{ route('quizzes.participations', $quiz) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Retour
            </a>
            @if($participation->cheating_detected && !$participation->repass_authorized)
                <form action="{{ route('quizzes.participation.authorize-repass', [$quiz, $participation]) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Autoriser cet apprenant a reprendre l\'evaluation ?')">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise me-2"></i>Autoriser la reprise
                    </button>
                </form>
            @elseif(in_array($participation->status, ['completed','graded']) && !$participation->cheating_detected)
                @php
                    $attemptsDone = \App\Models\Participation::where('quiz_id', $quiz->id)
                        ->where('user_id', $participation->user_id)
                        ->count();
                    $canAllowNewAttempt = !$quiz->max_attempts || $attemptsDone < $quiz->max_attempts;
                @endphp
                @if($canAllowNewAttempt)

                    <form action="{{ route('quizzes.participation.authorize-repass', [$quiz, $participation]) }}"
                          method="POST" class="d-inline"
                          onsubmit="return confirm({{ Js::from('Autoriser ' . ($participation->user->name ?? "cet apprenant") . ' à effectuer une nouvelle tentative ?') }})">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i>Autoriser une nouvelle tentative
                        </button>
                    </form>
                @else
                    <span class="btn btn-outline-secondary disabled" title="Nombre max de tentatives atteint">
                        <i class="bi bi-x-circle me-2"></i>Max tentatives atteint
                    </span>
                @endif
            @endif
            @if($participation->status !== 'graded')
                <form action="{{ route('quizzes.participation.auto-correct', ['quiz' => $quiz, 'participation' => $participation]) }}"
                    method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary"
                            onclick="return confirm('Corriger automatiquement tous les QCM ?')">
                        <i class="bi bi-robot me-2"></i>Correction auto
                    </button>
                </form>
                <form action="{{ route('quizzes.participation.validate', ['quiz' => $quiz, 'participation' => $participation]) }}"
                      method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Valider
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- ── Bloc toutes les tentatives ── --}}
    @if($allAttempts->count() > 1)
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-2" style="color:var(--brand);"></i>
                Toutes les tentatives ({{ $allAttempts->count() }})
            </h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tentative</th>
                            <th>Demarree le</th>
                            <th>Statut</th>
                            <th>Note</th>
                            <th>Score</th>
                            <th>Violations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allAttempts as $attempt)
                        <tr class="{{ $attempt->id === $participation->id ? 'table-active' : '' }}">
                            <td>
                                <span class="badge" style="background:var(--brand);color:#fff;">
                                    #{{ $attempt->attempt_number }}
                                </span>
                                @if($attempt->id === $participation->id)
                                    <small class="text-muted ms-1">actuelle</small>
                                @endif
                            </td>
                            <td class="text-muted small">
                                {{ $attempt->started_at?->format('d/m/Y H:i') ?? 'Non demarree' }}
                            </td>
                            <td>
                                @if($attempt->cheating_detected)
                                    <span class="badge" style="background:var(--neutral-text);color:#fff;">
                                        <i class="bi bi-lock-fill me-1"></i>Bloque
                                    </span>
                                @elseif($attempt->status === 'graded')
                                    <span class="badge" style="background:var(--brand);color:#fff;">Note</span>
                                @elseif($attempt->status === 'completed')
                                    <span class="badge" style="background:var(--brand-tint);color:var(--brand);">Termine</span>
                                @else
                                    <span class="badge bg-secondary">En cours</span>
                                @endif
                            </td>
                            <td class="fw-bold">
                                @if($attempt->points_earned !== null)
                                    {{ $attempt->points_earned }}/{{ $attempt->points_total }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($attempt->score !== null)
                                    {{ round($attempt->score) }}%
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($attempt->violations > 0)
                                    <span class="badge" style="background:var(--neutral-surface-alt);color:var(--neutral-text);">
                                        {{ $attempt->violations }} violation{{ $attempt->violations > 1 ? 's' : '' }}
                                    </span>
                                @else
                                    <span class="text-muted small">0</span>
                                @endif
                            </td>
                            <td>
                                @if($attempt->id !== $participation->id)
                                    <a href="{{ route('quizzes.participation.show', [$quiz, $attempt]) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Bloc violations ── --}}
    @if($participation->cheating_detected || $violationLogs->isNotEmpty())
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;border:1px solid var(--neutral-border)!important;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-shield-exclamation me-2" style="color:var(--neutral-text);"></i>
                    Rapport de surveillance
                </h5>
                @if($participation->cheating_detected)
                    <span class="badge" style="background:var(--neutral-text);color:#fff;font-size:.85rem;">
                        <i class="bi bi-lock-fill me-1"></i>Copie bloquee
                    </span>
                @endif
            </div>

            @if($participation->blocked_at)
                <div class="p-3 rounded mb-3" style="background:var(--neutral-surface-alt);border:1px solid var(--neutral-border);">
                    <div class="fw-semibold small mb-1">Date et heure du blocage</div>
                    <div>{{ $participation->blocked_at->format('d/m/Y a H:i:s') }}</div>
                </div>
            @endif

            @if($violationLogs->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px;">N°</th>
                                <th>Infraction detectee</th>
                                <th>Date/Heure</th>
                                <th style="width:100px;">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($violationLogs as $log)
                            <tr>
                                <td>
                                    <span class="badge {{ $log->is_fatal ? '' : 'bg-secondary' }}"
                                          style="{{ $log->is_fatal ? 'background:var(--neutral-text);color:#fff;' : '' }}">
                                        {{ $log->violation_number }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $log->description }}</div>
                                    <div class="text-muted small"><code>{{ $log->reason }}</code></div>
                                </td>
                                <td class="text-muted small">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td>
                                    @if($log->is_fatal)
                                        <span class="badge" style="background:var(--neutral-text);color:#fff;">
                                            <i class="bi bi-x-circle me-1"></i>Blocage
                                        </span>
                                    @else
                                        <span class="badge" style="background:var(--brand-tint);color:var(--brand);">
                                            Avert.
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if($participation->repass_authorized && $participation->authorizedBy)
                <div class="mt-3 p-3 rounded" style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                    <i class="bi bi-check-circle me-2" style="color:var(--brand);"></i>
                    <strong style="color:var(--brand);">Reprise autorisee</strong>
                    par <strong>{{ $participation->authorizedBy->name }}</strong>
                    le {{ $participation->authorized_at->format('d/m/Y a H:i') }}
                </div>
            @endif
        </div>
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Informations du participant</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Nom:</strong>
                    <p>{{ $participation->user->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-3">
                    <strong>Email:</strong>
                    <p>{{ $participation->user->email ?? 'N/A' }}</p>
                </div>
                <div class="col-md-3">
                    <strong>Date de passage:</strong>
                    <p>{{ $participation->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="col-md-3">
                    <strong>Statut:</strong>
                    <p>
                        @php
                            $statusColors = [
                                'in_progress' => 'bg-warning',
                                'completed' => 'bg-info',
                                'corrected' => 'bg-success',
                            ];
                        @endphp
                        <span class="badge {{ $statusColors[$participation->status] ?? 'bg-secondary' }}">
                            {{ ucfirst(str_replace('_', ' ', $participation->status)) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Réponses aux questions</h5>
            <div class="small text-muted">
                Note : <strong>{{ $pointsEarned }}/{{ $pointsTotal }} points</strong>
                &nbsp;|&nbsp;
                Score : <strong>{{ $scorePercent }}%</strong>
            </div>
        </div>
        <div class="card-body">
            @foreach($questions as $question)
                @php
                    $userAnswer = $answers->where('question_id', $question->id)->first();
                    $isAutoCorrectable = in_array($question->type, ['multiple_choice', 'true_false']);
                    $isCorrect = false;
                    
                    // Vérifier si la réponse est correcte (pour QCM et Vrai/Faux)
                    if ($userAnswer && $isAutoCorrectable) {
                        $userResponse = $userAnswer->answer_content;
                        $correctResponse = $question->correct_answer;
                        
                        if (is_array($userResponse) && is_array($correctResponse)) {
                            sort($userResponse);
                            sort($correctResponse);
                            $isCorrect = $userResponse == $correctResponse;
                        } else {
                            $isCorrect = $userResponse == $correctResponse;
                        }
                    }
                @endphp
                
                <div class="mb-4 p-3 border rounded {{ $isCorrect ? 'border-success bg-success-light' : 'border-secondary' }}">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="mb-0">Question {{ $loop->iteration }}</h6>
                            <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $question->type)) }} - {{ $question->points }} points</small>
                        </div>
                        @if($userAnswer && $userAnswer->score !== null)
                            <span class="badge bg-info">{{ $userAnswer->score }} / {{ $question->points }}</span>
                        @endif
                    </div>
                    
                    <p class="fw-semibold">{{ $question->question_text }}</p>
                    
                    <!-- Options de la question (pour QCM) -->
                    @if($question->options && $question->type === 'multiple_choice')
                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">Options disponibles:</small>
                            @foreach($question->options as $index => $option)
                                @php
                                    $isUserChoice = $userAnswer && 
                                                   (($userAnswer->answer_content == $index) || 
                                                    (is_array($userAnswer->answer_content) && in_array($index, $userAnswer->answer_content)));
                                    $isCorrectOption = is_array($question->correct_answer) 
                                        ? in_array($index, $question->correct_answer)
                                        : $question->correct_answer == $index;
                                @endphp
                                <div class="form-check">
                                    <input class="form-check-input" type="{{ is_array($question->correct_answer) ? 'checkbox' : 'radio' }}" 
                                           disabled {{ $isUserChoice ? 'checked' : '' }}>
                                    <label class="form-check-label {{ $isCorrectOption ? 'fw-bold text-success' : '' }}">
                                        {{ $option }}
                                        @if($isCorrectOption)
                                            <small class="text-success">(Correcte)</small>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <!-- Réponse du participant -->
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Réponse du participant:</small>
                        @if($userAnswer)
                            <div class="alert {{ $isCorrect ? 'alert-success' : ($userAnswer->score ? 'alert-info' : 'alert-danger') }}">
                                @if($question->type === 'multiple_choice')
                                    @if(is_array($userAnswer->answer_content))
                                        <ul class="mb-0">
                                            @foreach($userAnswer->answer_content as $choiceIndex)
                                                @if(isset($question->options[$choiceIndex]))
                                                    <li>{{ $question->options[$choiceIndex] }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @elseif(isset($question->options[$userAnswer->answer_content]))
                                        <strong>{{ $question->options[$userAnswer->answer_content] }}</strong>
                                    @endif
                                @elseif($question->type === 'true_false')
                                    <strong>{{ $userAnswer->answer_content ? 'Vrai' : 'Faux' }}</strong>
                                    @if($question->correct_answer !== null)
                                        <div class="mt-1">
                                            <small>La réponse correcte était: <strong>{{ $question->correct_answer ? 'Vrai' : 'Faux' }}</strong></small>
                                        </div>
                                    @endif
                                @else
                                    <strong>{{ is_array($userAnswer->answer_content) ? implode(', ', $userAnswer->answer_content) : ($userAnswer->answer_content ?? 'Aucune réponse') }}</strong>
                                @endif
                                
                                @if($userAnswer->file_path)
                                    <div class="mt-2">
                                        <strong>Fichier joint:</strong>
                                        <a href="{{ Storage::url($userAnswer->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download me-1"></i>Télécharger
                                        </a>
                                    </div>
                                @endif
                            </div>
                            
                            @if($userAnswer->feedback)
                                <div class="alert alert-warning">
                                    <strong>Feedback:</strong> {{ $userAnswer->feedback }}
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning">
                                <strong>Aucune réponse donnée</strong>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Correction manuelle -->
                    @if($userAnswer && (!$isAutoCorrectable || $userAnswer->score === null))
                        <div class="mt-3 p-3 bg-light rounded">
                            <form action="{{ route('quizzes.participation.correct', ['quiz' => $quiz, 'participation' => $participation]) }}" 
                                  method="POST">
                                @csrf
                                <input type="hidden" name="answer_id" value="{{ $userAnswer->id }}">
                                
                                <div class="row align-items-end">
                                    <div class="col-md-4">
                                        <label for="score_{{ $question->id }}" class="form-label">
                                            Note (sur {{ $question->points }} points)
                                        </label>
                                        <input type="number" 
                                               step="0.5"
                                               class="form-control" 
                                               id="score_{{ $question->id }}" 
                                               name="score" 
                                               min="0" 
                                               max="{{ $question->points }}" 
                                               value="{{ $userAnswer->score ?? 0 }}" 
                                               required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="feedback_{{ $question->id }}" class="form-label">
                                            Feedback (optionnel)
                                        </label>
                                        <textarea class="form-control" 
                                                  id="feedback_{{ $question->id }}" 
                                                  name="feedback" 
                                                  rows="2">{{ $userAnswer->feedback ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-2"></i>Noter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
/* Charte monochrome institutionnelle : déclinaisons neutres de la marque */
.bg-success-light {
    background-color: rgba(50, 107, 101, 0.1);
}
</style>

<script>
function autoCorrectAll() {
    if (confirm('Voulez-vous corriger automatiquement toutes les questions de type QCM et Vrai/Faux ?')) {
        window.location.href = "{{ route('quizzes.participation.auto-correct', ['quiz' => $quiz, 'participation' => $participation]) }}";
    }
}
</script>
@endsection