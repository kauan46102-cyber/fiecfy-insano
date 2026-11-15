<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Artist;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlbumFactory extends Factory
{
    protected $model = Album::class;

    public function definition(): array
    {
        return [
            'artist_id' => Artist::factory(),
            'title' => fake()->words(3, true),
            'release_date' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
            'cover_url' => fake()->randomElement([
                'covers/capa_1.jpg',
                'covers/capa_2.jpg',
                'covers/capa_3.jpg',
                'covers/capa_4.jpg',
                'covers/capa_5.jpg',
            ]),
            'category' => fake()->randomElement(['Jogos', 'Músicas', 'Em alta']),
            'description' => fake()->sentence(10),
        ];
    }
}
