<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->boolean('randomize_questions')
                  ->default(false)
                  ->after('max_violations')
                  ->comment('Afficher les questions dans un ordre aleatoire pour chaque tentative');
        });

        // Stocker l'ordre des questions par tentative
        Schema::table('participations', function (Blueprint $table) {
            $table->json('question_order')
                  ->nullable()
                  ->after('attempt_number')
                  ->comment('Ordre des questions pour cette tentative (IDs en JSON)');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('randomize_questions');
        });
        Schema::table('participations', function (Blueprint $table) {
            $table->dropColumn('question_order');
        });
    }
};
