@extends('layouts.app')

@section('title', $quiz->title)

@section('header', $quiz->title)

@section('content')
<div class="container py-4">
    <!-- Navigation -->
    <nav class="nav nav-pills nav-fill mb-4 bg-light p-3 rounded">
        <a class="nav-link" href="{{ route('participant.quizzes.index') }}">
            <i class="bi bi-arrow-left me-2"></i>Retour aux quizzes
        </a>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-x-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <!-- En-tête du quiz -->
            <div class="mb-5">
                <h2 class="card-title mb-3">{{ $quiz->title }}</h2>
                
                @if($quiz->description)
                    <div class="mb-4">
                        <p class="text-muted">{{ $quiz->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Informations du quiz -->
            <div class="row g-3 mb-5 quiz-info-cards">
                <div class="col-12 col-sm-4">
                    <div class="card border rounded h-100" style="background:var(--brand-tint);border-color:var(--brand-tint-strong)!important;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle p-2 me-3 flex-shrink-0" style="background:var(--brand);">
                                    <i class="bi bi-clock text-white fs-5"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">Durée</div>
                                    <h4 class="fw-bold mb-0">{{ $quiz->duration }} min</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="card border rounded h-100" style="background:var(--brand-tint);border-color:var(--brand-tint-strong)!important;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle p-2 me-3 flex-shrink-0" style="background:var(--brand);">
                                    <i class="bi bi-question-circle text-white fs-5"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">Questions</div>
                                    <h4 class="fw-bold mb-0">{{ $quiz->questions->count() }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="card border rounded h-100" style="background:var(--brand-tint);border-color:var(--brand-tint-strong)!important;">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle p-2 me-3 flex-shrink-0" style="background:var(--brand);">
                                    <i class="bi bi-{{ $participation ? 'check-circle' : 'play-circle' }} text-white fs-5"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">Statut</div>
                                    <h4 class="fw-bold mb-0">
                                        @if($participation)
                                            @if($participation->status === 'completed' || $participation->status === 'graded') Terminé
                                            @else En cours @endif
                                        @else Disponible @endif
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="alert alert-warning mb-5">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="alert-heading">Instructions importantes</h5>
                        <ul class="mb-0">
                            <li>Le temps commence dès que vous cliquez sur "Commencer le Quiz"</li>
                            <li>Vous ne pourrez pas mettre en pause le chronomètre</li>
                            <li>Assurez-vous d'avoir une connexion Internet stable</li>
                            <li>Les réponses sont enregistrées automatiquement</li>
                            <li>Le quiz se soumet automatiquement à la fin du temps</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bouton d'action -->
            <div class="text-center mb-4">
                @if($participation)
                    @if($participation->status === 'in_progress')
                        <a href="{{ route('participant.quizzes.take', ['quiz' => $quiz, 'participation' => $participation]) }}" 
                           class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-play-circle me-2"></i>
                            Reprendre le Quiz
                        </a>
                    @else
                        <a href="{{ route('participant.quizzes.result', ['quiz' => $quiz, 'participation' => $participation]) }}" 
                           class="btn btn-success btn-lg px-5">
                            <i class="bi bi-bar-chart me-2"></i>
                            Voir mes résultats
                        </a>
                    @endif
                @else
                    @php $blockReason = $quiz->accessBlockReason(); @endphp
                    @if($blockReason)
                        <div class="alert d-flex align-items-start gap-3 text-start mb-4"
                             style="background:var(--neutral-surface-alt);border:1px solid var(--neutral-border);border-radius:10px;">
                            <i class="bi bi-lock-fill flex-shrink-0 mt-1" style="font-size:1.5rem;color:var(--neutral-text-soft);"></i>
                            <div>
                                <div class="fw-bold">Démarrage impossible</div>
                                <div class="text-muted">{{ $blockReason }}</div>
                            </div>
                        </div>
                        @if($quiz->starts_at && now()->lt($quiz->starts_at))
                            <div class="p-3 rounded mb-4 d-inline-block"
                                 style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                                <i class="bi bi-calendar-check me-2" style="color:var(--brand);"></i>
                                <span style="color:var(--brand-dark);">
                                    Ouverture le <strong>{{ $quiz->starts_at->format('d/m/Y') }}</strong>
                                    à <strong>{{ $quiz->starts_at->format('H:i') }}</strong>
                                </span>
                            </div>
                        @endif
                    @else
                        <form action="{{ route('participant.quizzes.start', $quiz) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-primary btn-lg px-5"
                                    onclick="return confirm('Êtes-vous prêt à commencer ? Le chronomètre démarrera immédiatement.')">
                                <i class="bi bi-play-circle me-2"></i>
                                Commencer le Quiz
                            </button>
                        </form>
                        @if($quiz->ends_at)
                            <div class="mt-3 text-muted small">
                                <i class="bi bi-calendar-x me-1"></i>
                                Fermeture le <strong>{{ $quiz->ends_at->format('d/m/Y à H:i') }}</strong>
                            </div>
                        @endif
                    @endif
                @endif
            </div>

            <!-- Retour -->
            <div class="text-center">
                <a href="{{ route('participant.quizzes.index') }}" 
                   class="text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Retour à la liste des quizzes
                </a>
            </div>
        </div>
    </div>
</div>

</section>
@endsection