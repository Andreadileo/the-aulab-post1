<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts','is_accepted')) {
                $table->boolean('is_accepted')->nullable()->after('category_id'); // null=pending, 1=ok, 0=ko
            }
            if (!Schema::hasColumn('posts','rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('is_accepted');
            }
            if (!Schema::hasColumn('posts','reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('rejection_reason')
                      ->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('posts','reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts','reviewed_by'))   $table->dropConstrainedForeignId('reviewed_by');
            if (Schema::hasColumn('posts','reviewed_at'))   $table->dropColumn('reviewed_at');
            if (Schema::hasColumn('posts','rejection_reason')) $table->dropColumn('rejection_reason');
            if (Schema::hasColumn('posts','is_accepted'))   $table->dropColumn('is_accepted');
        });
    }
};