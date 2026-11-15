<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use Illuminate\Database\Eloquent\Factories\Factory;

class SongFactory extends Factory
{
    protected $model = Song::class;

    public function definition(): array
    {
        $arquivos = [
            'songs/kick_back.mp3',
            'songs/chouzetsu_dynamic.mp3',
            'songs/gurenge.mp3',
            'songs/naruto_shippuden_op1.mp3',
            'songs/cruel_angels_thesis.mp3',
        ];

        $capas = [
            'covers/capa_1.jpg',
            'covers/capa_2.jpg',
            'covers/capa_3.jpg',
            'covers/capa_4.jpg',
            'covers/capa_5.jpg',
        ];

        return [
            'album_id' => Album::factory(),
            'artist_id' => Artist::factory(),
            'title' => ucfirst(fake()->words(3, true)),
            'duration' => fake()->numberBetween(135, 295),
            'audio_url' => fake()->randomElement($arquivos),
            'cover_url' => fake()->randomElement($capas),
            'category' => fake()->randomElement(['Jogos', 'Músicas', 'Em alta']),
            'plays_count' => fake()->numberBetween(1200, 950000),
            'is_featured' => false,
            'released_at' => fake()->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
        ];
    }
}
