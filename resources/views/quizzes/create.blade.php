@extends('layouts.app')

@section('title', 'Créer une Nouvelle Évaluation')

@section('header', 'Créer une Nouvelle Évaluation')

@section('content')
<div class="container py-4">
    <!-- Navigation des quizzes -->
    <nav class="nav nav-pills nav-fill mb-4 bg-light p-3 rounded">
        <a class="nav-link" href="{{ route('quizzes.index') }}">
            <i class="bi bi-list-check me-2"></i>Mes Évaluations
        </a>
        <a class="nav-link active" href="#">
            <i class="bi bi-plus-circle me-2"></i>Nouvelle Évaluation
        </a>
        <a class="nav-link" href="{{ route('participant.quizzes.index') }}">
            <i class="bi bi-clock me-2"></i>Passer un Quiz
        </a>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Créer une nouvelle évaluation</h5>

                    <form method="POST" action="{{ route('quizzes.store') }}">
                        @csrf

                        <!-- Titre -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                <i class="bi bi-card-heading me-1"></i>Titre de l'évaluation *
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" 
                                   placeholder="Ex: Quiz JavaScript Avancé"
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
                                      class="form-control"
                                      placeholder="Décrivez votre évaluation...">{{ old('description') }}</textarea>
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
                                   value="{{ old('duration', 30) }}" 
                                   required>
                            <div class="form-text">
                                Durée totale allouée à chaque apprenant une fois qu'il démarre
                            </div>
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
                                           value="{{ old('starts_at') }}">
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
                                           value="{{ old('ends_at') }}">
                                    @error('ends_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Vide = aucune restriction de fin</div>
                                </div>
                            </div>
                            <div class="mt-3 p-3 rounded" style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                                <i class="bi bi-info-circle me-2" style="color:var(--brand);"></i>
                                <span class="small" style="color:var(--brand-dark);">
                                    Exemple : examen du 1 janvier de 10h00 a 12h00. La durée de <strong>30 min</strong>
                                    est le temps alloué à chaque apprenant une fois qu'il démarre dans ce créneau.
                                </span>
                            </div>
                        </div>

                        <!-- Visibilité -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-eye me-1"></i>Visibilité *
                            </label>

                            <div class="d-flex flex-column gap-2 mt-2">
                                <label class="d-flex align-items-start gap-3 p-3 border rounded cursor-pointer visibility-option"
                                       for="vis_draft" style="cursor:pointer;">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="radio" name="visibility" id="vis_draft" value="draft"
                                           {{ old('visibility', 'draft') === 'draft' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark text-muted"></i>
                                            Brouillon
                                        </div>
                                        <div class="text-muted small">Visible uniquement par vous. Non accessible aux apprenants.</div>
                                    </div>
                                </label>

                                <label class="d-flex align-items-start gap-3 p-3 border rounded cursor-pointer visibility-option"
                                       for="vis_public" style="cursor:pointer;">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="radio" name="visibility" id="vis_public" value="public"
                                           {{ old('visibility') === 'public' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi bi-globe2 text-brand"></i>
                                            Public
                                        </div>
                                        <div class="text-muted small">Visible par tous les apprenants connectés.</div>
                                    </div>
                                </label>

                                <label class="d-flex align-items-start gap-3 p-3 border rounded cursor-pointer visibility-option"
                                       for="vis_private" style="cursor:pointer;">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="radio" name="visibility" id="vis_private" value="private"
                                           {{ old('visibility') === 'private' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi bi-lock text-brand"></i>
                                            Privé - sur invitation
                                        </div>
                                        <div class="text-muted small">Uniquement les apprenants que vous invitez auront accès.</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Créer l'évaluation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection