<?php

namespace Database\Factories;

use App\Models\Playlist;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlaylistFactory extends Factory
{
    protected $model = Playlist::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => ucfirst(fake()->words(2, true)),
            'description' => 'Playlist • FIECfy',
            'cover_url' => fake()->randomElement([
                'covers/cover_anime.jpg',
                'covers/cover_descobertas.jpg',
                'covers/cover_lofi.jpg',
                'covers/cover_top50.jpg',
            ]),
            'category' => fake()->randomElement(['Músicas', 'Jogos', 'Em alta']),
            'is_public' => true,
            'is_system' => false,
        ];
    }
}
