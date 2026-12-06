<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RotasApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_api_responde_saude(): void
    {
        $this->getJson('/api/saude')
            ->assertOk()
            ->assertJsonPath('sucesso', true);
    }

    public function test_a_listagem_de_musicas_e_publica(): void
    {
        $this->getJson('/api/musicas')
            ->assertOk()
            ->assertJsonStructure(['sucesso', 'dados', 'meta']);
    }
}
