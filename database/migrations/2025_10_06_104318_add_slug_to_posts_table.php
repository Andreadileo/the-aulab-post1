<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }
            if (!Schema::hasColumn('posts', 'subtitle')) {
                $table->string('subtitle')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('posts', 'is_accepted')) {
                $table->boolean('is_accepted')->nullable()->after('body');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'slug')) {
                $table->dropUnique('posts_slug_unique');
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('posts', 'subtitle')) {
                $table->dropColumn('subtitle');
            }
            if (Schema::hasColumn('posts', 'is_accepted')) {
                $table->dropColumn('is_accepted');
            }
        });
    }
};
