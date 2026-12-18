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

    <link rel="icon" type="image/png" href="{{ asset('evalpro.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('css/evalpro.css') }}" rel="stylesheet">

    <style>
        /* ── Responsivité globale ── */
        html { overflow-x: hidden; }
        body { overflow-x: hidden; }

        /* ── Navbar ── */
        /* ── Navbar fixe ── */
        .ep-navbar {
            background: #fff;
            border-bottom: 1px solid var(--neutral-border);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            box-shadow: 0 1px 8px rgba(0,0,0,.06);
        }

        /* Compensation de la hauteur du header fixe */
        body { padding-top: 66px; }
        .ep-navbar .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none;
            padding: .5rem 0;
        }
        .ep-navbar .brand-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 8px;
            padding: 3px;
            background: #fff;
            box-shadow: 0 1px 4px rgba(50,107,101,.12);
            flex-shrink: 0;
        }
        .ep-navbar .brand-name  { font-weight: 700; color: var(--brand); font-size: 1.1rem; line-height: 1.1; }
        .ep-navbar .brand-sub   { font-size: .65rem; color: var(--neutral-text-soft); letter-spacing: .04em; }

        .ep-navbar .nav-link {
            color: var(--neutral-text-soft);
            font-weight: 500;
            font-size: .9rem;
            padding: .5rem .75rem;
            border-radius: 6px;
            transition: color .15s, background .15s;
        }
        .ep-navbar .nav-link:hover { color: var(--brand); background: var(--brand-tint); }
        .ep-navbar .nav-link.active {
            color: var(--brand);
            font-weight: 700;
            background: var(--brand-tint);
            border-bottom: 3px solid var(--brand);
            border-radius: 6px 6px 0 0;
        }

        /* Avatar dans la navbar */
        .ep-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--brand);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: .85rem;
            flex-shrink: 0;
            object-fit: cover;
        }

        /* ── Page header ── */
        .ep-page-header {
            background: #fff;
            border-bottom: 1px solid var(--neutral-border);
            padding: 1.5rem 0;
        }
        .ep-page-header h1 { font-size: clamp(1.25rem, 4vw, 2rem); font-weight: 700; margin: 0; }

        /* ── Flash messages ── */
        .ep-flash { margin-top: 1rem; }

        /* ── Main content ── */
        .ep-main { min-height: calc(100vh - 64px); }

        /* ── Footer ── */
        .ep-footer {
            background: var(--brand-darker);
            color: rgba(255,255,255,.85);
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }
        .ep-footer .brand-logo-footer {
            width: 44px; height: 44px;
            object-fit: contain;
            border-radius: 8px;
            padding: 4px;
            background: rgba(255,255,255,.12);
        }
        .ep-footer h5 { color: #fff; font-size: .85rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .75rem; }
        .ep-footer a   { color: rgba(255,255,255,.8); text-decoration: none; font-size: .875rem; display: block; margin-bottom: .4rem; transition: color .15s; }
        .ep-footer a:hover { color: #fff; }
        .ep-footer hr  { border-color: rgba(255,255,255,.12); margin: 1.5rem 0; }
        .ep-footer-copy { font-size: .8rem; color: rgba(255,255,255,.55); text-align: center; }

        /* ── Mobile burger ── */
        .navbar-toggler { border: 1px solid var(--neutral-border); padding: .35rem .6rem; }
        .navbar-toggler:focus { box-shadow: 0 0 0 .2rem rgba(var(--brand-rgb), .2); }

        /* ── Mobile nav drawer ── */
        @media (max-width: 991.98px) {
            #ep-nav-collapse {
                border-top: 1px solid var(--neutral-border);
                padding: .75rem 0;
            }
            .ep-navbar .nav-link { padding: .6rem 1rem; border-radius: 0; }
            .ep-mobile-user {
                display: flex;
                align-items: center;
                gap: .75rem;
                padding: .75rem 1rem;
                border-top: 1px solid var(--neutral-border);
                margin-top: .5rem;
            }
        }

        /* ── Tables responsive ── */
        .table-responsive { -webkit-overflow-scrolling: touch; }

        /* ── Utilitaires ── */
        .text-brand { color: var(--brand) !important; }
        .bg-brand-tint { background-color: var(--brand-tint) !important; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ═══════════════ NAVBAR ═══════════════ --}}
