@extends('layouts.app')

@section('title', 'Mes Évaluations')

@section('header', 'Mes Évaluations')

@section('content')
<div class="container py-4">
    <!-- Navigation des quizzes -->
    <nav class="nav nav-pills nav-fill mb-4 bg-light p-3 rounded">
        <a class="nav-link active" href="{{ route('quizzes.index') }}">
            <i class="bi bi-list-check me-2"></i>Mes Évaluations
        </a>
        <a class="nav-link" href="{{ route('participant.quizzes.index') }}">
            <i class="bi bi-clock me-2"></i>Passer un Quiz
        </a>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
        <div class="d-flex justify-content-between align-items-start align-items-sm-center mb-4 flex-wrap gap-2">
            <h5 class="card-title mb-0">Liste de vos évaluations</h5>
            <a href="{{ route('quizzes.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-2"></i>Nouvelle Évaluation
            </a>
        </div>

            @if($quizzes->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-clipboard display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune évaluation créée</h5>
                    <p class="text-muted">Commencez par créer votre première évaluation.</p>
                    <a href="{{ route('quizzes.create') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-2"></i>Créer ma première évaluation
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Titre</th>
                                <th>Durée</th>
                                <th>Questions</th>
                                <th>Participants</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quizzes as $quiz)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $quiz->title }}</div>
                                        @if($quiz->description)
                                            <div class="text-muted small mt-1">
                                                {{ Str::limit($quiz->description, 50) }}
                                            </div>
                                        @endif
                                        @if($quiz->user_id !== auth()->id())
                                            <span class="badge mt-1" style="background:var(--brand-tint);color:var(--brand);font-size:.7rem;">
                                                <i class="bi bi-person-badge me-1"></i>Surveillant
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $quiz->duration }} min
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $quiz->questions_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($quiz->participations_count > 0)
                                            <a href="{{ route('quizzes.participations', $quiz) }}" 
                                               class="badge bg-primary text-decoration-none">
                                                {{ $quiz->participations_count }} participants
                                            </a>
                                        @else
                                            <span class="badge bg-secondary">0 participant</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $visibilityConfig = [
                                                'draft'   => ['label' => 'Brouillon', 'icon' => 'bi-file-earmark', 'class' => 'bg-secondary'],
                                                'public'  => ['label' => 'Public',    'icon' => 'bi-globe2',       'class' => 'bg-primary'],
                                                'private' => ['label' => 'Privé',     'icon' => 'bi-lock',         'class' => 'bg-secondary'],
                                            ];
                                            $vis = $visibilityConfig[$quiz->visibility] ?? $visibilityConfig['draft'];
                                        @endphp
                                        <span class="badge {{ $vis['class'] }}">
                                            <i class="bi {{ $vis['icon'] }} me-1"></i>{{ $vis['label'] }}
                                        </span>
                                        @if($quiz->is_locked)
                                            <span class="badge bg-danger d-block mt-1" style="background:var(--neutral-text)!important;">
                                                <i class="bi bi-lock-fill me-1"></i>Verrouillé
                                            </span>
                                        @elseif($quiz->starts_at || $quiz->ends_at)
                                            <span class="badge d-block mt-1" style="background:var(--brand-tint);color:var(--brand);font-size:.7rem;">
                                                <i class="bi bi-calendar-range me-1"></i>Créneau défini
                                            </span>
                                        @endif
                                        @if($quiz->randomize_questions)
                                            <span class="badge d-block mt-1" style="background:var(--neutral-surface-alt);color:var(--neutral-text-soft);font-size:.7rem;">
                                                <i class="bi bi-shuffle me-1"></i>Aléatoire
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('quizzes.participations', $quiz) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Participants">
                                                <i class="bi bi-people"></i>
                                            </a>
                                            <a href="{{ route('quizzes.questions', $quiz) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Questions">
                                                <i class="bi bi-question-circle"></i>
                                            </a>
                                            @if($quiz->visibility === 'private')
                                                <a href="{{ route('quizzes.invitations', $quiz) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Invitations apprenants">
                                                    <i class="bi bi-person-plus"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('quizzes.collaborators', $quiz) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Surveillants">
                                                <i class="bi bi-person-badge"></i>
                                            </a>
                                            {{-- Bouton verrou rapide --}}
                                            <form method="POST" action="{{ route('quizzes.toggle-lock', $quiz) }}" class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm {{ $quiz->is_locked ? 'btn-primary' : 'btn-outline-primary' }}"
                                                        title="{{ $quiz->is_locked ? 'Déverrouiller' : 'Verrouiller' }}">
                                                    <i class="bi {{ $quiz->is_locked ? 'bi-unlock' : 'bi-lock' }}"></i>
                                                </button>
                                            </form>
                                            <a href="{{ route('quizzes.edit', $quiz) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    onclick="confirmDelete('{{ route('quizzes.destroy', $quiz) }}', '{{ $quiz->title }}')"
                                                    title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($quizzes->hasPages())
                    <div class="mt-4">
                        {{ $quizzes->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<script>
function confirmDelete(url, title) {
    if (confirm(`Êtes-vous sûr de vouloir supprimer l'évaluation "${title}" ?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection