<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_collaborators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            // Email de la personne invitée (avant qu'elle ait un compte)
            $table->string('email');
            // ID de l'utilisateur une fois qu'il s'est connecté
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            // Token d'invitation unique
            $table->string('token', 64)->unique();
            // Date d'acceptation
            $table->timestamp('accepted_at')->nullable();
            // Invité par
            $table->foreignId('invited_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['quiz_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_collaborators');
    }
};
