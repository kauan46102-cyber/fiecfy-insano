<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Artista;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlbumFactory extends Factory
{
    protected $model = Album::class;

    public function definition(): array
    {
        return [
            'artista_id' => Artista::factory(),
            'titulo' => fake()->unique()->words(3, true),
            'data_lancamento' => fake()->dateTimeBetween('-10 years', 'now'),
            'url_capa' => 'covers/cover_anime.jpg',
            'categoria' => fake()->randomElement(['Em alta', 'Músicas', 'Jogos']),
            'descricao' => fake()->sentence(12),
        ];
    }
}
