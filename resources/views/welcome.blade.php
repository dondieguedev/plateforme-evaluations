@extends('layouts.app')

@section('title', "Plateforme d'évaluation en ligne")

@push('styles')
<style>
/* ── Hero ── */
.ep-hero {
    padding: clamp(3rem, 10vw, 6rem) 0 clamp(2rem, 6vw, 4rem);
    background: linear-gradient(160deg, var(--neutral-surface) 0%, var(--brand-tint) 100%);
    overflow: hidden;
}
.ep-hero h1 {
    font-size: clamp(1.75rem, 5vw, 3.25rem);
    font-weight: 800;
    line-height: 1.15;
    color: var(--neutral-text);
}
.ep-hero h1 span { color: var(--brand); }
.ep-hero .lead {
    font-size: clamp(.9rem, 2.5vw, 1.1rem);
    color: var(--neutral-text-soft);
    max-width: 600px;
}

/* ── Stats ── */
.ep-stat-card {
    text-align: center;
    padding: 1.5rem 1rem;
    background: #fff;
    border: 1px solid var(--neutral-border);
    border-radius: 12px;
    transition: box-shadow .2s;
}
.ep-stat-card:hover { box-shadow: 0 4px 16px rgba(50,107,101,.1); }
.ep-stat-number {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 800;
    color: var(--brand);
    line-height: 1.1;
}
.ep-stat-label { font-size: .825rem; color: var(--neutral-text-soft); margin-top: .25rem; }

/* ── Features ── */
.ep-features { padding: clamp(3rem, 8vw, 5rem) 0; }
.ep-feature-card {
    padding: 2rem 1.5rem;
    background: #fff;
    border: 1px solid var(--neutral-border);
    border-radius: 12px;
    height: 100%;
    transition: transform .25s, box-shadow .25s;
}
.ep-feature-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(50,107,101,.12);
}
.ep-feature-icon {
    width: 56px; height: 56px;
    border-radius: 12px;
    background: var(--brand);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    margin-bottom: 1.25rem;
}
.ep-feature-card h3 { font-size: 1.05rem; font-weight: 700; color: var(--neutral-text); margin-bottom: .5rem; }
.ep-feature-card p  { font-size: .875rem; color: var(--neutral-text-soft); line-height: 1.6; margin: 0; }

/* ── CTA ── */
.ep-cta {
    background: var(--brand);
    color: #fff;
    padding: clamp(3rem, 8vw, 5rem) 0;
}
.ep-cta h2 { font-size: clamp(1.5rem, 4vw, 2.25rem); font-weight: 800; }
.ep-cta .lead { opacity: .8; font-size: clamp(.875rem, 2vw, 1.05rem); max-width: 540px; margin: 0 auto; }
.ep-cta .btn-light {
    --bs-btn-color: var(--brand);
    font-weight: 600;
}
.ep-cta .btn-outline-light { font-weight: 600; }
</style>
@endpush

@section('content')

