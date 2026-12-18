<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            // Afficher la note automatiquement apres soumission (correction auto QCM)
            $table->boolean('auto_grade')->default(false)->after('is_locked')
                  ->comment('Correction et affichage automatique de la note apres soumission');

            // Si triche detectee et auto_grade=true : mettre 0 automatiquement
            $table->boolean('zero_on_cheat')->default(false)->after('auto_grade')
                  ->comment('Mettre automatiquement 0 en cas de triche detectee');

            // Mode examen : surveillance stricte (plein ecran, anti-quitter)
            $table->boolean('exam_mode')->default(false)->after('zero_on_cheat')
                  ->comment('Active la surveillance stricte (fullscreen, detection quitter)');

            // Nombre max de violations avant blocage (0 = tolerance zero, bloque au 1er ecart)
            $table->unsignedTinyInteger('max_violations')->default(3)->after('exam_mode')
                  ->comment('Nombre de violations toleres avant blocage automatique');
        });

        // Colonne violations sur les participations
        Schema::table('participations', function (Blueprint $table) {
            $table->unsignedTinyInteger('violations')->default(0)->after('score')
                  ->comment('Nombre de violations detectees pendant le passage');
            $table->boolean('cheating_detected')->default(false)->after('violations')
                  ->comment('Triche avéree (seuil max_violations atteint)');
            $table->timestamp('blocked_at')->nullable()->after('cheating_detected')
                  ->comment('Date/heure du blocage automatique');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['auto_grade', 'zero_on_cheat', 'exam_mode', 'max_violations']);
        });
        Schema::table('participations', function (Blueprint $table) {
            $table->dropColumn(['violations', 'cheating_detected', 'blocked_at']);
        });
    }
};
