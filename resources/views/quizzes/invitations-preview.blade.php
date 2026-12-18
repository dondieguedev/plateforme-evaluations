@extends('layouts.app')

@section('title', 'Aperçu des invitations - ' . $quiz->title)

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
        <a class="nav-link active" href="{{ route('quizzes.invitations.index', $quiz) }}">
            <i class="bi bi-person-plus me-2"></i>Invitations
        </a>
        <a class="nav-link" href="{{ route('quizzes.questions', $quiz) }}">
            <i class="bi bi-question-circle me-2"></i>Questions
        </a>
    </nav>

    {{-- Titre --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Aperçu de l'import</h4>
            <span class="text-muted small">{{ $quiz->title }}</span>
        </div>
        <a href="{{ route('quizzes.invitations.index', $quiz) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-x-lg me-1"></i>Annuler
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="alert alert-primary d-flex align-items-start mb-4">
        <i class="bi bi-info-circle me-2 mt-1"></i>
        <div>
            <strong>{{ count($rows) }}</strong> adresse(s) détectée(s) dans le fichier :
            <strong>{{ $newCount }}</strong> nouvelle(s)
            @if($existingCount > 0)
                et <strong>{{ $existingCount }}</strong> déjà invitée(s) (ignorées automatiquement)
            @endif.
            <br>
            <span class="small">Vérifiez la liste, décochez les adresses à exclure, puis confirmez. Aucun email n'a encore été envoyé.</span>
        </div>
    </div>

    <form method="POST"
          action="{{ route('quizzes.invitations.confirm', [$quiz, $token]) }}"
          id="confirmForm">
        @csrf
        <input type="hidden" name="selected" id="selectedField">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                {{-- Barre d'outils --}}
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-12 col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchInput" class="form-control" placeholder="Rechercher une adresse…">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 text-md-end">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnSelectAll">
                            <i class="bi bi-check2-square me-1"></i>Tout cocher
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnSelectNone">
                            <i class="bi bi-square me-1"></i>Tout décocher
                        </button>
                    </div>
                </div>

                {{-- Liste --}}
                <div class="table-responsive" style="max-height:480px; overflow-y:auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light" style="position:sticky; top:0; z-index:1;">
                            <tr>
                                <th style="width:50px;">
                                    <input type="checkbox" class="form-check-input" id="checkAll" checked>
                                </th>
                                <th style="width:60px;">#</th>
                                <th>Email</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody id="emailRows">
                            @foreach($rows as $i => $row)
                                <tr data-email="{{ $row['email'] }}" class="{{ $row['exists'] ? 'text-muted' : '' }}">
                                    <td>
                                        <input type="checkbox"
                                               class="form-check-input email-check"
                                               value="{{ $row['email'] }}"
                                               {{ $row['exists'] ? 'disabled' : 'checked' }}>
                                    </td>
                                    <td class="text-muted small">{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $row['email'] }}</td>
                                    <td>
                                        @if($row['exists'])
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-clock me-1"></i>Déjà invité
                                            </span>
                                        @else
                                            <span class="badge bg-primary">
                                                <i class="bi bi-plus-circle me-1"></i>Nouveau
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div id="noResult" class="text-center text-muted py-4 d-none">
                    Aucune adresse ne correspond à la recherche.
                </div>

                {{-- Pied : compteur + validation --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                    <div>
                        <span class="fw-semibold" id="selectedCount">0</span>
                        invitation(s) à envoyer
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('quizzes.invitations.index', $quiz) }}" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="bi bi-send me-2"></i>Confirmer et envoyer
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checks      = Array.from(document.querySelectorAll('.email-check:not(:disabled)'));
    const rows        = Array.from(document.querySelectorAll('#emailRows tr'));
    const countEl     = document.getElementById('selectedCount');
    const checkAll    = document.getElementById('checkAll');
    const searchInput = document.getElementById('searchInput');
    const noResult    = document.getElementById('noResult');
    const btnSubmit   = document.getElementById('btnSubmit');
    const form        = document.getElementById('confirmForm');
    const field       = document.getElementById('selectedField');

    function isVisible(cb) {
        return cb.closest('tr').style.display !== 'none';
    }

    function updateCount() {
        const n = checks.filter(cb => cb.checked).length;
        countEl.textContent = n;
        btnSubmit.disabled = n === 0;
    }

    function setVisible(state) {
        checks.forEach(cb => { if (isVisible(cb)) cb.checked = state; });
        updateCount();
    }

    checks.forEach(cb => cb.addEventListener('change', updateCount));

    checkAll.addEventListener('change', () => setVisible(checkAll.checked));
    document.getElementById('btnSelectAll').addEventListener('click', () => { checkAll.checked = true; setVisible(true); });
    document.getElementById('btnSelectNone').addEventListener('click', () => { checkAll.checked = false; setVisible(false); });

    searchInput.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        let visible = 0;
        rows.forEach(tr => {
            const match = tr.dataset.email.includes(q);
            tr.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        noResult.classList.toggle('d-none', visible > 0);
    });

    // Un seul champ caché (évite la limite max_input_vars de PHP avec beaucoup d'emails)
    form.addEventListener('submit', function (e) {
        const selected = checks.filter(cb => cb.checked).map(cb => cb.value);
        if (selected.length === 0) {
            e.preventDefault();
            return;
        }
        field.value = selected.join('\n');
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi en cours…';
    });

    updateCount();
});
</script>
@endsection