{{-- ═══════════════ HERO ═══════════════ --}}
<section class="ep-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-12 col-lg-7 text-center text-lg-start">
               
                <h1>
                    Évaluez vos apprenants
                    <span>avec simplicité</span>
                </h1>

                <p class="lead mt-3 mb-4 mx-auto mx-lg-0">
                    Créez, gérez et corrigez des évaluations en ligne. QCM, réponses multiples, texte libre, fichiers - tous les types de questions en un seul outil.
                </p>

                {{-- CTA --}}
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                    @auth
                        <a href="{{ route('quizzes.index') }}" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-plus-circle me-2"></i>Créer une évaluation
                        </a>
                        <a href="{{ route('participant.quizzes.index') }}" class="btn btn-outline-primary btn-lg px-4">
                            <i class="bi bi-clock me-2"></i>Passer un quiz
                        </a>
                    @else
                        <a href="{{ route('google.redirect') }}" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-google me-2"></i>Commencer avec Google
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                            Se connecter
                        </a>
                    @endauth
                </div>

            </div>

            {{-- Stats ── desktop : grille 2×2, mobile : grille 2×2 en dessous --}}
            <div class="col-12 col-lg-5">
                <div class="row g-3">
                    @php
                        $statsData = [
                            ['value' => $stats['quizzes'] > 0 ? $stats['quizzes'] : '-', 'label' => 'Évaluations', 'icon' => 'bi-journal-text'],
                            ['value' => $stats['users'] > 0 ? $stats['users'] : '-', 'label' => 'Utilisateurs', 'icon' => 'bi-people'],
                            ['value' => $stats['participations'] > 0 ? $stats['participations'] : '-', 'label' => 'Quiz passés', 'icon' => 'bi-clipboard-check'],
                            ['value' => $stats['avg_score'] !== null ? $stats['avg_score'].'%' : '-', 'label' => 'Score moyen', 'icon' => 'bi-graph-up'],
                        ];
                    @endphp
                    @foreach($statsData as $stat)
                        <div class="col-6">
                            <div class="ep-stat-card">
                                <i class="bi {{ $stat['icon'] }} d-block mb-2" style="color:var(--brand);font-size:1.4rem;"></i>
                                <div class="ep-stat-number">{{ $stat['value'] }}</div>
                                <div class="ep-stat-label">{{ $stat['label'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════ FEATURES ═══════════════ --}}
<section class="ep-features">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold" style="font-size:clamp(1.4rem,4vw,2rem);color:var(--neutral-text);">Fonctionnalités puissantes</h2>
            <p class="text-muted mt-2" style="max-width:500px;margin:auto;">Tout ce dont vous avez besoin pour créer et gérer des évaluations professionnelles.</p>
        </div>

        <div class="row g-4">
            @php
                $features = [
                    ['icon' => 'bi-list-check', 'title' => 'Multiples types de questions',
                     'desc' => 'QCM, réponses multiples, texte libre, fichiers - adaptez vos évaluations à tous les besoins pédagogiques.'],
                    ['icon' => 'bi-clock', 'title' => 'Timer intelligent',
                     'desc' => 'Décompte en temps réel avec sauvegarde automatique et soumission à la fin du temps.'],
                    ['icon' => 'bi-layers', 'title' => 'Gestion simplifiée',
                     'desc' => 'Interface intuitive pour créer, modifier et organiser vos évaluations en quelques clics.'],
                    ['icon' => 'bi-check2-all', 'title' => 'Correction automatique',
                     'desc' => 'Gain de temps avec la correction automatique pour les QCM et réponses multiples.'],
                    ['icon' => 'bi-bar-chart', 'title' => 'Statistiques détaillées',
                     'desc' => "Analysez les performances de vos apprenants avec des rapports complets et visuels."],
                    ['icon' => 'bi-lock', 'title' => 'Évaluations privées',
                     'desc' => 'Invitez des apprenants spécifiques par email ou import Excel. Accès sécurisé sur invitation uniquement.'],
                ];
            @endphp

            @foreach($features as $f)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="ep-feature-card">
                        <div class="ep-feature-icon"><i class="bi {{ $f['icon'] }}"></i></div>
                        <h3>{{ $f['title'] }}</h3>
                        <p>{{ $f['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ═══════════════ CTA ═══════════════ --}}
<section class="ep-cta">
    <div class="container text-center">
        <h2 class="mb-3">Prêt à transformer vos évaluations ?</h2>
        <p class="lead mb-4">
            Rejoignez les éducateurs qui utilisent EvalPro pour simplifier leur processus d'évaluation.
        </p>

        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
            @auth
                <a href="{{ route('quizzes.create') }}" class="btn btn-light btn-lg px-4">
                    <i class="bi bi-plus-circle me-2"></i>Créer une évaluation
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            @else
                <a href="{{ route('google.redirect') }}" class="btn btn-light btn-lg px-4">
                    <i class="bi bi-google me-2"></i>Commencer avec Google
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                    Se connecter
                </a>
            @endauth
        </div>
    </div>
</section>

@endsection
