<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique(); // <- AGGIUNTO
            $table->timestamps();
        });

        // seed rapido (solo per esercizio)
        $defaults = ['Politica','Economia','Tecnologia','Sport','Cultura','Mondo','Scienza','Spettacolo'];
        foreach ($defaults as $name) {
            \App\Models\Category::create([
                'name' => $name,
                'slug' => Str::slug($name), // <- POPOLA LO SLUG
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
