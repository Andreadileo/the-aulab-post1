<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', fn($t) => $t->boolean('is_accepted')->nullable()->after('user_id'));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', fn($t) => $t->dropColumn('is_accepted'));
    }
};
