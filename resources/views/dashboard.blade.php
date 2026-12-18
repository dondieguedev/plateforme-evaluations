@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('header', 'Tableau de bord')

@section('content')
<div class="container py-5">

    {{-- ── Statistiques créateur ── --}}
    <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <h3 class="h2 fw-bold mb-1">{{ $totalQuizzes }}</h3>
                    <p class="text-muted mb-0">
                        {{ $totalQuizzes <= 1 ? 'Évaluation créée' : 'Évaluations créées' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="bi bi-people"></i>
                    </div>
                    <h3 class="h2 fw-bold mb-1">{{ $totalParticipants }}</h3>
                    <p class="text-muted mb-0">
                        {{ $totalParticipants <= 1 ? 'Participation' : 'Participations' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    @if($avgScore !== null)
                        <h3 class="h2 fw-bold mb-1">{{ $avgScore }}%</h3>
                    @else
                        <h3 class="h2 fw-bold mb-1 text-muted">—</h3>
                    @endif
                    <p class="text-muted mb-0">Score moyen</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    @if($avgDuration !== null)
                        <h3 class="h2 fw-bold mb-1">{{ $avgDuration }} min</h3>
                    @else
                        <h3 class="h2 fw-bold mb-1 text-muted">—</h3>
                    @endif
                    <p class="text-muted mb-0">Temps moyen</p>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Contenu principal ── --}}
    <div class="row g-4">

        {{-- Colonne gauche --}}
        <div class="col-lg-8">

            {{-- Mes évaluations récentes --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="h5 fw-bold mb-0">
                            <i class="bi bi-journal-text me-2 text-brand"></i>
                            Mes évaluations récentes
                        </h3>
                        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-primary btn-sm">
                            Voir tout
                        </a>
                    </div>

                    @if($recentQuizzes->isEmpty())
                        <div class="text-center py-4">
                            <i class="bi bi-clipboard display-4 text-muted d-block mb-3"></i>
                            <p class="text-muted mb-3">Aucune évaluation publiée pour le moment.</p>
                            <a href="{{ route('quizzes.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Créer ma première évaluation
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Titre</th>
                                        <th class="text-center">Questions</th>
                                        <th class="text-center">Participants</th>
                                        <th class="text-center">Visibilité</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentQuizzes as $quiz)
                                        <tr>
                                            <td>
                                                <a href="{{ route('quizzes.questions', $quiz) }}" class="fw-semibold text-decoration-none">
                                                    {{ $quiz->title }}
                                                </a>
                                                <div class="text-muted small">{{ $quiz->duration }} min</div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ $quiz->questions_count }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($quiz->participations_count > 0)
                                                    <a href="{{ route('quizzes.participations', $quiz) }}"
                                                       class="badge bg-primary text-decoration-none">
                                                        {{ $quiz->participations_count }}
                                                    </a>
                                                @else
                                                    <span class="text-muted small">0</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($quiz->visibility === 'public')
                                                    <span class="badge bg-primary"><i class="bi bi-globe2 me-1"></i>Public</span>
                                                @else
                                                    <span class="badge bg-secondary"><i class="bi bi-lock me-1"></i>Privé</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Derniers résultats reçus --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-4">
                        <i class="bi bi-clipboard-check me-2 text-brand"></i>
                        Derniers résultats
                    </h3>

                    @if($latestResults->isEmpty())
                        <div class="text-center py-3">
                            <i class="bi bi-bar-chart display-4 text-muted d-block mb-3"></i>
                            <p class="text-muted mb-0">Aucun résultat disponible pour le moment.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Apprenant</th>
                                        <th>Évaluation</th>
                                        <th class="text-center">Score</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($latestResults as $result)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $result->user->name }}</div>
                                                <div class="text-muted small">{{ $result->user->email }}</div>
                                            </td>
                                            <td class="text-muted small">{{ $result->quiz->title }}</td>
                                            <td class="text-center">
                                                @php
                                                    $score = round($result->score);
                                                    $cls   = $score >= 70 ? 'bg-primary' : 'bg-secondary';
                                                @endphp
                                                <span class="badge {{ $cls }}">{{ $score }}%</span>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $result->completed_at?->format('d/m/Y H:i') ?? '—' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- Colonne droite --}}
        <div class="col-lg-4">

            {{-- Actions rapides --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="h5 fw-bold mb-3">Actions rapides</h4>
                    <div class="d-grid gap-2">
                        <a href="{{ route('quizzes.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Créer une évaluation
                        </a>
                        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-journal-text me-2"></i>Mes évaluations
                        </a>
                        <a href="{{ route('participant.quizzes.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-clock me-2"></i>Passer un quiz
                        </a>
                    </div>
                </div>
            </div>

            {{-- Mes dernières participations --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="h5 fw-bold mb-3">
                        <i class="bi bi-person-check me-2 text-brand"></i>
                        Mes participations
                    </h4>

                    @if($myParticipations->isEmpty())
                        <p class="text-muted small mb-0">Vous n'avez encore passé aucun quiz.</p>
                    @else
                        @if($myAvgScore !== null)
                            <div class="mb-3 p-2 rounded" style="background:var(--brand-tint);">
                                <small class="text-muted">Mon score moyen</small>
                                <div class="fw-bold" style="color:var(--brand);">{{ $myAvgScore }}%</div>
                            </div>
                        @endif
                        <ul class="list-unstyled mb-0">
                            @foreach($myParticipations as $p)
                                <li class="py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <div class="fw-semibold small">{{ $p->quiz->title }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        @if($p->score !== null)
                                            <span class="badge bg-primary">{{ round($p->score) }}%</span>
                                        @else
                                            <span class="badge bg-secondary">En cours</span>
                                        @endif
                                        <small class="text-muted">{{ $p->created_at->format('d/m/Y') }}</small>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            {{-- Profil --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="h6 fw-bold mb-3">Mon profil</h5>
                    <div class="d-flex align-items-center mb-3">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" alt=""
                                 class="rounded-circle"
                                 style="width:48px;height:48px;object-fit:cover;">
                        @else
                            <span class="brand-avatar"
                                  style="width:48px;height:48px;font-size:1.25rem;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                        @endif
                        <div class="ms-3">
                            <strong>{{ Auth::user()->name }}</strong>
                            <div class="text-muted small">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary w-100 btn-sm">
                        <i class="bi bi-gear me-2"></i>Modifier le profil
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
