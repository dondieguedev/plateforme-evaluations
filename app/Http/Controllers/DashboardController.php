<?php

namespace App\Http\Controllers;

use App\Models\Participation;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ── Statistiques personnelles (créateur) ──────────────────────────
        $myQuizzes = Quiz::where('user_id', $user->id)
            ->withCount(['questions', 'participations'])
            ->latest()
            ->get();

        $myQuizIds = $myQuizzes->pluck('id');

        // Nombre total de mes évaluations
        $totalQuizzes = $myQuizzes->count();

        // Nombre total de participants sur mes évaluations
        $totalParticipants = Participation::whereIn('quiz_id', $myQuizIds)->count();

        // Taux de réussite moyen (participations gradées/completed avec score)
        $avgScore = Participation::whereIn('quiz_id', $myQuizIds)
            ->whereIn('status', ['completed', 'graded'])
            ->whereNotNull('score')
            ->avg('score');
        $avgScore = $avgScore ? round($avgScore) : null;

        // Temps moyen de passage (en minutes) - compatible PostgreSQL et MySQL
        $dbDriver = config('database.default');
        if ($dbDriver === 'pgsql') {
            $avgDuration = Participation::whereIn('quiz_id', $myQuizIds)
                ->whereIn('status', ['completed', 'graded'])
                ->whereNotNull('started_at')
                ->whereNotNull('completed_at')
                ->select(DB::raw("AVG(EXTRACT(EPOCH FROM (completed_at - started_at)) / 60) as avg_min"))
                ->value('avg_min');
        } else {
            $avgDuration = Participation::whereIn('quiz_id', $myQuizIds)
                ->whereIn('status', ['completed', 'graded'])
                ->whereNotNull('started_at')
                ->whereNotNull('completed_at')
                ->select(DB::raw('AVG(TIMESTAMPDIFF(MINUTE, started_at, completed_at)) as avg_min'))
                ->value('avg_min');
        }
        $avgDuration = $avgDuration ? round($avgDuration) : null;

        // ── Mes évaluations récentes actives (publiées/privées) ───────────
        $recentQuizzes = $myQuizzes
            ->whereIn('visibility', ['public', 'private'])
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        // ── Derniers résultats reçus sur mes évaluations ─────────────────
        $latestResults = Participation::whereIn('quiz_id', $myQuizIds)
            ->whereIn('status', ['completed', 'graded'])
            ->whereNotNull('score')
            ->with(['user', 'quiz'])
            ->latest('completed_at')
            ->take(5)
            ->get();

        // ── Stats en tant que participant ─────────────────────────────────
        $myParticipations = Participation::where('user_id', $user->id)
            ->with('quiz')
            ->latest()
            ->take(5)
            ->get();

        $myAvgScore = Participation::where('user_id', $user->id)
            ->whereIn('status', ['completed', 'graded'])
            ->whereNotNull('score')
            ->avg('score');
        $myAvgScore = $myAvgScore ? round($myAvgScore) : null;

        return view('dashboard', compact(
            'totalQuizzes',
            'totalParticipants',
            'avgScore',
            'avgDuration',
            'recentQuizzes',
            'latestResults',
            'myParticipations',
            'myAvgScore',
        ));
    }
}
