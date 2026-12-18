<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title')
            @yield('title') - {{ config('app.name', 'EvalPro') }}
        @else
            {{ config('app.name', 'EvalPro') }}
        @endif
    </title>

    <!-- Favicon institutionnel -->
    <link rel="icon" type="image/png" href="{{ asset('evalpro.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Charte monochrome institutionnelle EvalPro -->
    <link href="{{ asset('css/evalpro.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand brand-logo-lockup py-2" href="{{ url('/') }}">
                <img src="{{ asset('evalpro.png') }}" alt="Logo EvalPro"
                     style="height:48px; width:48px; object-fit:contain; background:#fff; border-radius:10px; padding:4px; box-shadow:0 1px 6px rgba(50,107,101,0.12);">
                <span class="d-flex flex-column">
                    <span class="brand-name fs-5">EvalPro</span>
                    <span class="brand-subtitle d-none d-md-inline">Plateforme d'évaluation</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                               href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>
                                Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('quizzes.*') && !request()->routeIs('participant.quizzes.*') ? 'active' : '' }}"
                               href="{{ route('quizzes.index') }}">
                                <i class="bi bi-journal-text me-1"></i>
                                Mes Évaluations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('participant.quizzes.*') ? 'active' : '' }}"
                               href="{{ route('participant.quizzes.index') }}">
                                <i class="bi bi-clock me-1"></i>
                                Passer un Quiz
                            </a>
                        </li>

                        <li class="nav-item dropdown ms-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                               data-bs-toggle="dropdown">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatar }}" alt="" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    <span class="brand-avatar" style="width: 32px; height: 32px; font-size: 0.9rem;">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </span>
                                @endif
                                <span class="ms-2 d-none d-lg-inline">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i>Mon Profil
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                               href="{{ route('login') }}">
                                Connexion
                            </a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-primary" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Connexion avec Google
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Messages Flash -->
    @if(session('success') || session('error') || session('warning') || session('info'))
        <div class="container mt-4">
            @if(session('success'))
                <div class="alert alert-primary d-flex align-items-center alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning d-flex align-items-center alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-primary d-flex align-items-center alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    <!-- Header de page -->
    @hasSection('header')
        <header class="py-5 bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-5 fw-bold mb-3">@yield('header')</h1>
                        @hasSection('subheader')
                            <p class="lead text-muted">@yield('subheader')</p>
                        @endif
                    </div>
                    @hasSection('header-action')
                        <div class="col-lg-4 mt-4 mt-lg-0 text-lg-end">
                            @yield('header-action')
                        </div>
                    @endif
                </div>
            </div>
        </header>
    @endif

    <!-- Contenu principal -->
    <main>
        @yield('content')
    </main>

    <!-- Pied de page -->
    <footer class="site-footer py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <a href="{{ url('/') }}" class="brand-logo-lockup mb-3">
                        <img src="{{ asset('evalpro.png') }}" alt="Logo EvalPro"
                             style="height:52px; width:52px; object-fit:contain; background:#fff; border-radius:10px; padding:5px; opacity:0.95;">
                        <span class="d-flex flex-column">
                            <span class="brand-name fs-5 text-white">EvalPro</span>
                            <span class="brand-subtitle" style="color: rgba(255,255,255,0.75);">Plateforme d'évaluation</span>
                        </span>
                    </a>
                    <p class="footer-text">
                        Plateforme professionnelle de création et de passage d'évaluations en ligne.
                    </p>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-heading h6 mb-3">Liens rapides</h5>
                    <ul class="list-unstyled">
                        @auth
                            <li class="mb-2"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                            <li class="mb-2"><a href="{{ route('quizzes.index') }}">Mes Évaluations</a></li>
                            <li class="mb-2"><a href="{{ route('participant.quizzes.index') }}">Passer un Quiz</a></li>
                        @else
                            <li class="mb-2"><a href="{{ route('login') }}">Connexion avec Google</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-heading h6 mb-3">Contact</h5>
                    <ul class="list-unstyled footer-text">
                        <li class="mb-2">dglink25@gmail.com</li>
                        <li class="mb-2">DGLINK 24/7</li>
                    </ul>
                </div>
            </div>

            <hr class="border-light opacity-25 my-4">

            <div class="text-center footer-text">
                <p class="mb-0">&copy; {{ date('Y') }} DGLINK. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
