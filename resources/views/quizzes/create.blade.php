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

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Erreurs :</strong>
                            <ul class="mb-0 mt-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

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

                        <!-- Options d'évaluation -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-sliders me-1"></i>Options de l'évaluation
                            </label>

                            <div class="d-flex flex-column gap-3 mt-2">
                                <div class="d-flex align-items-start gap-3 p-3 border rounded">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="checkbox" name="auto_grade" id="auto_grade" value="1"
                                           {{ old('auto_grade') ? 'checked' : '' }}>
                                    <label for="auto_grade" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-check2-circle me-2" style="color:var(--brand);"></i>Correction et note automatiques
                                        </div>
                                        <div class="text-muted small">
                                            Les QCM sont corrigés automatiquement et l'apprenant voit sa note immédiatement apres soumission.
                                        </div>
                                    </label>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 border rounded">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="checkbox" name="exam_mode" id="exam_mode" value="1"
                                           {{ old('exam_mode') ? 'checked' : '' }}>
                                    <label for="exam_mode" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-camera-video me-2" style="color:var(--brand);"></i>Mode examen - surveillance stricte
                                        </div>
                                        <div class="text-muted small">
                                            Plein écran obligatoire, detection de quitter l'écran, blocage automatique apres violations répétées.
                                        </div>
                                    </label>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 border rounded">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="checkbox" name="zero_on_cheat" id="zero_on_cheat" value="1"
                                           {{ old('zero_on_cheat') ? 'checked' : '' }}>
                                    <label for="zero_on_cheat" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-x-circle me-2 text-muted"></i>Note 0 en cas de triche detectée
                                        </div>
                                        <div class="text-muted small">
                                            Si le seuil de violations est atteint, la note finale est automatiquement mise à 0.
                                        </div>
                                    </label>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 border rounded">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="checkbox" name="randomize_questions" id="randomize_questions" value="1"
                                           {{ old('randomize_questions') ? 'checked' : '' }}>
                                    <label for="randomize_questions" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-shuffle me-2" style="color:var(--brand);"></i>Questions aléatoires
                                        </div>
                                        <div class="text-muted small">
                                            Les questions s'affichent dans un ordre aléatoire différent pour chaque apprenant. L'ordre est fixé dès le démarrage et ne change pas si l'apprenant reprend.
                                        </div>
                                    </label>
                                </div>

                                {{-- Politique de note finale --}}
                                <div class="p-3 border rounded">
                                    <label for="score_policy" class="form-label fw-semibold small mb-2">
                                        <i class="bi bi-trophy me-1"></i>Note finale (en cas de plusieurs tentatives)
                                    </label>
                                    <select name="score_policy" id="score_policy" class="form-select">
                                        <option value="best"    {{ old('score_policy','best') === 'best'    ? 'selected' : '' }}>Meilleure note</option>
                                        <option value="worst"   {{ old('score_policy','best') === 'worst'   ? 'selected' : '' }}>Note la plus faible</option>
                                        <option value="average" {{ old('score_policy','best') === 'average' ? 'selected' : '' }}>Moyenne des tentatives</option>
                                        <option value="last"    {{ old('score_policy','best') === 'last'    ? 'selected' : '' }}>Dernière tentative uniquement</option>
                                    </select>
                                    <div class="form-text">S'applique lorsque l'apprenant a effectué plusieurs tentatives.</div>
                                </div>

                                {{-- Nombre de tentatives --}}
                                <div class="p-3 border rounded">
                                    <label for="max_attempts" class="form-label fw-semibold small mb-2">
                                        <i class="bi bi-arrow-repeat me-1"></i>Nombre max de tentatives par apprenant
                                    </label>
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="number" name="max_attempts" id="max_attempts"
                                               class="form-control" style="max-width:120px;"
                                               min="1" max="20"
                                               value="{{ old('max_attempts') }}"
                                               placeholder="Illimité">
                                        <span class="text-muted small">Laisser vide = tentatives illimitées</span>
                                    </div>
                                    @error('max_attempts')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Questions par tentative --}}
                                <div class="p-3 border rounded" id="qpa-section">
                                    <label for="questions_per_attempt" class="form-label fw-semibold small mb-2">
                                        <i class="bi bi-list-ol me-1"></i>Nombre de questions par tentative
                                    </label>
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="number" name="questions_per_attempt" id="questions_per_attempt"
                                               class="form-control" style="max-width:120px;"
                                               min="1"
                                               value="{{ old('questions_per_attempt') }}"
                                               placeholder="Toutes">
                                        <span class="text-muted small">Laisser vide = toutes les questions. Ex: 20 sur 50.</span>
                                    </div>
                                    @error('questions_per_attempt')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="p-3 border rounded">
                                    <label for="max_violations" class="form-label fw-semibold small mb-2">
                                        <i class="bi bi-exclamation-triangle me-1"></i>Nombre de violations tolérées avant blocage
                                    </label>
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="range" name="max_violations" id="max_violations"
                                               class="form-range flex-grow-1"
                                               min="1" max="10" value="{{ old('max_violations', 3) }}"
                                               oninput="document.getElementById('violations_val').textContent = this.value">
                                        <span id="violations_val" class="badge fw-bold"
                                              style="background:var(--brand);min-width:40px;font-size:.9rem;">{{ old('max_violations', 3) }}</span>
                                    </div>
                                    <div class="form-text">0 violation = tolérance zéro (bloque dès le premier écart)</div>
                                </div>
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