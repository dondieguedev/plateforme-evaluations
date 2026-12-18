<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - EvalPro</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Favicon institutionnel -->
    <link rel="icon" type="image/png" href="/evalpro.png">

    <!-- Charte monochrome institutionnelle EvalPro -->
    <link href="/css/evalpro.css" rel="stylesheet">

    <style>
        body {
            background-color: var(--neutral-surface);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 0;
        }

        /* Barre de navigation de retour */
        .login-topbar {
            background-color: #fff;
            border-bottom: 1px solid var(--neutral-border);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .login-topbar .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--neutral-text-soft);
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            padding: 0.35rem 0.75rem;
            border-radius: 0.4rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .login-topbar .back-link:hover {
            background-color: var(--brand-tint);
            color: var(--brand);
        }

        /* Zone centrale */
        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border: 1px solid var(--neutral-border);
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        /* Header avec grand logo lisible */
        .login-header {
            text-align: center;
            padding: 2.5rem 2rem 1.75rem;
            border-bottom: 1px solid var(--neutral-border);
            background-color: var(--neutral-surface-alt);
        }

        .login-logo-img {
            width: 96px;
            height: 96px;
            object-fit: contain;
            display: block;
            margin: 0 auto 1rem;
            /* Fond blanc arrondi pour améliorer la lisibilité du logo */
            background: #fff;
            border-radius: 20px;
            padding: 10px;
            box-shadow: 0 2px 12px rgba(50, 107, 101, 0.15);
        }

        .login-brand-name {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--brand);
            line-height: 1.1;
            margin-bottom: 0.2rem;
        }

        .login-brand-sub {
            font-size: 0.8rem;
            color: var(--neutral-text-soft);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .login-footer {
            text-align: center;
            padding: 1.25rem 2rem 1.5rem;
            color: var(--neutral-text-soft);
            font-size: 0.82rem;
            border-top: 1px solid var(--neutral-border);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: var(--neutral-text-soft);
            font-size: 0.8rem;
            margin: 1.25rem 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--neutral-border);
        }

        .security-badges {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 0.75rem;
            color: var(--neutral-text-soft);
            font-size: 0.78rem;
        }

        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
    </style>
</head>
<body>

    <!-- Barre de navigation supérieure -->
    <nav class="login-topbar">
        <!-- Retour à l'accueil -->
        <a href="{{ url('/') }}" class="back-link">
            <i class="bi bi-chevron-left"></i>
            Retour à l'accueil
        </a>

        <!-- Logo compact en haut à droite -->
        <span style="display:inline-flex; align-items:center; gap:0.5rem; color:var(--brand); font-weight:600; font-size:0.95rem;">
            <img src="/evalpro.png" alt="" height="28" width="28" style="object-fit:contain; background:#fff; border-radius:6px; padding:2px;">
            EvalPro
        </span>
    </nav>

    <!-- Contenu centré -->
    <div class="login-wrapper">
        <div class="login-card">

            <!-- En-tête : grand logo lisible -->
            <div class="login-header">
                <img src="/evalpro.png"
                     alt="Logo EvalPro — Plateforme d'évaluation"
                     class="login-logo-img">
                <div class="login-brand-name">EvalPro</div>
                <div class="login-brand-sub">Plateforme d'évaluation</div>
                <p class="mt-3 mb-0 text-muted" style="font-size:0.95rem;">
                    Connectez-vous pour accéder à la plateforme
                </p>
            </div>

            <!-- Corps -->
            <div class="card-body p-4">

                {{-- Erreur OAuth --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Message de session --}}
                @if (session('status'))
                    <div class="alert alert-primary alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="divider">Connexion sécurisée via Google</div>

                <!-- Bouton principal -->
                <a href="{{ route('google.redirect') }}" class="btn-brand-cta w-100" id="google-btn">
                    <i class="bi bi-box-arrow-in-right fs-5"></i>
                    <span>Continuer avec Google</span>
                </a>

                <!-- Lien retour discret sous le bouton -->
                <div class="text-center mt-3">
                    <a href="{{ url('/') }}" class="text-decoration-none" style="font-size:0.85rem; color:var(--neutral-text-soft);">
                        <i class="bi bi-house me-1"></i>Revenir à la page d'accueil
                    </a>
                </div>

            </div>

            <!-- Pied de page -->
            <div class="login-footer">
                <div class="security-badges">
                    <span class="security-badge">
                        <i class="bi bi-shield-check text-brand"></i>
                        Connexion sécurisée
                    </span>
                    <span class="security-badge">
                        <i class="bi bi-lock text-brand"></i>
                        OAuth 2.0
                    </span>
                    <span class="security-badge">
                        <i class="bi bi-google text-brand"></i>
                        Google
                    </span>
                </div>
                <p class="mt-2 mb-0">
                    En vous connectant, vous acceptez nos
                    <a href="#" class="text-decoration-none" style="color:var(--brand);">conditions d'utilisation</a>.
                </p>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('google-btn').addEventListener('click', function () {
            this.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <span>Redirection vers Google...</span>
            `;
            this.style.pointerEvents = 'none';
        });
    </script>
</body>
</html>
