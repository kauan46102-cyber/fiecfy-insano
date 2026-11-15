<?php

namespace Database\Factories;

use App\Models\Artist;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArtistFactory extends Factory
{
    protected $model = Artist::class;

    public function definition(): array
    {
        $generos = ['J-Rock', 'J-Pop', 'Lo-fi', 'Synthwave', 'Anime OST', 'Pop Brasil'];

        return [
            'name' => fake()->name(),
            'genre' => fake()->randomElement($generos),
            'bio' => fake()->paragraph(2),
            'avatar_url' => 'covers/avatar_anime.jpg',
            'banner_url' => 'covers/hero_gojo_right.jpg',
            'monthly_listeners' => fake()->numberBetween(50000, 12000000),
            'is_verified' => fake()->boolean(85),
        ];
    }
}
