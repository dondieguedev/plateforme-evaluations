<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            // Nombre max de tentatives autorisees (null = illimite)
            $table->unsignedTinyInteger('max_attempts')
                  ->nullable()
                  ->after('randomize_questions')
                  ->comment('Nombre max de tentatives par apprenant. null = illimite');

            // Nombre de questions par tentative (null = toutes)
            // Utile en mode aleatoire : ex. 20 questions tirées sur 50
            $table->unsignedSmallInteger('questions_per_attempt')
                  ->nullable()
                  ->after('max_attempts')
                  ->comment('Nombre de questions a afficher par tentative. null = toutes');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['max_attempts', 'questions_per_attempt']);
        });
    }
};
