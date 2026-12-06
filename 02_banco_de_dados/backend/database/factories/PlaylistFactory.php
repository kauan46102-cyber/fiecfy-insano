<?php

namespace Database\Factories;

use App\Models\Playlist;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlaylistFactory extends Factory
{
    protected $model = Playlist::class;

    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'nome' => fake()->unique()->words(3, true),
            'descricao' => fake()->sentence(10),
            'url_capa' => 'covers/cover_lofi.jpg',
            'categoria' => fake()->randomElement(['Descobertas', 'Anime', 'Lo-fi', 'Top 50']),
            'publica' => true,
            'sistema' => false,
        ];
    }
}
