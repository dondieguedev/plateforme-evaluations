<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizInvitationController;
use App\Http\Controllers\QuizCollaboratorController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Quiz routes
    Route::resource('quizzes', QuizController::class);
    Route::get('/quizzes/{quiz}/questions', [QuizController::class, 'questions'])->name('quizzes.questions');
    Route::get('/quizzes/{quiz}/participations', [QuizController::class, 'participations'])->name('quizzes.participations');
    Route::post('/quizzes/{quiz}/toggle-lock', [QuizController::class, 'toggleLock'])->name('quizzes.toggle-lock');
    Route::post('/quizzes/{quiz}/re-correct-all', [QuizController::class, 'reCorrectAll'])->name('quizzes.re-correct-all');

    // Surveillants / collaborateurs
    Route::get('/quizzes/{quiz}/collaborators', [QuizCollaboratorController::class, 'index'])->name('quizzes.collaborators');
    Route::post('/quizzes/{quiz}/collaborators', [QuizCollaboratorController::class, 'store'])->name('quizzes.collaborators.store');
    Route::post('/quizzes/{quiz}/collaborators/{collaborator}/resend', [QuizCollaboratorController::class, 'resend'])->name('quizzes.collaborators.resend');
    Route::delete('/quizzes/{quiz}/collaborators/{collaborator}', [QuizCollaboratorController::class, 'destroy'])->name('quizzes.collaborators.destroy');

    // Invitations (quiz privé)
    Route::get('/quizzes/{quiz}/invitations', [QuizInvitationController::class, 'index'])->name('quizzes.invitations');
    Route::get('quizzes/{quiz}/invitations/preview/{token}', [QuizInvitationController::class, 'preview'])
        ->name('quizzes.invitations.preview');

    Route::post('quizzes/{quiz}/invitations/confirm/{token}', [QuizInvitationController::class, 'confirm'])
        ->name('quizzes.invitations.confirm');
    Route::post('/quizzes/{quiz}/invitations', [QuizInvitationController::class, 'store'])->name('quizzes.invitations.store');
    Route::post('/quizzes/{quiz}/invitations/import', [QuizInvitationController::class, 'importExcel'])->name('quizzes.invitations.import');
    Route::post('/quizzes/{quiz}/invitations/{invitation}/resend', [QuizInvitationController::class, 'resend'])->name('quizzes.invitations.resend');
    Route::delete('/quizzes/{quiz}/invitations/{invitation}', [QuizInvitationController::class, 'destroy'])->name('quizzes.invitations.destroy');
    
    // Routes pour les questions
    Route::prefix('quizzes/{quiz}')->group(function () {
        Route::get('/questions/create', [QuestionController::class, 'create'])->name('questions.create');
        Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
        Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
        Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    });

    // Routes pour passer les quizzes
    Route::prefix('participant')->name('participant.')->group(function () {
        Route::get('/quizzes', [ParticipantController::class, 'index'])->name('quizzes.index');
        Route::get('/quizzes/{quiz}', [ParticipantController::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/start', [ParticipantController::class, 'start'])->name('quizzes.start');
        
        Route::prefix('quizzes/{quiz}/participations/{participation}')->group(function () {
            Route::get('/', [ParticipantController::class, 'take'])->name('quizzes.take');
            Route::post('/submit', [ParticipantController::class, 'submit'])->name('quizzes.submit');
            Route::post('/finish', [ParticipantController::class, 'finish'])->name('quizzes.finish');
            Route::get('/result', [ParticipantController::class, 'result'])->name('quizzes.result');
            Route::post('/violation', [ParticipantController::class, 'reportViolation'])->name('quizzes.violation');
            // Upload chunk media (caméra / écran / audio)
            Route::post('/media', [ParticipantController::class, 'uploadMedia'])->name('quizzes.media');
        });
    });

    Route::get('/quizzes/{quiz}/participations', [QuizController::class, 'participations'])
        ->name('quizzes.participations');
    
    Route::get('/quizzes/{quiz}/participations/{participation}', [QuizController::class, 'showParticipation'])
        ->name('quizzes.participation.show');
    
    Route::post('/quizzes/{quiz}/participations/{participation}/correct', [QuizController::class, 'correctAnswer'])
        ->name('quizzes.participation.correct');
    
    Route::post('/quizzes/{quiz}/participations/{participation}/validate', [QuizController::class, 'validateCorrections'])
        ->name('quizzes.participation.validate');

    Route::post('/quizzes/{quiz}/participations/{participation}/auto-correct', [QuizController::class, 'autoCorrectAll'])
        ->name('quizzes.participation.auto-correct');

    Route::post('/quizzes/{quiz}/participations/{participation}/authorize-repass', [QuizController::class, 'authorizeRepass'])
        ->name('quizzes.participation.authorize-repass');
});

require __DIR__.'/auth.php';