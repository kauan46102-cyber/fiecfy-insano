<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Artista;
use App\Models\Musica;
use Illuminate\Database\Eloquent\Factories\Factory;

class MusicaFactory extends Factory
{
    protected $model = Musica::class;

    public function definition(): array
    {
        return [
            'album_id' => Album::factory(),
            'artista_id' => Artista::factory(),
            'titulo' => fake()->unique()->words(3, true),
            'duracao' => fake()->numberBetween(60, 300),
            'url_audio' => 'songs/kick_back.mp3',
            'url_capa' => 'covers/kick_back.jpg',
            'categoria' => fake()->randomElement(['Em alta', 'Músicas', 'Jogos']),
            'total_reproducoes' => fake()->numberBetween(0, 500000),
            'destaque' => fake()->boolean(30),
            'lancamento' => fake()->dateTimeBetween('-8 years', 'now'),
        ];
    }
}
