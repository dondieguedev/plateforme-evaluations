<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            $table->string('email');
            $table->string('token', 64)->unique();
            // null = invitation en attente, true = acceptée (apprenant connecté)
            $table->timestamp('accepted_at')->nullable();
            // id de l'utilisateur une fois qu'il s'est connecté
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();

            $table->unique(['quiz_id', 'email']); // évite les doublons d'invitation
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_invitations');
    }
};
