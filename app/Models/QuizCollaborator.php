<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizCollaborator extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'email',
        'user_id',
        'token',
        'accepted_at',
        'invited_by',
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

    public function invitedBy()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function isAccepted(): bool
    {
        return $this->accepted_at !== null;
    }

    public function accept(User $user): void
    {
        $this->update([
            'accepted_at' => now(),
            'user_id'     => $user->id,
        ]);
    }
}
