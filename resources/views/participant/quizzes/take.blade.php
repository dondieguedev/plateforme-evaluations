@extends('layouts.app')

@section('title', $quiz->title)

@push('styles')
<style>
/* ═══ Exam layout ═══ */
body { background: var(--neutral-surface); }

.exam-topbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1050;
    background: #fff;
    border-bottom: 2px solid var(--brand);
    height: 60px;
    display: flex;
    align-items: center;
    padding: 0 1.5rem;
    gap: 1rem;
}

.exam-title {
    font-weight: 700;
    font-size: 1rem;
    color: var(--neutral-text);
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.timer-display {
    font-family: 'Courier New', monospace;
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--brand);
    letter-spacing: .05em;
    background: var(--brand-tint);
    border: 2px solid var(--brand);
    border-radius: 8px;
    padding: .2rem .75rem;
    min-width: 110px;
    text-align: center;
    transition: color .3s, background .3s, border-color .3s;
}
.timer-display.urgent {
    color: var(--neutral-text);
    background: var(--neutral-surface-alt);
    border-color: var(--neutral-text);
    animation: blink 1s infinite;
}
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.4} }

.progress-pill {
    font-size: .8rem;
    font-weight: 600;
    color: var(--neutral-text-soft);
    white-space: nowrap;
}

/* ═══ Camera PiP ═══ */
#camera-pip {
    position: fixed;
    bottom: 1.25rem;
    right: 1.25rem;
    z-index: 1040;
    width: 160px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,.35);
    border: 2px solid var(--brand);
    background: #000;
}
#camera-pip video {
    width: 100%;
    display: block;
    transform: scaleX(-1); /* miroir */
}
#camera-pip .pip-label {
    position: absolute;
    top: 4px; left: 6px;
    font-size: .65rem;
    font-weight: 700;
    color: #fff;
    background: rgba(50,107,101,.8);
    padding: 1px 5px;
    border-radius: 4px;
    pointer-events: none;
}

/* ═══ Question card ═══ */
.exam-wrapper {
    margin-top: 72px;
    min-height: calc(100vh - 72px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 1rem 2rem;
}

.question-card {
    background: #fff;
    border: 1px solid var(--neutral-border);
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,.07);
    max-width: 760px;
    width: 100%;
    overflow: hidden;
}

.question-header {
    background: var(--neutral-surface-alt);
    border-bottom: 1px solid var(--neutral-border);
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.question-counter {
    font-size: .85rem;
    font-weight: 700;
    color: var(--neutral-text-soft);
}

.question-points {
    font-size: .82rem;
    font-weight: 600;
    color: var(--brand);
    background: var(--brand-tint);
    border: 1px solid var(--brand-tint-strong);
    padding: .2rem .6rem;
    border-radius: 20px;
}

.question-body {
    padding: 1.75rem 1.5rem 1.5rem;
}

.question-text {
    font-size: 1.15rem;
    font-weight: 600;
    color: var(--neutral-text);
    line-height: 1.55;
    margin-bottom: 1.5rem;
}

/* Options */
.option-item {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .9rem 1.1rem;
    border: 2px solid var(--neutral-border);
    border-radius: 10px;
    cursor: pointer;
    transition: border-color .15s, background .15s;
    margin-bottom: .6rem;
}
.option-item:hover {
    border-color: var(--brand);
    background: var(--brand-tint);
}
.option-item input[type=radio]:checked ~ *,
.option-item:has(input:checked) {
    color: var(--brand);
}
.option-item:has(input:checked) {
    border-color: var(--brand);
    background: var(--brand-tint);
}
.option-label { font-size: 1rem; color: var(--neutral-text); flex: 1; cursor: pointer; }
.option-letter {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--neutral-surface-alt);
    color: var(--neutral-text-soft);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: .8rem;
    flex-shrink: 0;
    transition: background .15s, color .15s;
}
.option-item:has(input:checked) .option-letter {
    background: var(--brand);
    color: #fff;
}

/* Textarea */
.answer-textarea {
    width: 100%;
    min-height: 140px;
    border: 2px solid var(--neutral-border);
    border-radius: 10px;
    padding: .9rem 1rem;
    font-size: 1rem;
    font-family: inherit;
    resize: vertical;
    transition: border-color .15s;
    outline: none;
}
.answer-textarea:focus { border-color: var(--brand); }

