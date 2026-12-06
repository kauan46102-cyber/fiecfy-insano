<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('musicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained('albums')->cascadeOnDelete();
            $table->foreignId('artista_id')->constrained('artistas')->cascadeOnDelete();
            $table->string('titulo');
            $table->unsignedInteger('duracao')->default(0);
            $table->string('url_audio');
            $table->string('url_capa')->nullable();
            $table->string('categoria', 60)->nullable();
            $table->unsignedInteger('total_reproducoes')->default(0);
            $table->boolean('destaque')->default(false);
            $table->date('lancamento')->nullable();
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
            $table->softDeletes('excluido_em');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('musicas');
    }
};
