<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - EvalPro</title>

    <link rel="icon" type="image/png" href="{{ asset('evalpro.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('css/evalpro.css') }}" rel="stylesheet">

    <style>
        :root {
            --brand: #326B65;
            --brand-dark: #28544F;
            --brand-tint: #E8F0EF;
            --brand-tint-strong: #D3E2E0;
            --neutral-surface: #F8FAFA;
            --neutral-surface-alt: #F3F5F5;
            --neutral-border: #E2E8E8;
            --neutral-text: #18201F;
            --neutral-text-soft: #4A5554;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html, body { overflow-x: hidden; }

        body {
            min-height: 100vh;
            background: var(--neutral-surface);
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ── */
        .login-topbar {
            background: #fff;
            border-bottom: 1px solid var(--neutral-border);
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 max(1rem, 5vw);
            position: sticky;
            top: 0;
            z-index: 10;
            flex-shrink: 0;
        }
        .login-topbar a {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            padding: .3rem .6rem;
            border-radius: 6px;
            transition: background .15s, color .15s;
            color: var(--neutral-text-soft);
        }
        .login-topbar a:hover { background: var(--brand-tint); color: var(--brand); }
        .login-topbar .brand-compact {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: var(--brand);
            font-weight: 700;
            font-size: .9rem;
        }
        .login-topbar .brand-compact img {
            width: 28px; height: 28px;
            object-fit: contain;
            border-radius: 6px;
            background: #fff;
        }

        /* ── Wrapper ── */
        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ── Card ── */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 1px solid var(--neutral-border);
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,.07);
            overflow: hidden;
        }

        /* ── Header ── */
        .login-header {
            background: var(--neutral-surface-alt);
            border-bottom: 1px solid var(--neutral-border);
            padding: 2rem 2rem 1.75rem;
            text-align: center;
        }
        .login-logo {
            width: 88px; height: 88px;
            object-fit: contain;
            display: block;
            margin: 0 auto 1rem;
            background: #fff;
            border-radius: 18px;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(50,107,101,.14);
        }
        .login-title { font-size: 1.5rem; font-weight: 800; color: var(--brand); }
        .login-subtitle { font-size: .7rem; letter-spacing: .08em; text-transform: uppercase; color: var(--neutral-text-soft); margin-top: .15rem; }
        .login-tagline { font-size: .875rem; color: var(--neutral-text-soft); margin-top: .75rem; }

        /* ── Corps ── */
        .login-body { padding: 1.75rem 2rem 1.5rem; }

        /* ── Séparateur ── */
        .ep-divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            font-size: .75rem;
            color: var(--neutral-text-soft);
            margin-bottom: 1.25rem;
        }
        .ep-divider::before,
        .ep-divider::after { content: ''; flex: 1; height: 1px; background: var(--neutral-border); }

        /* ── Bouton Google officiel ── */
        .btn-google {
            display: flex;
            align-items: center;
            width: 100%;
            height: 46px;
            background: #fff;
            border: 1px solid #dadce0;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-family: 'Google Sans', Roboto, Arial, sans-serif;
            font-size: .875rem;
            font-weight: 500;
            color: #3c4043;
            letter-spacing: .25px;
            transition: background .2s, box-shadow .2s;
        }
        .btn-google:hover {
            background: #f8f9fa;
            box-shadow: 0 1px 4px rgba(0,0,0,.18);
            color: #3c4043;
            border-color: #dadce0;
        }
        .btn-google:active { background: #f1f3f4; }
        .btn-google-icon {
            width: 46px; height: 46px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .btn-google-icon svg { width: 20px; height: 20px; }
        .btn-google-label { flex: 1; text-align: center; padding-right: 46px; }

        /* ── Lien retour ── */
        .login-back {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            font-size: .82rem;
            color: var(--neutral-text-soft);
            text-decoration: none;
            padding: .3rem .4rem;
            border-radius: 5px;
            transition: background .15s, color .15s;
        }
        .login-back:hover { background: var(--brand-tint); color: var(--brand); }

        /* ── Footer card ── */
        .login-footer {
            border-top: 1px solid var(--neutral-border);
            padding: 1rem 2rem 1.25rem;
            text-align: center;
            font-size: .75rem;
            color: var(--neutral-text-soft);
        }
        .login-footer a { color: var(--brand); text-decoration: none; }
        .login-footer a:hover { text-decoration: underline; }
        .trust-badges { display: flex; justify-content: center; gap: 1.25rem; margin-bottom: .6rem; }
        .trust-badge { display: inline-flex; align-items: center; gap: .3rem; }
        .trust-badge i { color: var(--brand); }

        /* ── Alertes ── */
        .ep-alert {
            padding: .75rem 1rem;
            border-radius: 8px;
            font-size: .875rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
            gap: .6rem;
        }
        .ep-alert-danger { background: var(--neutral-surface-alt); border: 1px solid var(--neutral-border); color: var(--neutral-text); }
        .ep-alert-info   { background: var(--brand-tint); border: 1px solid var(--brand-tint-strong); color: var(--brand-dark); }

        @media (max-width: 480px) {
            .login-header { padding: 1.5rem 1.25rem 1.25rem; }
            .login-body   { padding: 1.25rem; }
            .login-footer { padding: .75rem 1.25rem 1rem; }
            .login-logo   { width: 72px; height: 72px; }
        }
    </style>
</head>
<body>

    {{-- Topbar --}}
    <nav class="login-topbar">
        <a href="{{ url('/') }}">
            <i class="bi bi-chevron-left"></i>
            Retour à l'accueil
        </a>
        <span class="brand-compact">
            <img src="{{ asset('evalpro.png') }}" alt="EvalPro">
            EvalPro
        </span>
    </nav>

    {{-- Zone centrale --}}
    <div class="login-wrapper">
        <div class="login-card">

            {{-- Header --}}
            <div class="login-header">
                {{-- Stocker le token d'invitation en session si présent dans l'URL --}}
                @if(request('invitation'))
                    @php session(['invitation_token' => request('invitation')]); @endphp
                @endif
                <img src="{{ asset('evalpro.png') }}" alt="Logo EvalPro - Plateforme d'évaluation" class="login-logo">
                <div class="login-title">EvalPro</div>
                <div class="login-subtitle">Plateforme d'évaluation</div>
                @if(request('invitation'))
                    <div class="mt-2 py-2 px-3 rounded"
                         style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                        <small style="color:var(--brand-dark);font-weight:600;">
                            <i class="bi bi-envelope-check me-1"></i>
                            Invitation reçue - Connectez-vous pour accéder à l'évaluation
                        </small>
                    </div>
                @else
                    <p class="login-tagline">Connectez-vous pour accéder à la plateforme</p>
                @endif
            </div>

            {{-- Corps --}}
            <div class="login-body">

                @if ($errors->any())
                    <div class="ep-alert ep-alert-danger">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                @if (session('status'))
                    <div class="ep-alert ep-alert-info">
                        <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                <div class="ep-divider">Authentification sécurisée</div>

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

                <div class="text-center mt-3">
                    <a href="{{ url('/') }}" class="login-back">
                        <i class="bi bi-arrow-left"></i>Retour à la page d'accueil
                    </a>
                </div>

            </div>

            {{-- Footer --}}
            <div class="login-footer">
                <div class="trust-badges">
                    <span class="trust-badge"><i class="bi bi-shield-check"></i>Connexion sécurisée</span>
                    <span class="trust-badge"><i class="bi bi-lock"></i>OAuth 2.0</span>
                </div>
                <p class="mb-0">
                    En vous connectant, vous acceptez nos
                    <a href="#">conditions d'utilisation</a>.
                </p>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
