<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - EvalPro</title>

    <link rel="icon" type="image/png" href="/evalpro.png">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Charte EvalPro -->
    <link href="/css/evalpro.css" rel="stylesheet">

    <style>
        :root {
            --brand: #326B65;
            --brand-dark: #28544F;
            --brand-tint: #E8F0EF;
            --neutral-surface: #F8FAFA;
            --neutral-surface-alt: #F3F5F5;
            --neutral-border: #E2E8E8;
            --neutral-text: #18201F;
            --neutral-text-soft: #4A5554;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: var(--neutral-surface);
            min-height: 100vh;
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--neutral-border);
            padding: 0 1.5rem;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-back {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--neutral-text-soft);
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            padding: 0.3rem 0.6rem;
            border-radius: 6px;
            transition: background 0.15s, color 0.15s;
        }
        .topbar-back:hover {
            background: var(--brand-tint);
            color: var(--brand);
        }

        .topbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--brand);
            text-decoration: none;
        }
        .topbar-brand img {
            width: 28px;
            height: 28px;
            object-fit: contain;
            background: #fff;
            border-radius: 6px;
            padding: 2px;
        }

        /* ── Wrapper centré ── */
        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
        }

        /* ── Card ── */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 1px solid var(--neutral-border);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        /* ── Header card ── */
        .login-header {
            background: var(--neutral-surface-alt);
            border-bottom: 1px solid var(--neutral-border);
            padding: 2.25rem 2rem 1.75rem;
            text-align: center;
        }

        .login-logo {
            width: 88px;
            height: 88px;
            object-fit: contain;
            display: block;
            margin: 0 auto 1rem;
            background: #fff;
            border-radius: 18px;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(50, 107, 101, 0.14);
        }

        .login-brand-name {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--brand);
            line-height: 1.1;
        }

        .login-brand-sub {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--neutral-text-soft);
            margin-top: 0.2rem;
        }

        .login-tagline {
            font-size: 0.9rem;
            color: var(--neutral-text-soft);
            margin-top: 0.75rem;
        }

        /* ── Corps ── */
        .login-body {
            padding: 1.75rem 2rem;
        }

        /* Séparateur texte */
        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.75rem;
            color: var(--neutral-text-soft);
            margin-bottom: 1.25rem;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--neutral-border);
        }

        /* ── Bouton Google officiel (Google Brand Guidelines) ── */
        .btn-google {
            display: flex;
            align-items: center;
            width: 100%;
            height: 44px;
            background: #fff;
            border: 1px solid #dadce0;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-family: 'Google Sans', Roboto, Arial, sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #3c4043;
            letter-spacing: 0.25px;
            transition: background 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }
        .btn-google:hover {
            background: #f8f9fa;
            box-shadow: 0 1px 4px rgba(0,0,0,0.18);
            color: #3c4043;
            border-color: #dadce0;
            text-decoration: none;
        }
        .btn-google:active {
            background: #f1f3f4;
        }

        /* Zone logo Google */
        .btn-google-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .btn-google-icon svg {
            width: 20px;
            height: 20px;
        }

        /* Texte centré optiquement */
        .btn-google-label {
            flex: 1;
            text-align: center;
            padding-right: 44px; /* compense la zone icône à gauche */
        }

        /* ── Lien retour sous le bouton ── */
        .back-to-home {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.82rem;
            color: var(--neutral-text-soft);
            text-decoration: none;
            margin-top: 1rem;
            padding: 0.3rem 0.5rem;
            border-radius: 5px;
            transition: background 0.15s, color 0.15s;
        }
        .back-to-home:hover {
            background: var(--brand-tint);
            color: var(--brand);
        }

        /* ── Footer card ── */
        .login-footer {
            border-top: 1px solid var(--neutral-border);
            padding: 1rem 2rem 1.25rem;
            text-align: center;
        }

        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            font-size: 0.75rem;
            color: var(--neutral-text-soft);
            margin-bottom: 0.6rem;
        }

        .trust-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .login-footer p {
            font-size: 0.75rem;
            color: var(--neutral-text-soft);
            margin: 0;
        }
        .login-footer a {
            color: var(--brand);
            text-decoration: none;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    {{-- ── Topbar : retour accueil + nom marque ── --}}
    <nav class="topbar">
        <a href="{{ url('/') }}" class="topbar-back">
            <i class="bi bi-chevron-left"></i>
            Retour à l'accueil
        </a>
        <a href="{{ url('/') }}" class="topbar-brand">
            <img src="/evalpro.png" alt="EvalPro">
            EvalPro
        </a>
    </nav>

    {{-- ── Zone centrale ── --}}
    <div class="login-wrapper">
        <div class="login-card">

            {{-- Header --}}
            <div class="login-header">
                <img src="/evalpro.png"
                     alt="Logo EvalPro - Plateforme d'évaluation"
                     class="login-logo">
                <div class="login-brand-name">EvalPro</div>
                <div class="login-brand-sub">Plateforme d'évaluation</div>
                <p class="login-tagline">Connectez-vous pour accéder à la plateforme</p>
            </div>

            {{-- Corps --}}
            <div class="login-body">

                @if ($errors->any())
                    <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 flex-shrink-0"></i>
                        <div>{{ $errors->first() }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-primary d-flex align-items-center alert-dismissible fade show mb-3" role="alert">
                        <i class="bi bi-info-circle-fill me-2 flex-shrink-0"></i>
                        <div>{{ session('status') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="divider">Authentification sécurisée</div>

                {{-- Bouton Google officiel --}}
                <a href="{{ route('google.redirect') }}" class="btn-google" id="google-btn" role="button">
                    <span class="btn-google-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                    </span>
                    <span class="btn-google-label">Se connecter avec Google</span>
                </a>

                {{-- Lien retour accueil (Bootstrap Icons, chargé dans le head) --}}
                <div class="text-center">
                    <a href="{{ url('/') }}" class="back-to-home">
                        <i class="bi bi-arrow-left"></i>
                        Retour à la page d'accueil
                    </a>
                </div>

            </div>

            {{-- Footer --}}
            <div class="login-footer">
                <div class="trust-badges">
                    <span class="trust-badge">
                        <i class="bi bi-shield-check"></i>
                        Connexion sécurisée
                    </span>
                    <span class="trust-badge">
                        <i class="bi bi-lock"></i>
                        OAuth 2.0
                    </span>
                </div>
                <p>
                    En vous connectant, vous acceptez nos
                    <a href="#">conditions d'utilisation</a>.
                </p>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('google-btn').addEventListener('click', function () {
            this.innerHTML = `
                <span class="btn-google-icon">
                    <span class="spinner-border spinner-border-sm text-secondary" role="status" aria-hidden="true"></span>
                </span>
                <span class="btn-google-label">Redirection en cours...</span>
            `;
            this.style.pointerEvents = 'none';
        });
    </script>
</body>
</html>
