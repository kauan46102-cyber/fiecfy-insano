<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'senha' => 'senha123',
            'url_avatar' => 'covers/avatar_anime.jpg',
            'bio' => fake()->sentence(8),
            'papel' => 'ouvinte',
        ];
    }
}
