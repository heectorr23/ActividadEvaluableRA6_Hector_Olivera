<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Tecnología', 'Deportes', 'Cultura', 'Noticias', 'Ciencia', 'Entretenimiento'];
        $isPublished = fake()->boolean(70); // 70% de probabilidad de estar publicado

        return [
            'user_id' => 1, // Será sobrescrito por el seeder
            'title' => fake()->sentence(),
            'content' => fake()->paragraphs(5, true),
            'excerpt' => fake()->text(150),
            'views' => fake()->numberBetween(0, 10000),
            'category' => fake()->randomElement($categories),
            'published_at' => $isPublished ? fake()->dateTimeBetween('-1 year', 'now') : null,
            'is_published' => $isPublished,
        ];
    }
}