<nav class="ep-navbar navbar navbar-expand-lg">
    <div class="container">

        {{-- Logo + Marque --}}
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('evalpro.png') }}" alt="EvalPro" class="brand-logo">
            <span class="d-flex flex-column">
                <span class="brand-name">EvalPro</span>
                <span class="brand-sub d-none d-sm-block">Plateforme d'évaluation</span>
            </span>
        </a>

        {{-- Burger mobile --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#ep-nav-collapse"
                aria-controls="ep-nav-collapse" aria-expanded="false" aria-label="Menu">
            <i class="bi bi-list fs-5"></i>
        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="ep-nav-collapse">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('quizzes.*') && !request()->routeIs('participant.*') ? 'active' : '' }}"
                           href="{{ route('quizzes.index') }}">
                            <i class="bi bi-journal-text me-1"></i>Mes Évaluations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('participant.*') ? 'active' : '' }}"
                           href="{{ route('participant.quizzes.index') }}">
                            <i class="bi bi-clock me-1"></i>Passer un Quiz
                        </a>
                    </li>

                    {{-- Desktop dropdown --}}
                    <li class="nav-item dropdown ms-lg-2 d-none d-lg-block">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" class="ep-avatar" alt="">
                            @else
                                <span class="ep-avatar">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
                            @endif
                            <span class="d-none d-xl-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:200px;">
                            <li>
                                <div class="px-3 py-2 border-bottom" style="border-color:var(--neutral-border)!important;">
                                    <div class="fw-semibold small" style="color:var(--neutral-text);">{{ Auth::user()->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ Auth::user()->email }}</div>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i>Mon Profil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:var(--neutral-border);"></li>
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

                    {{-- Mobile user section --}}
                    <li class="d-lg-none ep-mobile-user">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" class="ep-avatar" style="width:40px;height:40px;" alt="">
                        @else
                            <span class="ep-avatar" style="width:40px;height:40px;font-size:1rem;">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
                        @endif
                        <div>
                            <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ Auth::user()->email }}</div>
                        </div>
                    </li>
                    <li class="nav-item d-lg-none">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                           href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-1"></i>Mon Profil
                        </a>
                    </li>
                    <li class="nav-item d-lg-none">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                                <i class="bi bi-box-arrow-right me-1"></i>Déconnexion
                            </button>
                        </form>
                    </li>

                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                           href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Connexion
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary btn-sm" href="{{ route('google.redirect') }}">
                            <i class="bi bi-google me-1"></i>Connexion avec Google
                        </a>
                    </li>
                @endauth

            </ul>
        </div>

    </div>
</nav>

{{-- ═══════════════ FLASH ═══════════════ --}}
@if(session('success') || session('error') || session('warning') || session('info') || session('status'))
<div class="container ep-flash">
    @foreach(['success' => ['alert-primary','bi-check-circle-fill'], 'error' => ['alert-danger','bi-x-circle-fill'], 'warning' => ['alert-warning','bi-exclamation-triangle-fill'], 'info' => ['alert-primary','bi-info-circle-fill'], 'status' => ['alert-primary','bi-info-circle-fill']] as $key => [$cls, $icon])
        @if(session($key))
            <div class="alert {{ $cls }} d-flex align-items-center alert-dismissible fade show" role="alert">
                <i class="bi {{ $icon }} me-2 flex-shrink-0"></i>
                <div>{{ session($key) }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach
</div>
@endif

{{-- ═══════════════ PAGE HEADER ═══════════════ --}}
@hasSection('header')
<header class="ep-page-header">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
            <div>
                <h1>@yield('header')</h1>
                @hasSection('subheader')
                    <p class="text-muted mb-0 mt-1" style="font-size:.95rem;">@yield('subheader')</p>
                @endif
            </div>
            @hasSection('header-action')
                <div class="flex-shrink-0">@yield('header-action')</div>
            @endif
        </div>
    </div>
</header>
@endif

{{-- ═══════════════ MAIN ═══════════════ --}}
<main class="ep-main">
    @yield('content')
</main>

{{-- ═══════════════ FOOTER ═══════════════ --}}
<footer class="ep-footer">
    <div class="container">
        <div class="row g-4">

            {{-- Marque --}}
            <div class="col-12 col-sm-6 col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ asset('evalpro.png') }}" alt="EvalPro" class="brand-logo-footer">
                    <div>
                        <div class="fw-bold" style="color:#fff;font-size:1.1rem;">EvalPro</div>
                        <div style="font-size:.7rem;color:rgba(255,255,255,.6);letter-spacing:.05em;">PLATEFORME D'ÉVALUATION</div>
                    </div>
                </div>
                <p style="font-size:.875rem;color:rgba(255,255,255,.65);max-width:280px;line-height:1.6;">
                    Plateforme professionnelle de création et de passage d'évaluations en ligne.
                </p>
            </div>

            {{-- Liens rapides --}}
            <div class="col-6 col-sm-3 col-lg-2">
                <h5>Navigation</h5>
                @auth
                    <a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Tableau de bord</a>
                    <a href="{{ route('quizzes.index') }}"><i class="bi bi-journal-text me-1"></i>Mes Évaluations</a>
                    <a href="{{ route('participant.quizzes.index') }}"><i class="bi bi-clock me-1"></i>Passer un Quiz</a>
                    <a href="{{ route('profile.edit') }}"><i class="bi bi-person me-1"></i>Mon Profil</a>
                @else
                    <a href="{{ url('/') }}"><i class="bi bi-house me-1"></i>Accueil</a>
                    <a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Connexion</a>
                @endauth
            </div>

            {{-- Contact --}}
            <div class="col-6 col-sm-3 col-lg-3">
                <h5>Contact</h5>
                <a href="mailto:dglink25@gmail.com"><i class="bi bi-envelope me-1"></i>dglink25@gmail.com</a>
                <span style="font-size:.875rem;color:rgba(255,255,255,.65);"><i class="bi bi-clock me-1"></i>DGLINK 24/7</span>
            </div>

        </div>

        <hr>
        <p class="ep-footer-copy mb-0">&copy; {{ date('Y') }} DGLINK. Tous droits réservés.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
