<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('playlist_musica')) {
            if (Schema::hasTable('playlist_song')) {
                Schema::drop('playlist_musica');
            } else {
                Schema::rename('playlist_musica', 'playlist_song');
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('playlist_song') && ! Schema::hasTable('playlist_musica')) {
            Schema::rename('playlist_song', 'playlist_musica');
        }
    }
};
