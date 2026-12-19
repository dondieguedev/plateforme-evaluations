<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participations', function (Blueprint $table) {
            // Numero de tentative (1ere, 2e si autorisee a reprendre...)
            $table->unsignedTinyInteger('attempt_number')->default(1)->after('blocked_at');
            // L'evaluateur a-t-il autorise une reprise apres blocage ?
            $table->boolean('repass_authorized')->default(false)->after('attempt_number');
            // Par qui et quand
            $table->foreignId('authorized_by')->nullable()->constrained('users')->onDelete('set null')->after('repass_authorized');
            $table->timestamp('authorized_at')->nullable()->after('authorized_by');
        });
    }

    public function down(): void
    {
        Schema::table('participations', function (Blueprint $table) {
            $table->dropColumn(['attempt_number', 'repass_authorized', 'authorized_by', 'authorized_at']);
        });
    }
};
