<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // ruolo richiesto: admin / revisor / writer
            $table->string('role', 20);

            $table->text('message')->nullable();

            // pending | approved | rejected
            $table->string('status', 20)->default('pending');

            // chi l'ha processata e quando
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id','role','status']); // 1 pending per ruolo/utente
            $table->index(['status','role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_requests');
    }
};