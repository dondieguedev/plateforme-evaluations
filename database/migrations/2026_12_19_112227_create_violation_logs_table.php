<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('violation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participation_id')->constrained()->onDelete('cascade');
            // Type de violation
            $table->string('reason');   // quit_fullscreen | tab_switch | window_blur | screenshot | ...
            // Description lisible
            $table->string('description');
            // Numero de violation (1ere, 2e, 3e...)
            $table->unsignedTinyInteger('violation_number');
            // Est-ce la violation fatale (qui a declenche le blocage) ?
            $table->boolean('is_fatal')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violation_logs');
    }
};
