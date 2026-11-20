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
        $faixas = [
            ['songs/kick_back.mp3', 'covers/kick_back.jpg'],
            ['songs/chouzetsu_dynamic.mp3', 'covers/chouzetsu_dynamic.jpg'],
            ['songs/gurenge.mp3', 'covers/gurenge.jpg'],
            ['songs/naruto_shippuden_op1.mp3', 'covers/naruto_shippuden_op1.jpg'],
            ['songs/cruel_angels_thesis.mp3', 'covers/cruel_angels_thesis.jpg'],
        ];

        [$audio, $capa] = fake()->randomElement($faixas);

        return [
            'album_id' => Album::factory(),
            'artist_id' => Artist::factory(),
            'title' => ucfirst(fake()->words(3, true)),
            'duration' => fake()->numberBetween(135, 295),
            'audio_url' => $audio,
            'cover_url' => $capa,
            'category' => fake()->randomElement(['Jogos', 'Músicas', 'Em alta']),
            'plays_count' => fake()->numberBetween(1200, 950000),
            'is_featured' => false,
            'released_at' => fake()->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
        ];
    }
}
