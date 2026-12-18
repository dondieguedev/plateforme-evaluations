<?php

namespace App\Http\Controllers;

use App\Models\Participation;
use App\Models\Quiz;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        // Statistiques globales de la plateforme (page d'accueil publique)
        $stats = [
            // Nombre total d'évaluations publiées
            'quizzes'      => Quiz::whereIn('visibility', ['public', 'private'])->count(),
            // Nombre total d'apprenants inscrits
            'users'        => User::count(),
            // Nombre total de participations complètes
            'participations' => Participation::whereIn('status', ['completed', 'graded'])->count(),
            // Taux de réussite global moyen
            'avg_score'    => Participation::whereIn('status', ['completed', 'graded'])
                                ->whereNotNull('score')
                                ->avg('score'),
        ];

        $stats['avg_score'] = $stats['avg_score'] ? round($stats['avg_score']) : null;

        return view('welcome', compact('stats'));
    }
}
