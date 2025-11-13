<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('work_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('work_requests', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            } elseif (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->unsignedBigInteger('user_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_requests', function (Blueprint $table) {
            // Se serve, torna NOT NULL (attento ai dati esistenti)
            // $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
