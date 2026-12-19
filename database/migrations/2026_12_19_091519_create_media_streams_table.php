<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_streams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participation_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['camera', 'screen', 'audio'])->default('camera');
            $table->string('path');           // chemin du fichier stocke
            $table->string('mime')->nullable(); // video/webm, audio/webm...
            $table->unsignedBigInteger('size')->default(0); // octets
            $table->timestamps();
        });

        // Colonne note brute sur participations (points_obtenus / points_total)
        Schema::table('participations', function (Blueprint $table) {
            $table->decimal('points_earned', 8, 2)->nullable()->after('score')
                  ->comment('Points obtenus ex: 14');
            $table->decimal('points_total', 8, 2)->nullable()->after('points_earned')
                  ->comment('Points total ex: 20');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_streams');
        Schema::table('participations', function (Blueprint $table) {
            $table->dropColumn(['points_earned', 'points_total']);
        });
    }
};
