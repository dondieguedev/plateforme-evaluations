@extends('layouts.app')

@section('title', 'Modifier l\'Évaluation : ' . $quiz->title)

@section('header', 'Modifier l\'Évaluation : ' . $quiz->title)

@section('content')
<div class="container py-4">
    <!-- Navigation des quizzes -->
    <nav class="nav nav-pills nav-fill mb-4 bg-light p-3 rounded">
        <a class="nav-link" href="{{ route('quizzes.index') }}">
            <i class="bi bi-list-check me-2"></i>Mes Évaluations
        </a>
        <a class="nav-link active" href="#">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a class="nav-link" href="{{ route('participant.quizzes.index') }}">
            <i class="bi bi-clock me-2"></i>Passer un Quiz
        </a>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Modifier l'évaluation</h5>

                    <form method="POST" action="{{ route('quizzes.update', $quiz) }}">
                        @csrf
                        @method('PUT')

                        <!-- Titre -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                <i class="bi bi-card-heading me-1"></i>Titre de l'évaluation *
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $quiz->title) }}" 
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                <i class="bi bi-text-paragraph me-1"></i>Description
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="3"
                                      class="form-control">{{ old('description', $quiz->description) }}</textarea>
                        </div>

                        <!-- Durée -->
                        <div class="mb-4">
                            <label for="duration" class="form-label fw-semibold">
                                <i class="bi bi-clock me-1"></i>Durée (en minutes) *
                            </label>
                            <input type="number" 
                                   name="duration" 
                                   id="duration" 
                                   min="1" 
                                   max="300"
                                   class="form-control @error('duration') is-invalid @enderror"
                                   value="{{ old('duration', $quiz->duration) }}" 
                                   required>
                            @error('duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fenetre de passage -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-calendar-range me-1"></i>Fenetre de passage (optionnel)
                            </label>
                            <p class="text-muted small mb-3">
                                Définissez le créneau pendant lequel les apprenants peuvent démarrer.
                                Hors de ce créneau, le démarrage est bloqué automatiquement.
                            </p>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="starts_at" class="form-label small fw-semibold">
                                        <i class="bi bi-calendar-check me-1"></i>Début de la fenetre
                                    </label>
                                    <input type="datetime-local" name="starts_at" id="starts_at"
                                           class="form-control @error('starts_at') is-invalid @enderror"
                                           value="{{ old('starts_at', $quiz->starts_at?->format('Y-m-d\TH:i')) }}">
                                    @error('starts_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Vide = aucune restriction de début</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="ends_at" class="form-label small fw-semibold">
                                        <i class="bi bi-calendar-x me-1"></i>Fin de la fenetre
                                    </label>
                                    <input type="datetime-local" name="ends_at" id="ends_at"
                                           class="form-control @error('ends_at') is-invalid @enderror"
                                           value="{{ old('ends_at', $quiz->ends_at?->format('Y-m-d\TH:i')) }}">
                                    @error('ends_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Vide = aucune restriction de fin</div>
                                </div>
                            </div>
                            @if($quiz->starts_at || $quiz->ends_at)
                                <div class="mt-3 p-3 rounded" style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                                    <i class="bi bi-calendar-check me-2" style="color:var(--brand);"></i>
                                    <span class="small fw-semibold" style="color:var(--brand-dark);">Créneau actuel :</span>
                                    <span class="small" style="color:var(--brand-dark);">
                                        {{ $quiz->starts_at?->format('d/m/Y H:i') ?? 'Aucun début' }}
                                        - {{ $quiz->ends_at?->format('d/m/Y H:i') ?? 'Aucune fin' }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Verrou -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-shield-lock me-1"></i>Controle d'acces
                            </label>
                            <div class="p-3 rounded border d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <div>
                                    <div class="fw-semibold">
                                        @if($quiz->is_locked)
                                            <i class="bi bi-lock-fill me-2" style="color:var(--neutral-text);"></i>
                                            Évaluation verrouillée
                                        @else
                                            <i class="bi bi-unlock me-2" style="color:var(--brand);"></i>
                                            Évaluation déverrouillée
                                        @endif
                                    </div>
                                    <div class="text-muted small">
                                        @if($quiz->is_locked)
                                            Les apprenants ne peuvent pas démarrer.
                                        @else
                                            Les apprenants peuvent démarrer (selon le créneau).
                                        @endif
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('quizzes.toggle-lock', $quiz) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $quiz->is_locked ? 'btn-primary' : 'btn-outline-secondary' }}">
                                        @if($quiz->is_locked)
                                            <i class="bi bi-unlock me-1"></i>Déverrouiller
                                        @else
                                            <i class="bi bi-lock me-1"></i>Verrouiller
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Visibilité -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-eye me-1"></i>Visibilité *
                            </label>

                            <div class="d-flex flex-column gap-2 mt-2">
                                <label class="d-flex align-items-start gap-3 p-3 border rounded visibility-option"
                                       for="vis_draft" style="cursor:pointer;">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="radio" name="visibility" id="vis_draft" value="draft"
                                           {{ old('visibility', $quiz->visibility) === 'draft' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark text-muted"></i>Brouillon
                                        </div>
                                        <div class="text-muted small">Visible uniquement par vous.</div>
                                    </div>
                                </label>

                                <label class="d-flex align-items-start gap-3 p-3 border rounded visibility-option"
                                       for="vis_public" style="cursor:pointer;">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="radio" name="visibility" id="vis_public" value="public"
                                           {{ old('visibility', $quiz->visibility) === 'public' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi bi-globe2 text-brand"></i>Public
                                        </div>
                                        <div class="text-muted small">Visible par tous les apprenants connectés.</div>
                                    </div>
                                </label>

                                <label class="d-flex align-items-start gap-3 p-3 border rounded visibility-option"
                                       for="vis_private" style="cursor:pointer;">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="radio" name="visibility" id="vis_private" value="private"
                                           {{ old('visibility', $quiz->visibility) === 'private' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi bi-lock text-brand"></i>Privé - sur invitation
                                        </div>
                                        <div class="text-muted small">Uniquement les apprenants invités auront accès.</div>
                                    </div>
                                </label>
                            </div>

                            @if($quiz->visibility === 'private')
                                <div class="mt-3">
                                    <a href="{{ route('quizzes.invitations', $quiz) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-person-plus me-1"></i>Gérer les invitations
                                        <span class="badge bg-primary ms-1">{{ $quiz->invitations()->count() }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection