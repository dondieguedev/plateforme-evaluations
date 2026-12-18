@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('header', 'Tableau de bord')

@push('styles')
<style>
.ep-kpi {
    background: #fff;
    border: 1px solid var(--neutral-border);
    border-radius: 12px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: box-shadow .2s;
}
.ep-kpi:hover { box-shadow: 0 4px 16px rgba(50,107,101,.08); }
.ep-kpi-icon {
    width: 52px; height: 52px; flex-shrink: 0;
    border-radius: 10px;
    background: var(--brand-tint);
    color: var(--brand);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
}
.ep-kpi-value { font-size: 1.75rem; font-weight: 800; color: var(--neutral-text); line-height: 1; }
.ep-kpi-label { font-size: .8rem; color: var(--neutral-text-soft); margin-top: .2rem; }

.ep-section-card {
    background: #fff;
    border: 1px solid var(--neutral-border);
    border-radius: 12px;
    overflow: hidden;
}
.ep-section-card .ep-card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--neutral-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}
.ep-section-card .ep-card-header h3 { margin: 0; font-size: 1rem; font-weight: 700; color: var(--neutral-text); }
.ep-section-card .ep-card-body { padding: 1.5rem; }

.ep-empty {
    text-align: center;
    padding: 2.5rem 1rem;
    color: var(--neutral-text-soft);
}
.ep-empty i { font-size: 2.5rem; display: block; margin-bottom: .75rem; opacity: .4; }

.ep-score-bar { height: 6px; border-radius: 3px; background: var(--neutral-border); overflow: hidden; }
.ep-score-bar-fill { height: 100%; background: var(--brand); border-radius: 3px; }

.ep-avatar-sm {
    width: 36px; height: 36px; border-radius: 50%;
    background: var(--brand); color: #fff;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .85rem; font-weight: 700; flex-shrink: 0;
    object-fit: cover;
}
</style>
@endpush

