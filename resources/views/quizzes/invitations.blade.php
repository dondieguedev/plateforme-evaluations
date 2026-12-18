@extends('layouts.app')

@section('title', 'Invitations - ' . $quiz->title)

@section('content')
<div class="container py-4">

    {{-- Navigation --}}
    <nav class="nav nav-pills nav-fill mb-4 bg-light p-3 rounded">
        <a class="nav-link" href="{{ route('quizzes.index') }}">
            <i class="bi bi-list-check me-2"></i>Mes Évaluations
        </a>
        <a class="nav-link" href="{{ route('quizzes.edit', $quiz) }}">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a class="nav-link active" href="#">
            <i class="bi bi-person-plus me-2"></i>Invitations
        </a>
        <a class="nav-link" href="{{ route('quizzes.questions', $quiz) }}">
            <i class="bi bi-question-circle me-2"></i>Questions
        </a>
    </nav>

    {{-- Titre --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold">{{ $quiz->title }}</h4>
            <span class="badge bg-secondary">
                <i class="bi bi-lock me-1"></i>Évaluation privée
            </span>
        </div>
        <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert alert-primary alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Colonne gauche : formulaires d'invitation --}}
        <div class="col-lg-5">

            {{-- Invitation par email unique --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-1">
                        <i class="bi bi-envelope me-2"></i>Inviter par email
                    </h5>
                    <p class="text-muted small mb-3">Une invitation sera envoyée automatiquement par email.</p>

                    <form method="POST" action="{{ route('quizzes.invitations.store', $quiz) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Adresse email</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="apprenant@exemple.com"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-2"></i>Envoyer l'invitation
                        </button>
                    </form>
                </div>
            </div>

            {{-- Import Excel --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title mb-1">
                        <i class="bi bi-file-earmark-spreadsheet me-2"></i>Import Excel / CSV
                    </h5>
                    <p class="text-muted small mb-3">
                        Importez plusieurs apprenants à la fois. Les adresses email sont
                        <strong>détectées automatiquement</strong>, quelle que soit la colonne ou le nom de l'en-tête.
                    </p>

                    <form method="POST"
                          action="{{ route('quizzes.invitations.import', $quiz) }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="file" class="form-label fw-semibold">Fichier (.xlsx, .xls, .csv)</label>
                            <input type="file"
                                   name="file"
                                   id="file"
                                   class="form-control @error('file') is-invalid @enderror"
                                   accept=".xlsx,.xls,.csv,.txt"
                                   required>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Info --}}
                        <div class="alert alert-primary p-2 mb-3" style="font-size:0.8rem;">
                            <i class="bi bi-info-circle me-1"></i>
                            Aucun format imposé : toutes les feuilles et toutes les colonnes sont analysées.
                            Vous pourrez <strong>vérifier la liste des emails</strong> avant l'envoi.
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-eye me-2"></i>Analyser et prévisualiser
                        </button>
                    </form>
                </div>
            </div>

        </div>

        {{-- Colonne droite : liste des invitations --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-people me-2"></i>Apprenants invités
                        </h5>
                        <span class="badge bg-primary">{{ $invitations->count() }}</span>
                    </div>

                    @if($invitations->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-person-plus display-4 text-muted mb-3 d-block"></i>
                            <p class="text-muted">Aucun apprenant invité pour le moment.</p>
                            <p class="text-muted small">Utilisez le formulaire ci-contre pour envoyer des invitations.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Email</th>
                                        <th>Statut</th>
                                        <th>Invité le</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invitations as $invitation)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $invitation->email }}</div>
                                                @if($invitation->user)
                                                    <div class="text-muted small">{{ $invitation->user->name }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($invitation->isAccepted())
                                                    <span class="badge bg-primary">
                                                        <i class="bi bi-check-circle me-1"></i>Connecté
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-clock me-1"></i>En attente
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">
                                                {{ $invitation->created_at->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="text-end">
                                                {{-- Renvoyer --}}
                                                <form method="POST"
                                                      action="{{ route('quizzes.invitations.resend', [$quiz, $invitation]) }}"
                                                      class="d-inline">
                                                    @csrf
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-primary"
                                                            title="Renvoyer l'invitation">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                </form>
                                                {{-- Supprimer --}}
                                                <form method="POST"
                                                      action="{{ route('quizzes.invitations.destroy', [$quiz, $invitation]) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Supprimer l\'invitation de {{ $invitation->email }} ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-primary"
                                                            title="Supprimer l'invitation">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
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

    </div>
</div>
@endsection