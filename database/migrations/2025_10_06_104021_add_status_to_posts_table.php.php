<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // PRIMA (sbagliato): ->after('category_id')
            // $table->tinyInteger('is_accepted')->default(0)->after('category_id');

            // DOPO (ok): mettilo dopo una colonna che ESISTE (es. user_id)
            if (!Schema::hasColumn('posts', 'is_accepted')) {
                $table->boolean('is_accepted')->nullable()->after('user_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'is_accepted')) {
                $table->dropColumn('is_accepted');
            }
        });
    }
};
