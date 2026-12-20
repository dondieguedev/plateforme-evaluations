<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            // Politique de score final quand plusieurs tentatives
            // 'best'    = meilleure note
            // 'worst'   = note la plus faible
            // 'average' = moyenne des notes
            // 'last'    = derniere tentative uniquement
            $table->string('score_policy')->default('best')->after('questions_per_attempt')
                  ->comment('Politique de note finale : best | worst | average | last');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('score_policy');
        });
    }
};
