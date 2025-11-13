<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed del database.
     */
    public function run(): void
    {
        // 🔹 Pulisce la tabella utenti (solo in ambiente dev)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('post_tag')->truncate();
        Tag::truncate();
        Post::truncate();
        Category::truncate();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $admin = User::create([
            'name'              => 'Admin User',
            'email'             => 'admin@theaulabpost.test',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'remember_token'    => Str::random(10),
            'is_admin'          => true,
        ]);

        $writer = User::create([
            'name'              => 'Writer User',
            'email'             => 'writer@theaulabpost.test',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'remember_token'    => Str::random(10),
            'is_writer'         => true,
        ]);

        $revisor = User::create([
            'name'              => 'Revisor User',
            'email'             => 'revisor@theaulabpost.test',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'remember_token'    => Str::random(10),
            'is_revisor'        => true,
        ]);

        // 🔹 Categorie base
        $categories = [
            'Tecnologia', 'Design', 'Attualità', 'Lifestyle', 'Cultura'
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat]);
        }

        $tags = collect([
            'Ultimissime', 'Approfondimento', 'Opinione', 'Intervista', 'Guida'
        ])->map(fn ($name) => Tag::create(['name' => $name]));

        $posts = Post::factory(12)->create([
            'user_id'     => $writer->id,
            'is_accepted' => true,
        ]);

        $posts->each(function (Post $post) use ($tags) {
            $post->tags()->sync($tags->random(2)->pluck('id'));
        });
        $this->command->info('✅ Database popolato. Utenti di test: admin/writer/revisor (password: password)');
    }
}
