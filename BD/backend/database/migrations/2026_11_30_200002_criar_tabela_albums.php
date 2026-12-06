<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artista_id')->constrained('artistas')->cascadeOnDelete();
            $table->string('titulo');
            $table->date('data_lancamento')->nullable();
            $table->string('url_capa')->nullable();
            $table->string('categoria', 60)->nullable();
            $table->string('descricao', 500)->nullable();
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
            $table->softDeletes('excluido_em');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
