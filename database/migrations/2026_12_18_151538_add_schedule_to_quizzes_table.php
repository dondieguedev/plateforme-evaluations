<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            // Fenetre de passage : debut et fin optionnels
            // Si NULL : aucune restriction de créneau
            $table->timestamp('starts_at')->nullable()->after('visibility')
                  ->comment('Date et heure de debut de la fenetre de passage');
            $table->timestamp('ends_at')->nullable()->after('starts_at')
                  ->comment('Date et heure de fin de la fenetre de passage');

            // Verrou manuel : le createur peut bloquer/debloquer a tout moment
            $table->boolean('is_locked')->default(false)->after('ends_at')
                  ->comment('Bloque l acces pour tous les apprenants');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['starts_at', 'ends_at', 'is_locked']);
        });
    }
};
