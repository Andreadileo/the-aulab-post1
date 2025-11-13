<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $faker = fake('it_IT');
        $title = $faker->unique()->sentence(6);
        return [
            'title'       => $title,
            'subtitle'    => $faker->sentence(8),
            'body'        => $faker->paragraphs(5, true),
            'image'       => null, // oppure 'posts/dummy.jpg'
            'slug'        => Str::slug($title),
            'is_accepted' => true,
            // user_id e category_id li settiamo dal seeder o con ->for()
            'user_id'     => null,
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
        ];
    }
}
