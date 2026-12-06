<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playlist_musica', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playlist_id')->constrained('playlists')->cascadeOnDelete();
            $table->foreignId('musica_id')->constrained('musicas')->cascadeOnDelete();
            $table->unsignedInteger('posicao')->default(1);
            $table->timestamp('adicionada_em')->nullable();
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
            $table->unique(['playlist_id', 'musica_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playlist_musica');
    }
};
