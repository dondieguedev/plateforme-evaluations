<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            // Remplace is_published par un champ visibility à 3 états
            // 'draft'   = brouillon — visible uniquement par le créateur
            // 'public'  = public — visible par tous les apprenants connectés
            // 'private' = privé — visible uniquement par les apprenants invités
            $table->string('visibility')->default('draft')->after('is_published');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('visibility');
        });
    }
};
