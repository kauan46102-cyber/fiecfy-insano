<?php

namespace Database\Factories;

use App\Models\Artista;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArtistaFactory extends Factory
{
    protected $model = Artista::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->name(),
            'genero' => fake()->randomElement(['J-Pop', 'J-Rock', 'Anime', 'Hip Hop', 'Lo-fi']),
            'bio' => fake()->sentence(10),
            'url_avatar' => 'covers/avatar_anime.jpg',
            'url_banner' => 'covers/hero_gojo_right.jpg',
            'ouvintes_mensais' => fake()->numberBetween(1000, 900000),
            'verificado' => fake()->boolean(60),
        ];
    }
}
