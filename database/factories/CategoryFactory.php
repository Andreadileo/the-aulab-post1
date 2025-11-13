<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Category> */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = fake('it_IT')->unique()->word();
        return [
            'name' => ucfirst($name),
            // se hai anche 'slug' nella tabella categorie, aggiungi:
            // 'slug' => Str::slug($name),
        ];
    }
}
