<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'duration',
        'is_published',
        'visibility',
        'starts_at',
        'ends_at',
        'is_locked',
        'auto_grade',
        'zero_on_cheat',
        'exam_mode',
        'max_violations',
        'randomize_questions',
        'max_attempts',
        'questions_per_attempt',
        'score_policy',
    ];

    protected $casts = [
        'is_published'        => 'boolean',
        'is_locked'           => 'boolean',
        'auto_grade'          => 'boolean',
        'zero_on_cheat'       => 'boolean',
        'exam_mode'           => 'boolean',
        'randomize_questions' => 'boolean',
        'starts_at'           => 'datetime',
        'ends_at'             => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function participations()
    {
        return $this->hasMany(Participation::class);
    }

    public function invitations()
    {
        return $this->hasMany(QuizInvitation::class);
    }

    public function collaborators()
    {
        return $this->hasMany(QuizCollaborator::class);
    }

    /**
     * Vérifie si un utilisateur peut gérer ce quiz
     * (créateur ou collaborateur accepté)
     */
    public function canBeManagedBy(User $user): bool
    {
        if ($this->user_id === $user->id) {
            return true;
        }
        return $this->collaborators()
            ->where('user_id', $user->id)
            ->whereNotNull('accepted_at')
            ->exists();
    }

    /** Vérifie si un email est invité à ce quiz privé */
    public function isEmailInvited(string $email): bool
    {
        return $this->invitations()->where('email', $email)->exists();
    }

    /** Vérifie si un user (par email ou user_id) a accès au quiz privé */
    public function userIsInvited(User $user): bool
    {
        return $this->invitations()
            ->where(function ($q) use ($user) {
                $q->where('email', $user->email)
                  ->orWhere('user_id', $user->id);
            })
            ->exists();
    }

    /**
     * Scope pour les quizzes publiés
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /** Scope public ou privé (accessibles en tant que participant) */
    public function scopeAccessibleBy($query, User $user)
    {
        return $query->where(function ($q) use ($user) {
            // Publics
            $q->where('visibility', 'public')
              // OU privés avec invitation pour cet utilisateur
              ->orWhere(function ($q2) use ($user) {
                  $q2->where('visibility', 'private')
                     ->whereHas('invitations', function ($q3) use ($user) {
                         $q3->where('email', $user->email)
                            ->orWhere('user_id', $user->id);
                     });
              });
        });
    }

    /**
     * Le quiz est-il verrouillé par le createur ?
     */
    public function isLocked(): bool
    {
        return (bool) $this->is_locked;
    }

    /**
     * La fenetre de passage est-elle ouverte maintenant ?
     * - Si starts_at et ends_at sont null : pas de restriction
     * - Sinon : on doit etre dans l'intervalle
     */
    public function isWindowOpen(): bool
    {
        $now = now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false; // pas encore commencé
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false; // terminé
        }

        return true;
    }

    /**
     * Raison pour laquelle un apprenant ne peut pas démarrer.
     * Retourne null si tout est bon.
     */
    public function accessBlockReason(): ?string
    {
        if ($this->is_locked) {
            return 'Cette évaluation est actuellement bloquée par le créateur.';
        }

        $now = now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return 'Cette évaluation ne sera disponible qu\'à partir du '
                . $this->starts_at->translatedFormat('d/m/Y à H:i') . '.';
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return 'La période de passage de cette évaluation est terminée depuis le '
                . $this->ends_at->translatedFormat('d/m/Y à H:i') . '.';
        }

        return null;
    }

    /**
     * Calcule la note finale d'un apprenant selon la politique de score
     * Retourne ['score' => %, 'points_earned' => X, 'points_total' => Y, 'attempt_count' => N]
     */
    public function computeFinalScore(\App\Models\User $user): array
    {
        $attempts = $this->participations()
            ->where('user_id', $user->id)
            ->whereIn('status', ['completed', 'graded'])
            ->whereNotNull('score')
            ->orderBy('attempt_number')
            ->get();

        if ($attempts->isEmpty()) {
            return ['score' => null, 'points_earned' => null, 'points_total' => null, 'attempt_count' => 0];
        }

        $pointsTotal = $this->questions()->sum('points');

        $chosen = match ($this->score_policy) {
            'best'    => $attempts->sortByDesc('score')->first(),
            'worst'   => $attempts->sortBy('score')->first(),
            'last'    => $attempts->last(),
            'average' => null, // traite séparément
            default   => $attempts->sortByDesc('score')->first(),
        };

        if ($this->score_policy === 'average') {
            $avgScore        = round($attempts->avg('score'), 2);
            $avgPointsEarned = $pointsTotal > 0 ? round($avgScore * $pointsTotal / 100, 2) : 0;
            return [
                'score'         => $avgScore,
                'points_earned' => $avgPointsEarned,
                'points_total'  => $pointsTotal,
                'attempt_count' => $attempts->count(),
            ];
        }

        return [
            'score'         => $chosen->score,
            'points_earned' => $chosen->points_earned,
            'points_total'  => $chosen->points_total ?? $pointsTotal,
            'attempt_count' => $attempts->count(),
        ];
    }

    /**
     * Vérifie si un utilisateur a déjà participé à ce quiz
     */
    public function hasUserParticipated($userId)
    {
        return $this->participations()->where('user_id', $userId)->exists();
    }

    /**
     * Récupère la participation en cours d'un utilisateur
     */
    public function getUserParticipation($userId)
    {
        return $this->participations()
            ->where('user_id', $userId)
            ->whereIn('status', ['in_progress', 'completed'])
            ->first();
    }
}