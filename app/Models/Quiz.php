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
    ];

    protected $casts = [
        'is_published' => 'boolean',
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