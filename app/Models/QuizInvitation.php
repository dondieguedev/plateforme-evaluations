<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'email',
        'token',
        'accepted_at',
        'user_id',
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** L'invitation a-t-elle été acceptée ? */
    public function isAccepted(): bool
    {
        return $this->accepted_at !== null;
    }

    /** Lie l'invitation à un compte utilisateur après connexion Google */
    public function accept(User $user): void
    {
        $this->update([
            'accepted_at' => now(),
            'user_id'     => $user->id,
        ]);
    }
}
