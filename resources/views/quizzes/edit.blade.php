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

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" id="form-errors">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Impossible d'enregistrer. Veuillez corriger :</strong>
                            <ul class="mb-0 mt-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- ===== FORMULAIRE PRINCIPAL ===== --}}
                    <form method="POST" action="{{ route('quizzes.update', $quiz) }}" id="quiz-edit-form">
                        @csrf
                        @method('PUT')

                        <!-- Titre -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                <i class="bi bi-card-heading me-1"></i>Titre de l'évaluation *
                            </label>
                            <input type="text" name="title" id="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $quiz->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                <i class="bi bi-text-paragraph me-1"></i>Description
                            </label>
                            <textarea name="description" id="description" rows="3"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $quiz->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Durée -->
                        <div class="mb-4">
                            <label for="duration" class="form-label fw-semibold">
                                <i class="bi bi-clock me-1"></i>Durée (en minutes) *
                            </label>
                            <input type="number" name="duration" id="duration" min="1" max="300"
                                   class="form-control @error('duration') is-invalid @enderror"
                                   value="{{ old('duration', $quiz->duration) }}" required>
                            @error('duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fenêtre de passage -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-calendar-range me-1"></i>Fenêtre de passage (optionnel)
                            </label>
                            <p class="text-muted small mb-3">
                                Définissez le créneau pendant lequel les apprenants peuvent démarrer.
                                Hors de ce créneau, le démarrage est bloqué automatiquement.
                            </p>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="starts_at" class="form-label small fw-semibold">
                                        <i class="bi bi-calendar-check me-1"></i>Début de la fenêtre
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
                                        <i class="bi bi-calendar-x me-1"></i>Fin de la fenêtre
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

                        <!-- Verrou (le bouton est relié au formulaire séparé via form="lock-form") -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-shield-lock me-1"></i>Contrôle d'accès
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
                                <button type="submit" form="lock-form"
                                        class="btn btn-sm {{ $quiz->is_locked ? 'btn-primary' : 'btn-outline-secondary' }}">
                                    @if($quiz->is_locked)
                                        <i class="bi bi-unlock me-1"></i>Déverrouiller
                                    @else
                                        <i class="bi bi-lock me-1"></i>Verrouiller
                                    @endif
                                </button>
                            </div>
                        </div>

                        <!-- Visibilité -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-eye me-1"></i>Visibilité *
                            </label>

                            @php $currentVisibility = old('visibility', $quiz->visibility ?: 'draft'); @endphp

                            <div class="d-flex flex-column gap-2 mt-2">
                                <label class="d-flex align-items-start gap-3 p-3 border rounded visibility-option"
                                       for="vis_draft" style="cursor:pointer;">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="radio" name="visibility" id="vis_draft" value="draft"
                                           {{ $currentVisibility === 'draft' ? 'checked' : '' }}>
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
                                           {{ $currentVisibility === 'public' ? 'checked' : '' }}>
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
                                           {{ $currentVisibility === 'private' ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi bi-lock text-brand"></i>Privé - sur invitation
                                        </div>
                                        <div class="text-muted small">Uniquement les apprenants invités auront accès.</div>
                                    </div>
                                </label>
                            </div>
                            @error('visibility')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            @if($quiz->visibility === 'private')
                                <div class="mt-3">
                                    <a href="{{ route('quizzes.invitations', $quiz) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-person-plus me-1"></i>Gérer les invitations
                                        <span class="badge bg-primary ms-1">{{ $quiz->invitations()->count() }}</span>
                                    </a>
                                </div>
                            @endif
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
                                           {{ old('auto_grade', $quiz->auto_grade) ? 'checked' : '' }}>
                                    <label for="auto_grade" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-check2-circle me-2" style="color:var(--brand);"></i>Correction et note automatiques
                                        </div>
                                        <div class="text-muted small">
                                            Les QCM sont corrigés automatiquement. L'apprenant voit sa note immédiatement après soumission.
                                        </div>
                                    </label>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 border rounded">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="checkbox" name="exam_mode" id="exam_mode" value="1"
                                           {{ old('exam_mode', $quiz->exam_mode) ? 'checked' : '' }}>
                                    <label for="exam_mode" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-camera-video me-2" style="color:var(--brand);"></i>Mode examen - surveillance stricte
                                        </div>
                                        <div class="text-muted small">
                                            Plein écran obligatoire, détection de sortie de l'écran, blocage automatique après violations.
                                        </div>
                                    </label>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 border rounded">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="checkbox" name="zero_on_cheat" id="zero_on_cheat" value="1"
                                           {{ old('zero_on_cheat', $quiz->zero_on_cheat) ? 'checked' : '' }}>
                                    <label for="zero_on_cheat" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-x-circle me-2 text-muted"></i>Note 0 en cas de triche détectée
                                        </div>
                                        <div class="text-muted small">
                                            Si le seuil de violations est atteint, la note finale est automatiquement mise à 0.
                                        </div>
                                    </label>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 border rounded">
                                    <input class="form-check-input mt-1 flex-shrink-0"
                                           type="checkbox" name="randomize_questions" id="randomize_questions" value="1"
                                           {{ old('randomize_questions', $quiz->randomize_questions) ? 'checked' : '' }}>
                                    <label for="randomize_questions" class="mb-0" style="cursor:pointer;">
                                        <div class="fw-semibold">
                                            <i class="bi bi-shuffle me-2" style="color:var(--brand);"></i>Questions aléatoires
                                        </div>
                                        <div class="text-muted small">
                                            Ordre différent à chaque tentative. Une question n'apparaît qu'une seule fois par tentative.
                                        </div>
                                    </label>
                                </div>

                                {{-- Politique de note finale --}}
                                <div class="p-3 border rounded">
                                    <label for="score_policy" class="form-label fw-semibold small mb-2">
                                        <i class="bi bi-trophy me-1"></i>Note finale (en cas de plusieurs tentatives)
                                    </label>
                                    <select name="score_policy" id="score_policy" class="form-select">
                                        @foreach(['best'=>'Meilleure note','worst'=>'Note la plus faible','average'=>'Moyenne des tentatives','last'=>'Dernière tentative uniquement'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('score_policy', $quiz->score_policy ?? 'best') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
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
                                               class="form-control @error('max_attempts') is-invalid @enderror"
                                               style="max-width:120px;" min="1" max="20"
                                               value="{{ old('max_attempts', $quiz->max_attempts) }}"
                                               placeholder="Illimité">
                                        <span class="text-muted small">Vide = illimitées</span>
                                    </div>
                                    @error('max_attempts')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Questions par tentative --}}
                                <div class="p-3 border rounded">
                                    <label for="questions_per_attempt" class="form-label fw-semibold small mb-2">
                                        <i class="bi bi-list-ol me-1"></i>Nombre de questions par tentative
                                    </label>
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="number" name="questions_per_attempt" id="questions_per_attempt"
                                               class="form-control @error('questions_per_attempt') is-invalid @enderror"
                                               style="max-width:120px;" min="1"
                                               value="{{ old('questions_per_attempt', $quiz->questions_per_attempt) }}"
                                               placeholder="Toutes">
                                        <span class="text-muted small">Vide = toutes. Ex: 20 tirées sur 50.</span>
                                    </div>
                                    @error('questions_per_attempt')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Violations tolérées --}}
                                <div class="p-3 border rounded">
                                    <label for="max_violations" class="form-label fw-semibold small mb-2">
                                        <i class="bi bi-exclamation-triangle me-1"></i>Violations tolérées avant blocage
                                    </label>
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="range" name="max_violations" id="max_violations"
                                               class="form-range flex-grow-1" min="1" max="10"
                                               value="{{ old('max_violations', $quiz->max_violations ?? 3) }}"
                                               oninput="document.getElementById('violations_val').textContent = this.value">
                                        <span id="violations_val" class="badge fw-bold"
                                              style="background:var(--brand);min-width:40px;font-size:.9rem;">{{ old('max_violations', $quiz->max_violations ?? 3) }}</span>
                                    </div>
                                    @error('max_violations')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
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
                    {{-- ===== FIN FORMULAIRE PRINCIPAL ===== --}}

                    {{-- Formulaire de verrouillage : SÉPARÉ, jamais imbriqué --}}
                    <form method="POST" action="{{ route('quizzes.toggle-lock', $quiz) }}" id="lock-form" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var box = document.getElementById('form-errors');
        if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
</script>
@endif
@endsection