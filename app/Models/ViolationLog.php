<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViolationLog extends Model
{
    protected $fillable = [
        'participation_id',
        'reason',
        'description',
        'violation_number',
        'is_fatal',
    ];

    protected $casts = ['is_fatal' => 'boolean'];

    public function participation()
    {
        return $this->belongsTo(Participation::class);
    }

    // Descriptions lisibles par raison
    public static function describe(string $reason): string
    {
        return match($reason) {
            'quit_fullscreen'  => 'Quitter le plein ecran',
            'tab_switch'       => 'Changement d\'onglet ou de fenetre',
            'window_blur'      => 'Perte de focus de la fenetre',
            'screenshot'       => 'Tentative de capture d\'ecran',
            'copy_attempt'     => 'Tentative de copier-coller',
            'blocked_on_cheat' => 'Blocage automatique (seuil de violations atteint)',
            default            => ucfirst(str_replace('_', ' ', $reason)),
        };
    }
}
