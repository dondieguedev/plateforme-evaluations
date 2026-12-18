@extends('layouts.app')

@section('title', 'Mon Profil')
@section('header', 'Mon Profil')

@section('content')
<div class="container py-4 py-lg-5">

    @if(session('status') === 'profile-updated')
        <div class="alert alert-primary alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 flex-shrink-0"></i>
            <div>Profil mis à jour avec succès.</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- ── Colonne gauche : carte identité ── --}}
        <div class="col-12 col-lg-4">

            {{-- Carte identité --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px; overflow:hidden;">
                {{-- Bandeau marque --}}
                <div style="height:80px; background:var(--brand);"></div>

                <div class="card-body text-center px-4 pb-4">
                    {{-- Avatar --}}
                    <div style="margin-top:-48px; margin-bottom:1rem;">
                        @if($user->avatar)
                            <img src="{{ $user->avatar }}"
                                 alt="{{ $user->name }}"
                                 style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:4px solid #fff;box-shadow:0 2px 12px rgba(50,107,101,.2);">
                        @else
                            <div style="width:96px;height:96px;border-radius:50%;background:var(--brand);color:#fff;font-size:2.5rem;font-weight:700;display:inline-flex;align-items:center;justify-content:center;border:4px solid #fff;box-shadow:0 2px 12px rgba(50,107,101,.2);">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <h2 class="h5 fw-bold mb-1" style="color:var(--neutral-text);">{{ $user->name }}</h2>
                    <p class="text-muted mb-3" style="font-size:.875rem;">{{ $user->email }}</p>

                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <span class="badge" style="background:var(--brand-tint);color:var(--brand);font-size:.75rem;">
                            <i class="bi bi-shield-check me-1"></i>Compte Google
                        </span>
                        <span class="badge" style="background:var(--neutral-surface-alt);color:var(--neutral-text-soft);font-size:.75rem;">
                            <i class="bi bi-check-circle me-1"></i>Email vérifié
                        </span>
                    </div>
                </div>
            </div>

            {{-- Carte connexion --}}
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h3 class="h6 fw-bold mb-3" style="color:var(--neutral-text);">
                        <i class="bi bi-lock me-2" style="color:var(--brand);"></i>Sécurité de la session
                    </h3>

                    <div class="d-flex align-items-start gap-3 p-3 rounded mb-3"
                         style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                        <i class="bi bi-google mt-1 flex-shrink-0" style="color:var(--brand);font-size:1.1rem;"></i>
                        <div>
                            <div class="fw-semibold small" style="color:var(--brand);">Authentification Google</div>
                            <div class="text-muted" style="font-size:.8rem;line-height:1.4;">
                                Votre compte est sécurisé via OAuth 2.0. Aucun mot de passe stocké.
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="bi bi-box-arrow-right me-2"></i>Se déconnecter
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── Colonne droite : formulaires ── --}}
        <div class="col-12 col-lg-8">

            {{-- ── Informations du profil ── --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-1" style="color:var(--neutral-text);">
                        <i class="bi bi-person me-2" style="color:var(--brand);"></i>Informations personnelles
                    </h3>
                    <p class="text-muted mb-4" style="font-size:.875rem;">Mettez à jour vos informations de compte.</p>

                    <form method="POST" action="{{ route('profile.update') }}" novalidate>
                        @csrf
                        @method('PATCH')

                        <div class="row g-3">
                            {{-- Nom --}}
                            <div class="col-12 col-sm-6">
                                <label for="name" class="form-label fw-semibold small">Nom complet</label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}"
                                       required autofocus
                                       placeholder="Votre nom complet">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-12 col-sm-6">
                                <label for="email" class="form-label fw-semibold small">
                                    Adresse email
                                    <span class="badge ms-1" style="background:var(--brand-tint);color:var(--brand);font-size:.65rem;">vérifié par Google</span>
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       required
                                       placeholder="votre@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- ID Google --}}
                        @if($user->google_id)
                            <div class="mt-3 p-3 rounded" style="background:var(--neutral-surface-alt);">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-google text-muted"></i>
                                    <div>
                                        <div class="text-muted small" style="font-size:.75rem;">Compte Google associé</div>
                                        <div class="fw-semibold small" style="color:var(--neutral-text);">{{ $user->email }}</div>
                                    </div>
                                    <span class="badge ms-auto" style="background:var(--brand);color:#fff;font-size:.7rem;">Actif</span>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex align-items-center justify-content-between mt-4 pt-3"
                             style="border-top:1px solid var(--neutral-border);">
                            <div>
                                @if(session('status') === 'profile-updated')
                                    <span class="text-brand small"><i class="bi bi-check me-1"></i>Enregistré</span>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-floppy me-2"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ── Sécurité / Authentification Google ── --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-1" style="color:var(--neutral-text);">
                        <i class="bi bi-shield-lock me-2" style="color:var(--brand);"></i>Authentification
                    </h3>
                    <p class="text-muted mb-4" style="font-size:.875rem;">
                        Ce compte utilise exclusivement la connexion via Google OAuth 2.0.
                    </p>

                    <div class="row g-3">
                        <div class="col-12 col-sm-4">
                            <div class="p-3 h-100 text-center rounded" style="background:var(--neutral-surface-alt);border:1px solid var(--neutral-border);">
                                <i class="bi bi-lock d-block mb-2" style="color:var(--brand);font-size:1.5rem;"></i>
                                <div class="fw-semibold small" style="color:var(--neutral-text);">Mot de passe</div>
                                <div class="text-muted" style="font-size:.75rem;">Non requis</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="p-3 h-100 text-center rounded" style="background:var(--brand-tint);border:1px solid var(--brand-tint-strong);">
                                <i class="bi bi-shield-check d-block mb-2" style="color:var(--brand);font-size:1.5rem;"></i>
                                <div class="fw-semibold small" style="color:var(--brand);">OAuth 2.0</div>
                                <div class="text-muted" style="font-size:.75rem;">Actif</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="p-3 h-100 text-center rounded" style="background:var(--neutral-surface-alt);border:1px solid var(--neutral-border);">
                                <i class="bi bi-check-circle d-block mb-2" style="color:var(--brand);font-size:1.5rem;"></i>
                                <div class="fw-semibold small" style="color:var(--neutral-text);">Email</div>
                                <div class="text-muted" style="font-size:.75rem;">Vérifié</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Supprimer le compte ── --}}
            <div class="card border-0 shadow-sm" style="border-radius:12px;border:1px solid var(--neutral-border)!important;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold mb-1" style="color:var(--neutral-text);">
                        <i class="bi bi-exclamation-triangle me-2" style="color:var(--neutral-text-soft);"></i>Zone dangereuse
                    </h3>
                    <p class="text-muted mb-4" style="font-size:.875rem;">
                        La suppression du compte est irréversible. Toutes vos données seront définitivement effacées.
                    </p>

                    <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        <i class="bi bi-trash me-2"></i>Supprimer mon compte
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ── Modal confirmation suppression ── --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:12px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color:var(--neutral-text);">
                    <i class="bi bi-exclamation-triangle me-2" style="color:var(--neutral-text-soft);"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="p-3 rounded mb-3" style="background:var(--neutral-surface-alt);border:1px solid var(--neutral-border);">
                    <p class="mb-0 text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Cette action supprimera définitivement votre compte, vos évaluations, vos questions et vos participations. Elle ne peut pas être annulée.
                    </p>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Annuler
                </button>
                <form method="POST" action="{{ route('profile.destroy') }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Supprimer définitivement
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
