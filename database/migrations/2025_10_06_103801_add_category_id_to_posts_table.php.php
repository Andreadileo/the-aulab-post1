<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // crea la colonna se NON esiste già
            if (!Schema::hasColumn('posts', 'category_id')) {
                $table->foreignId('category_id')
                      ->nullable()
                      ->after('user_id');
            }

            // aggiungi la FK (richiede che categories esista già)
            $table->foreign('category_id')
                  ->references('id')->on('categories')
                  ->nullOnDelete(); // ON DELETE SET NULL
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            // opzionale: $table->dropColumn('category_id');
        });
    }
};