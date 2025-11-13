<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('age')->nullable()->after('email');               // Età
            $table->string('gender', 20)->nullable()->after('age');                       // Genere (es. M, F, Altro)
            $table->string('marital_status', 30)->nullable()->after('gender');            // Stato civile
            $table->text('tastes')->nullable()->after('marital_status');                  // Taste: vestiti casual, Xiaomi fan
            $table->string('newspapers', 255)->nullable()->after('tastes');               // Giornali: Open.it
            $table->string('car', 120)->nullable()->after('newspapers');                  // Macchina: Toyota Yaris Hybrid
            $table->string('films_music', 255)->nullable()->after('car');                 // Film&Musica: Metal, Cinecomic
            $table->text('websites')->nullable()->after('films_music');                   // Siti: androidworld.it, aranzulla.it...
            $table->text('hobbies')->nullable()->after('websites');                       // Hobbies: Anime & Manga, Videogames
            $table->string('attitudes', 255)->nullable()->after('hobbies');               // Attitudini: Fact checker incallito
            $table->string('job', 120)->nullable()->after('attitudes');                   // Lavoro: Sviluppatore Web

            // Flag di completamento onboarding
            $table->timestamp('onboarded_at')->nullable()->after('job');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'age','gender','marital_status','tastes','newspapers','car',
                'films_music','websites','hobbies','attitudes','job','onboarded_at'
            ]);
        });
    }
};