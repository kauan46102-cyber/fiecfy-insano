<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artistas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('genero', 80)->nullable();
            $table->string('bio', 500)->nullable();
            $table->string('url_avatar')->nullable();
            $table->string('url_banner')->nullable();
            $table->unsignedInteger('ouvintes_mensais')->default(0);
            $table->boolean('verificado')->default(false);
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
            $table->softDeletes('excluido_em');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artistas');
    }
};
