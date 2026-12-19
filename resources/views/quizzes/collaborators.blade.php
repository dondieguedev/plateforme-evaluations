@extends('layouts.app')

@section('title', 'Surveillants — ' . $quiz->title)

@section('content')
<div class="container py-4">

    {{-- Navigation --}}
    <nav class="nav nav-pills nav-fill mb-4 bg-light p-3 rounded">
        <a class="nav-link" href="{{ route('quizzes.index') }}">
            <i class="bi bi-list-check me-2"></i>Mes Evaluations
        </a>
        <a class="nav-link" href="{{ route('quizzes.edit', $quiz) }}">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a class="nav-link active" href="#">
            <i class="bi bi-person-badge me-2"></i>Surveillants
        </a>
        <a class="nav-link" href="{{ route('quizzes.participations', $quiz) }}">
            <i class="bi bi-people me-2"></i>Participants
        </a>
    </nav>

    {{-- Titre --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold">{{ $quiz->title }}</h4>
            <span class="badge" style="background:var(--brand-tint);color:var(--brand);">
                <i class="bi bi-person-badge me-1"></i>Gestion des surveillants
            </span>
        </div>
        <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>

    {{-- Alertes --}}
    @foreach(['success','warning','error'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type === 'error' ? 'danger' : ($type === 'warning' ? 'warning' : 'primary') }} alert-dismissible fade show">
                <i class="bi bi-{{ $type === 'error' ? 'x-circle' : ($type === 'warning' ? 'exclamation-triangle' : 'check-circle') }} me-2"></i>
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    <div class="row g-4">

        {{-- Formulaire invitation --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-1">
                        <i class="bi bi-person-plus me-2" style="color:var(--brand);"></i>Inviter un surveillant
                    </h5>
                    <p class="text-muted small mb-4">
                        Le surveillant aura acces a toutes les fonctions de gestion :
                        voir les participants, corriger les copies, valider les notes,
                        consulter les enregistrements.
                    </p>

                    <form method="POST" action="{{ route('quizzes.collaborators.store', $quiz) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Adresse email</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="surveillant@exemple.com"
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

                    <div class="mt-4 p-3 rounded" style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                        <div class="fw-semibold small mb-1" style="color:var(--brand);">
                            <i class="bi bi-info-circle me-1"></i>Droits accordes
                        </div>
                        <ul class="mb-0 small text-muted ps-3">
                            <li>Voir la liste des participants</li>
                            <li>Consulter les reponses de chaque apprenant</li>
                            <li>Corriger et noter les copies</li>
                            <li>Valider les corrections</li>
                            <li>Acceder aux enregistrements video/audio</li>
                            <li>Modifier les parametres de l'evaluation</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Liste des surveillants --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-people me-2" style="color:var(--brand);"></i>Surveillants invites
                        </h5>
                        <span class="badge" style="background:var(--brand);color:#fff;">{{ $collaborators->count() }}</span>
                    </div>

                    @if($collaborators->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-person-badge" style="font-size:3rem;color:var(--neutral-border);display:block;margin-bottom:.75rem;"></i>
                            <p class="text-muted mb-0">Aucun surveillant invite pour le moment.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Email</th>
                                        <th>Statut</th>
                                        <th>Invite par</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($collaborators as $collab)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $collab->email }}</div>
                                                @if($collab->user)
                                                    <div class="text-muted small">{{ $collab->user->name }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($collab->isAccepted())
                                                    <span class="badge" style="background:var(--brand);color:#fff;">
                                                        <i class="bi bi-check-circle me-1"></i>Actif
                                                    </span>
                                                @else
                                                    <span class="badge" style="background:var(--neutral-surface-alt);color:var(--neutral-text-soft);">
                                                        <i class="bi bi-clock me-1"></i>En attente
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">
                                                {{ $collab->invitedBy->name ?? 'N/A' }}
                                            </td>
                                            <td class="text-end">
                                                {{-- Renvoyer --}}
                                                <form method="POST"
                                                      action="{{ route('quizzes.collaborators.resend', [$quiz, $collab]) }}"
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
                                                      action="{{ route('quizzes.collaborators.destroy', [$quiz, $collab]) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Revoquer l\'acces de {{ $collab->email }} ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-primary"
                                                            title="Revoquer l'acces">
                                                        <i class="bi bi-person-x"></i>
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