/* File upload */
.file-zone {
    border: 2px dashed var(--neutral-border);
    border-radius: 10px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: border-color .15s, background .15s;
}
.file-zone:hover { border-color: var(--brand); background: var(--brand-tint); }

/* Footer nav */
.question-footer {
    padding: 1.25rem 1.5rem;
    border-top: 1px solid var(--neutral-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

/* Exam status bar */
#exam-status-bar {
    display: none;
    position: fixed;
    top: 60px; left: 0; right: 0;
    z-index: 1045;
    background: var(--brand);
    color: #fff;
    padding: .3rem 1.5rem;
    font-size: .78rem;
    font-weight: 600;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

/* Violation alert */
#exam-violation-alert {
    display: none;
    position: fixed;
    bottom: 1.5rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9000;
    background: var(--neutral-text);
    color: #fff;
    border-radius: 10px;
    padding: 1rem 1.5rem;
    max-width: 500px;
    width: 90%;
    box-shadow: 0 8px 24px rgba(0,0,0,.3);
    align-items: center;
    gap: 1rem;
}

/* Blocked screen */
#exam-blocked-screen {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: var(--neutral-text);
    color: #fff;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 2rem;
}
</style>
@endpush

@section('content')

{{-- ═══ MODAL PRÉ-DÉMARRAGE ═══ --}}
<div id="pre-start-modal" style="
    position:fixed;inset:0;z-index:9999;
    background:rgba(24,32,31,.92);
    display:flex;align-items:center;justify-content:center;padding:1rem;">
    <div style="background:#fff;border-radius:14px;max-width:540px;width:100%;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.35);">
        <div style="background:var(--brand);padding:1.5rem 2rem;">
            <h2 style="color:#fff;font-size:1.25rem;font-weight:700;margin:0;">
                <i class="bi bi-clipboard-check me-2"></i>Avant de commencer
            </h2>
        </div>
        <div style="padding:2rem;">
            <ul style="list-style:none;padding:0;margin:0 0 1.5rem;">
                @php
                    $rules = [
                        ['bi-wifi', 'Vérifiez que votre connexion Internet est stable et rapide.'],
                        ['bi-layout-text-window-reverse', 'Une seule question s\'affiche à la fois. Pas de retour en arrière possible.'],
                    ];
                    if ($quiz->exam_mode) {
                        $rules[] = ['bi-fullscreen', 'L\'évaluation passe en plein écran obligatoire.'];
                        $rules[] = ['bi-camera-video', 'La caméra, le microphone et l\'écran seront enregistrés en continu.'];
                        $rules[] = ['bi-eye-slash', 'Ne quittez JAMAIS cet écran. '.($quiz->max_violations ?? 3).' violation(s) = blocage automatique.'];
                    }
                    $rules[] = ['bi-clock', 'Le chronomètre démarre dès que vous cliquez sur Démarrer.'];
                @endphp
                @foreach($rules as [$icon, $text])
                <li style="display:flex;align-items:flex-start;gap:.75rem;padding:.6rem 0;border-bottom:1px solid var(--neutral-border);">
                    <i class="bi {{ $icon }} flex-shrink-0 mt-1" style="color:var(--brand);font-size:1.1rem;"></i>
                    <span style="font-size:.95rem;color:var(--neutral-text);">{{ $text }}</span>
                </li>
                @endforeach
            </ul>
            <button id="btn-start-exam" class="btn btn-primary w-100" style="font-size:1.05rem;">
                <i class="bi bi-play-circle me-2"></i>Je comprends, démarrer l'évaluation
            </button>
        </div>
    </div>
</div>