@section('content')
<div class="container py-4 py-lg-5">

    {{-- ── KPI Cards ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="ep-kpi">
                <div class="ep-kpi-icon"><i class="bi bi-journal-text"></i></div>
                <div>
                    <div class="ep-kpi-value">{{ $totalQuizzes }}</div>
                    <div class="ep-kpi-label">{{ $totalQuizzes <= 1 ? 'Évaluation' : 'Évaluations' }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ep-kpi">
                <div class="ep-kpi-icon"><i class="bi bi-people"></i></div>
                <div>
                    <div class="ep-kpi-value">{{ $totalParticipants }}</div>
                    <div class="ep-kpi-label">{{ $totalParticipants <= 1 ? 'Participation' : 'Participations' }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ep-kpi">
                <div class="ep-kpi-icon"><i class="bi bi-graph-up"></i></div>
                <div>
                    <div class="ep-kpi-value">{{ $avgScore !== null ? $avgScore.'%' : '-' }}</div>
                    <div class="ep-kpi-label">Score moyen</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ep-kpi">
                <div class="ep-kpi-icon"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="ep-kpi-value">{{ $avgDuration !== null ? $avgDuration.'mn' : '-' }}</div>
                    <div class="ep-kpi-label">Temps moyen</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Contenu principal ── --}}
    <div class="row g-4">

        {{-- Colonne principale (8/12) --}}
        <div class="col-12 col-lg-8">

            {{-- Mes évaluations récentes --}}
            <div class="ep-section-card mb-4">
                <div class="ep-card-header">
                    <h3><i class="bi bi-journal-text me-2" style="color:var(--brand);"></i>Mes évaluations récentes</h3>
                    <a href="{{ route('quizzes.index') }}" class="btn btn-outline-primary btn-sm flex-shrink-0">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if($recentQuizzes->isEmpty())
                    <div class="ep-empty">
                        <i class="bi bi-clipboard"></i>
                        <p class="mb-3">Aucune évaluation publiée pour le moment.</p>
                        <a href="{{ route('quizzes.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>Créer ma première évaluation
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:.875rem;">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:160px;">Titre</th>
                                    <th class="text-center" style="width:80px;">Questions</th>
                                    <th class="text-center" style="width:100px;">Participants</th>
                                    <th class="text-center" style="width:90px;">Visibilité</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentQuizzes as $quiz)
                                    <tr>
                                        <td>
                                            <a href="{{ route('quizzes.questions', $quiz) }}"
                                               class="fw-semibold text-decoration-none"
                                               style="color:var(--neutral-text);">
                                                {{ Str::limit($quiz->title, 36) }}
                                            </a>
                                            <div class="text-muted" style="font-size:.75rem;">{{ $quiz->duration }} min</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge" style="background:var(--neutral-surface-alt);color:var(--neutral-text);">{{ $quiz->questions_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($quiz->participations_count > 0)
                                                <a href="{{ route('quizzes.participations', $quiz) }}"
                                                   class="badge text-decoration-none"
                                                   style="background:var(--brand);color:#fff;">
                                                    {{ $quiz->participations_count }}
                                                </a>
                                            @else
                                                <span class="text-muted" style="font-size:.8rem;">0</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($quiz->visibility === 'public')
                                                <span class="badge" style="background:var(--brand-tint);color:var(--brand);">
                                                    <i class="bi bi-globe2 me-1"></i>Public
                                                </span>
                                            @elseif($quiz->visibility === 'private')
                                                <span class="badge" style="background:var(--neutral-surface-alt);color:var(--neutral-text-soft);">
                                                    <i class="bi bi-lock me-1"></i>Privé
                                                </span>
                                            @else
                                                <span class="badge" style="background:var(--neutral-surface-alt);color:var(--neutral-text-soft);">Brouillon</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Derniers résultats --}}
            <div class="ep-section-card">
                <div class="ep-card-header">
                    <h3><i class="bi bi-clipboard-check me-2" style="color:var(--brand);"></i>Derniers résultats</h3>
                </div>

                @if($latestResults->isEmpty())
                    <div class="ep-empty">
                        <i class="bi bi-bar-chart"></i>
                        <p class="mb-0">Aucun résultat disponible pour le moment.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:.875rem;">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:140px;">Apprenant</th>
                                    <th style="min-width:130px;">Évaluation</th>
                                    <th class="text-center" style="width:100px;">Score</th>
                                    <th style="width:120px;">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestResults as $r)
                                    @php $s = round($r->score); @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($r->user->avatar)
                                                    <img src="{{ $r->user->avatar }}" class="ep-avatar-sm" alt="">
                                                @else
                                                    <span class="ep-avatar-sm">{{ strtoupper(substr($r->user->name,0,1)) }}</span>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $r->user->name }}</div>
                                                    <div class="text-muted" style="font-size:.72rem;">{{ $r->user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted">{{ Str::limit($r->quiz->title, 28) }}</td>
                                        <td class="text-center">
                                            <div class="fw-bold mb-1" style="color:{{ $s >= 70 ? 'var(--brand)' : 'var(--neutral-text-soft)' }};">{{ $s }}%</div>
                                            <div class="ep-score-bar" style="width:60px;margin:auto;">
                                                <div class="ep-score-bar-fill" style="width:{{ $s }}%;background:{{ $s >= 70 ? 'var(--brand)' : 'var(--neutral-text-soft)' }};"></div>
                                            </div>
                                        </td>
                                        <td class="text-muted" style="font-size:.8rem;">
                                            {{ $r->completed_at?->format('d/m/Y') ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

        {{-- Colonne latérale (4/12) --}}
        <div class="col-12 col-lg-4">

            {{-- Profil rapide --}}
            <div class="ep-section-card mb-4">
                <div class="ep-card-body" style="padding:1.25rem 1.5rem;">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" class="ep-avatar-sm" style="width:48px;height:48px;" alt="">
                        @else
                            <span class="ep-avatar-sm" style="width:48px;height:48px;font-size:1.1rem;">
                                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate" style="color:var(--neutral-text);">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size:.78rem;">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-person me-1"></i>Mon Profil
                    </a>
                </div>
            </div>

            {{-- Actions rapides --}}
            <div class="ep-section-card mb-4">
                <div class="ep-card-header"><h3>Actions rapides</h3></div>
                <div class="ep-card-body" style="padding:1rem 1.25rem;">
                    <div class="d-grid gap-2">
                        <a href="{{ route('quizzes.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-2"></i>Créer une évaluation
                        </a>
                        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-journal-text me-2"></i>Mes évaluations
                        </a>
                        <a href="{{ route('participant.quizzes.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-clock me-2"></i>Passer un quiz
                        </a>
                    </div>
                </div>
            </div>

            {{-- Mes participations --}}
            <div class="ep-section-card">
                <div class="ep-card-header">
                    <h3><i class="bi bi-person-check me-2" style="color:var(--brand);"></i>Mes participations</h3>
                    @if($myAvgScore !== null)
                        <span class="badge flex-shrink-0" style="background:var(--brand-tint);color:var(--brand);font-size:.75rem;">
                            Moy. {{ $myAvgScore }}%
                        </span>
                    @endif
                </div>

                @if($myParticipations->isEmpty())
                    <div class="ep-empty" style="padding:1.5rem;">
                        <i class="bi bi-clipboard" style="font-size:1.75rem;"></i>
                        <p class="mb-0 small">Aucun quiz passé.</p>
                    </div>
                @else
                    <ul class="list-unstyled mb-0 px-3 py-2">
                        @foreach($myParticipations as $p)
                            <li class="py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                                style="border-color:var(--neutral-border)!important;">
                                <div class="fw-semibold small text-truncate" style="color:var(--neutral-text);">{{ $p->quiz->title }}</div>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    @if($p->score !== null)
                                        <span style="font-size:.8rem;font-weight:700;color:var(--brand);">{{ round($p->score) }}%</span>
                                    @else
                                        <span class="badge" style="background:var(--neutral-surface-alt);color:var(--neutral-text-soft);font-size:.72rem;">En cours</span>
                                    @endif
                                    <span class="text-muted" style="font-size:.75rem;">{{ $p->created_at->format('d/m/Y') }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
