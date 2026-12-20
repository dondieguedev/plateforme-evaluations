@extends('layouts.app')

@section('title', 'Participants - ' . $quiz->title)

@section('content')
<div class="container py-4">

    {{-- En-tête --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">{{ $quiz->title }}</h2>
            <p class="text-muted mb-0">Liste des participants et leurs réponses</p>
        </div>
        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour
        </a>
    </div>

    {{-- Bandeau politique de score + bouton recorriger --}}
    @php
        $policyLabels = [
            'best'    => 'Meilleure note retenue',
            'worst'   => 'Note la plus faible retenue',
            'average' => 'Moyenne des tentatives',
            'last'    => 'Dernière tentative uniquement',
        ];
        $totalQuestions = $quiz->questions()->count();
        $totalPoints    = $quiz->questions()->sum('points');
        $allParts       = $participations->getCollection();
        $graded         = $allParts->whereIn('status', ['graded'])->count();
        $completed      = $allParts->whereIn('status', ['completed'])->count();
        $inProgress     = $allParts->where('status', 'in_progress')->count();
    @endphp

    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4 p-3 rounded"
         style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
        <div>
            <i class="bi bi-trophy me-2" style="color:var(--brand);"></i>
            <strong style="color:var(--brand);">Politique de note finale :</strong>
            <span style="color:var(--brand-dark);">{{ $policyLabels[$quiz->score_policy ?? 'best'] ?? 'Meilleure note retenue' }}</span>
            @if($quiz->max_attempts)
                &nbsp;&bull;&nbsp;
                <i class="bi bi-arrow-repeat me-1" style="color:var(--brand);"></i>
                <span style="color:var(--brand-dark);">Max {{ $quiz->max_attempts }} tentative(s)</span>
            @endif
        </div>
        <form method="POST" action="{{ route('quizzes.re-correct-all', $quiz) }}"
              onsubmit="return confirm('Recorriger toutes les tentatives avec les réponses actuelles des questions ?')">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-clockwise me-2"></i>Recorriger tout
            </button>
        </form>
    </div>

    <div class="row g-4">

        {{-- Statistiques --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3">
                    <h6 class="card-title fw-bold mb-3">Statistiques</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Participants uniques</span>
                        <strong>{{ $participations->getCollection()->unique('user_id')->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Total tentatives</span>
                        <strong>{{ $participations->total() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Notées</span>
                        <strong style="color:var(--brand);">{{ $graded }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Terminées (non notées)</span>
                        <strong>{{ $completed }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">En cours</span>
                        <strong>{{ $inProgress }}</strong>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <h6 class="card-title fw-bold mb-3">Évaluation</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Questions</span>
                        <strong>{{ $totalQuestions }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Total points</span>
                        <strong>{{ $totalPoints }}</strong>
                    </div>
                    @if($quiz->questions_per_attempt)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Par tentative</span>
                            <strong>{{ $quiz->questions_per_attempt }}</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tableau participants --}}
        <div class="col-md-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    @if($participations->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-people display-4 text-muted d-block mb-3"></i>
                            <h5 class="text-muted">Aucun participant</h5>
                            <p class="text-muted">Aucun apprenant n'a encore passé cette évaluation.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Participant</th>
                                        <th>Date</th>
                                        <th class="text-center">Note</th>
                                        <th class="text-center">Score</th>
                                        <th class="text-center">Statut</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($participations as $participation)
                                    @php
                                        $pe = $participation->points_earned;
                                        $pt = $participation->points_total ?? $totalPoints;
                                        $sc = $participation->score;
                                    @endphp
                                        <tr>
                                            <td class="ps-3">
                                                <div class="fw-semibold">{{ $participation->user->name }}</div>
                                                <div class="text-muted small">{{ $participation->user->email }}</div>
                                                @if(($participation->attempt_number ?? 1) > 1)
                                                    <span class="badge" style="background:var(--brand-tint);color:var(--brand);font-size:.7rem;">
                                                        Tentative {{ $participation->attempt_number }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">{{ $participation->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-center fw-bold">
                                                @if($pe !== null)
                                                    {{ $pe }}/{{ $pt }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($sc !== null)
                                                    <span class="badge" style="background:var(--brand);color:#fff;">
                                                        {{ round($sc) }}%
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($participation->cheating_detected)
                                                    <span class="badge" style="background:var(--neutral-text);color:#fff;">
                                                        <i class="bi bi-lock-fill me-1"></i>Bloqué
                                                    </span>
                                                @elseif($participation->status === 'graded')
                                                    <span class="badge" style="background:var(--brand);color:#fff;">Noté</span>
                                                @elseif($participation->status === 'completed')
                                                    <span class="badge" style="background:var(--brand-tint);color:var(--brand);">Terminé</span>
                                                @elseif($participation->status === 'in_progress')
                                                    <span class="badge bg-secondary">En cours</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $participation->status }}</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-3">
                                                <a href="{{ route('quizzes.participation.show', ['quiz' => $quiz, 'participation' => $participation]) }}"
                                                   class="btn btn-sm btn-primary">
                                                    <i class="bi bi-eye me-1"></i>Voir
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($participations->hasPages())
                            <div class="p-3">
                                {{ $participations->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