{{-- ═══ BARRES D'ÉTAT EXAMEN ═══ --}}
@if($quiz->exam_mode)
<div id="exam-status-bar">
    <span><i class="bi bi-shield-check me-1"></i>Mode examen - Surveillance active</span>
    <span style="background:rgba(255,255,255,.2);padding:.15rem .5rem;border-radius:20px;">
        Violations : <span id="violations-count">{{ $participation->violations ?? 0 }}</span> / {{ $quiz->max_violations ?? 3 }}
    </span>
</div>

<div id="exam-violation-alert">
    <i class="bi bi-exclamation-triangle-fill flex-shrink-0" style="font-size:1.5rem;"></i>
    <span id="exam-warn-msg"></span>
</div>

<div id="exam-blocked-screen">
    <i class="bi bi-lock-fill" style="font-size:4rem;margin-bottom:1rem;opacity:.7;"></i>
    <h2 style="font-size:2rem;font-weight:800;">Évaluation bloquée</h2>
    <p style="font-size:1.1rem;opacity:.8;max-width:450px;">
        Nombre de violations dépassé. Copie transmise automatiquement.
        @if($quiz->zero_on_cheat) Note : 0. @endif
    </p>
    <p style="opacity:.6;font-size:.9rem;margin-top:1rem;">Redirection...</p>
</div>
@endif

{{-- ═══ CAMÉRA PiP ═══ --}}
@if($quiz->exam_mode)
<div id="camera-pip" style="display:none;">
    <div class="pip-label"><i class="bi bi-camera-video me-1"></i>Live</div>
    <video id="camera-video" autoplay muted playsinline></video>
</div>
@endif

{{-- ═══ BARRE SUPÉRIEURE ═══ --}}
<div class="exam-topbar">
    <span class="exam-title">{{ $quiz->title }}</span>
    <span class="progress-pill" id="q-counter">Question <span id="q-current">1</span> / {{ $questions->count() }}</span>
    <div class="timer-display" id="timer-display">{{ gmdate('H:i:s', $remainingSeconds) }}</div>
</div>

{{-- ═══ FORMULAIRE ═══ --}}
<form id="quiz-form"
      method="POST"
      action="{{ route('participant.quizzes.finish', [$quiz, $participation]) }}"
      enctype="multipart/form-data">
    @csrf

    <div class="exam-wrapper">

        @foreach($questions as $index => $question)
        <div class="question-card question-page" id="page-{{ $index }}"
             style="{{ $index > 0 ? 'display:none;' : '' }}">

            <div class="question-header">
                <span class="question-counter">Question {{ $index + 1 }} sur {{ $questions->count() }}</span>
                <span class="question-points"><i class="bi bi-star-fill me-1"></i>{{ $question->points }} point{{ $question->points > 1 ? 's' : '' }}</span>
            </div>

            <div class="question-body">
                <p class="question-text">{{ $question->question_text }}</p>

                {{-- Image illustrative --}}
                @if($question->image_path)
                    <div class="mb-4">
                        <img src="{{ Storage::url($question->image_path) }}"
                             alt="Image de la question"
                             style="max-width:100%;max-height:320px;border-radius:10px;border:1px solid var(--neutral-border);display:block;"
                             loading="lazy">
                    </div>
                @endif

                {{-- QCM - une réponse --}}
                @if($question->type === 'multiple_choice')
                    @foreach($question->options ?? [] as $optIdx => $option)
                    <label class="option-item">
                        <input type="radio"
                               name="answers[{{ $question->id }}]"
                               value="{{ $optIdx }}"
                               data-qid="{{ $question->id }}"
                               {{ optional($question->answers->first())->answer_content == $optIdx ? 'checked' : '' }}
                               style="width:18px;height:18px;accent-color:var(--brand);flex-shrink:0;">
                        <span class="option-letter">{{ chr(65 + $optIdx) }}</span>
                        <span class="option-label">{{ $option }}</span>
                    </label>
                    @endforeach

                {{-- Réponses multiples --}}
                @elseif($question->type === 'multiple_answer')
                    @php $savedMulti = (array)(optional($question->answers->first())->answer_content ?? []); @endphp
                    @foreach($question->options ?? [] as $optIdx => $option)
                    <label class="option-item">
                        <input type="checkbox"
                               name="answers[{{ $question->id }}][]"
                               value="{{ $optIdx }}"
                               data-qid="{{ $question->id }}"
                               {{ in_array($optIdx, $savedMulti) ? 'checked' : '' }}
                               style="width:18px;height:18px;accent-color:var(--brand);flex-shrink:0;">
                        <span class="option-letter">{{ chr(65 + $optIdx) }}</span>
                        <span class="option-label">{{ $option }}</span>
                    </label>
                    @endforeach

                {{-- Texte libre --}}
                @elseif($question->type === 'text')
                    <textarea class="answer-textarea"
                              name="answers[{{ $question->id }}]"
                              data-qid="{{ $question->id }}"
                              placeholder="Rédigez votre réponse ici...">{{ optional($question->answers->first())->answer_content ?? '' }}</textarea>

                {{-- Fichier --}}
                @elseif($question->type === 'file')
                    @if(optional($question->answers->first())->file_path)
                        <div class="alert alert-primary mb-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Fichier déjà déposé.
                            <a href="{{ Storage::url($question->answers->first()->file_path) }}" target="_blank" class="ms-2">Voir le fichier</a>
                        </div>
                    @endif
                    <label class="file-zone d-block" for="file_{{ $question->id }}">
                        <i class="bi bi-cloud-upload" style="font-size:2.5rem;color:var(--brand);display:block;margin-bottom:.5rem;"></i>
                        <div class="fw-semibold">Cliquez ou déposez votre fichier ici</div>
                        <div class="text-muted small mt-1">PDF, Word, ZIP, images, TXT</div>
                    </label>
                    <input type="file" id="file_{{ $question->id }}"
                           name="files[{{ $question->id }}]"
                           data-qid="{{ $question->id }}"
                           accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png,.txt"
                           style="display:none;">
                @endif
            </div>

            <div class="question-footer">
                <div></div>{{-- Pas de bouton Précédent --}}
                @if($index < $questions->count() - 1)
                    <button type="button"
                            class="btn btn-primary"
                            onclick="goToQuestion({{ $index + 1 }})">
                        Question suivante <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                @else
                    {{-- Dernière question : bouton Soumettre --}}
                    <button type="submit" class="btn btn-primary" id="btn-submit-final">
                        <i class="bi bi-check-circle me-2"></i>Terminer l'évaluation
                    </button>
                @endif
            </div>

        </div>
        @endforeach

    </div>
</form>

@push('scripts')
<script>
(function () {
    'use strict';

    /* ── Variables globales ── */
    let remainingSeconds = {{ $remainingSeconds }};
    let timerInterval;
    let hasSubmitted    = false;
    const totalQ        = {{ $questions->count() }};
    const SUBMIT_ROUTE  = "{{ route('participant.quizzes.submit', [$quiz, $participation]) }}";
    const CSRF          = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    @if($quiz->exam_mode)
    const VIOLATION_ROUTE = "{{ route('participant.quizzes.violation', [$quiz, $participation]) }}";
    const MAX_VIOLATIONS  = {{ $quiz->max_violations ?? 3 }};
    const MEDIA_ROUTE     = "{{ route('participant.quizzes.media', [$quiz, $participation]) }}";
    let violations        = {{ $participation->violations ?? 0 }};
    let isBlocked         = {{ $participation->cheating_detected ? 'true' : 'false' }};
    let mediaRecorders    = {};
    @endif

    /* ══════════ TIMER H:MM:SS ══════════ */
    function formatTime(s) {
        const h  = Math.floor(s / 3600);
        const m  = Math.floor((s % 3600) / 60);
        const sc = s % 60;
        return `${h}:${String(m).padStart(2,'0')}:${String(sc).padStart(2,'0')}`;
    }

    function startTimer() {
        const el = document.getElementById('timer-display');
        el.textContent = formatTime(remainingSeconds);

        timerInterval = setInterval(() => {
            remainingSeconds--;
            el.textContent = formatTime(remainingSeconds);

            if (remainingSeconds <= 300) el.classList.add('urgent');

            if (remainingSeconds <= 0) {
                clearInterval(timerInterval);
                autoSubmit();
            }
        }, 1000);
    }

    async function autoSubmit() {
        if (hasSubmitted) return;
        hasSubmitted = true;
        await saveAnswers();
        document.getElementById('quiz-form').submit();
    }

    /* ══════════ NAVIGATION UNE PAR PAGE ══════════ */
    window.goToQuestion = function (idx) {
        document.querySelectorAll('.question-page').forEach(p => p.style.display = 'none');
        const page = document.getElementById('page-' + idx);
        if (page) {
            page.style.display = 'flex';
            page.style.flexDirection = 'column';
            document.getElementById('q-current').textContent = idx + 1;
            window.scrollTo({top: 0, behavior: 'smooth'});
            saveAnswers();
        }
    };

    /* ══════════ SAUVEGARDE AJAX ══════════ */
    async function saveAnswers() {
        const form     = document.getElementById('quiz-form');
        const formData = new FormData(form);
        try {
            await fetch(SUBMIT_ROUTE, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF },
                body: formData
            });
        } catch (e) { /* silencieux */ }
    }

    /* ══════════ SOUMISSION FINALE ══════════ */
    document.getElementById('quiz-form').addEventListener('submit', function (e) {
        if (hasSubmitted) { e.preventDefault(); return; }
        hasSubmitted = true;
        const btn = document.getElementById('btn-submit-final');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi en cours...';
        }
    });

    @if($quiz->exam_mode)
    /* ══════════ ENREGISTREMENT MÉDIA (caméra + micro + écran) ══════════ */
    async function startMedia() {
        const streams = {};

        /* 1. Caméra + micro */
        try {
            streams.camera = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            const camVideo = document.getElementById('camera-video');
            if (camVideo) {
                camVideo.srcObject = streams.camera;
                document.getElementById('camera-pip').style.display = 'block';
            }
        } catch (e) { console.warn('Caméra/micro refusé:', e.message); }

        /* 2. Capture écran */
        try {
            streams.screen = await navigator.mediaDevices.getDisplayMedia({ video: true, audio: false });
        } catch (e) { console.warn('Capture écran refusée:', e.message); }

        /* 3. Démarrer les enregistreurs */
        const types = [
            { key: 'camera', stream: streams.camera, type: 'camera' },
            { key: 'screen', stream: streams.screen, type: 'screen' },
        ];

        for (const { key, stream, type } of types) {
            if (!stream) continue;
            try {
                const rec = new MediaRecorder(stream, { mimeType: 'video/webm;codecs=vp8,opus' });
                rec.ondataavailable = async (e) => {
                    if (e.data && e.data.size > 0 && !isBlocked) {
                        const fd = new FormData();
                        fd.append('chunk', new Blob([e.data], { type: e.data.type }), `chunk.webm`);
                        fd.append('type', type);
                        fd.append('_token', CSRF);
                        try {
                            await fetch(MEDIA_ROUTE, { method: 'POST', body: fd });
                        } catch {}
                    }
                };
                rec.start(10000); // chunk toutes les 10 secondes
                mediaRecorders[key] = rec;
            } catch (e) { console.warn(`MediaRecorder ${key}:`, e.message); }
        }
    }

    /* ══════════ ANTI-TRICHE ══════════ */
    function requestFullscreen() {
        const el = document.documentElement;
        try { (el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen).call(el); } catch {}
    }

    async function reportViolation(reason) {
        if (isBlocked) return;
        try {
            const r = await fetch(VIOLATION_ROUTE, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ reason })
            });
            const d = await r.json();
            violations = d.violations;
            document.getElementById('violations-count').textContent = violations;

            if (d.blocked) {
                isBlocked = true;
                document.getElementById('exam-blocked-screen').style.display = 'flex';
                Object.values(mediaRecorders).forEach(rec => { try { rec.stop(); } catch {} });
                setTimeout(() => { window.location.href = d.redirect; }, 4000);
            } else {
                showWarning(d.message);
            }
        } catch {}
    }

    function showWarning(msg) {
        const el = document.getElementById('exam-violation-alert');
        document.getElementById('exam-warn-msg').textContent = msg;
        el.style.display = 'flex';
        setTimeout(() => { el.style.display = 'none'; }, 7000);
    }

    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement && !isBlocked) {
            reportViolation('quit_fullscreen');
            setTimeout(requestFullscreen, 1500);
        }
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden && !isBlocked) reportViolation('tab_switch');
    });
    window.addEventListener('blur', () => {
        if (!isBlocked) reportViolation('window_blur');
    });
    document.addEventListener('contextmenu', e => e.preventDefault());
    document.addEventListener('copy',  e => e.preventDefault());
    document.addEventListener('paste', e => e.preventDefault());
    document.addEventListener('keydown', e => {
        if (e.key === 'F11') { e.preventDefault(); return; }
        if (e.ctrlKey && ['w','t','n'].includes(e.key.toLowerCase())) { e.preventDefault(); return; }
        if (e.key === 'PrintScreen') { e.preventDefault(); reportViolation('screenshot'); }
    });
    @endif

    /* ══════════ DÉMARRAGE ══════════ */
    document.getElementById('btn-start-exam').addEventListener('click', async function () {
        document.getElementById('pre-start-modal').style.display = 'none';

        @if($quiz->exam_mode)
        requestFullscreen();
        document.getElementById('exam-status-bar').style.display = 'flex';
        await startMedia();
        @endif

        startTimer();

        /* Sauvegarde auto toutes les 30s */
        setInterval(() => { if (!hasSubmitted) saveAnswers(); }, 30000);

        /* Montrer la première page */
        const first = document.getElementById('page-0');
        if (first) { first.style.display = 'flex'; first.style.flexDirection = 'column'; }
    });

    /* Empêcher fermeture accidentelle */
    window.addEventListener('beforeunload', e => {
        if (!hasSubmitted && remainingSeconds > 0) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

})();
</script>
@endpush

@endsection
