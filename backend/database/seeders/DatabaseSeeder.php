<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Aluno FIEC',
            'email' => 'aluno@fiecfy.com',
            'password' => Hash::make('12345678'),
            'avatar_url' => 'covers/avatar_anime.jpg',
            'bio' => 'Ouvinte FIECfy.',
            'role' => 'admin',
        ]);

        $catalogo = [
            [
                'artista' => 'Kenshi Yonezu',
                'genero' => 'J-Rock',
                'album' => 'Chainsaw Man',
                'capa' => 'kick_back.jpg',
                'musica' => 'KICK BACK',
                'arquivo' => 'kick_back.mp3',
                'duracao' => 90,
                'lancamento' => '2022-10-12',
                'categoria' => 'Em alta',
            ],
            [
                'artista' => 'Kazuya Yoshii',
                'genero' => 'J-Rock',
                'album' => 'Dragon Ball Super',
                'capa' => 'chouzetsu_dynamic.jpg',
                'musica' => 'Chouzetsu Dynamic',
                'arquivo' => 'chouzetsu_dynamic.mp3',
                'duracao' => 83,
                'lancamento' => '2015-07-05',
                'categoria' => 'Músicas',
            ],
            [
                'artista' => 'LiSA',
                'genero' => 'J-Pop',
                'album' => 'Kimetsu no Yaiba',
                'capa' => 'gurenge.jpg',
                'musica' => 'Gurenge',
                'arquivo' => 'gurenge.mp3',
                'duracao' => 160,
                'lancamento' => '2019-07-03',
                'categoria' => 'Em alta',
            ],
            [
                'artista' => 'nobodyknows+',
                'genero' => 'Hip Hop Japonês',
                'album' => 'Naruto Shippuden',
                'capa' => 'naruto_shippuden_op1.jpg',
                'musica' => "Hero's Come Back!!",
                'arquivo' => 'naruto_shippuden_op1.mp3',
                'duracao' => 255,
                'lancamento' => '2007-02-15',
                'categoria' => 'Jogos',
            ],
            [
                'artista' => 'Yoko Takahashi',
                'genero' => 'Anime OST',
                'album' => 'Neon Genesis Evangelion',
                'capa' => 'cruel_angels_thesis.jpg',
                'musica' => "A Cruel Angel's Thesis",
                'arquivo' => 'cruel_angels_thesis.mp3',
                'duracao' => 167,
                'lancamento' => '1995-10-25',
                'categoria' => 'Músicas',
            ],
        ];

        $songs = collect();

        foreach ($catalogo as $item) {
            $artist = Artist::create([
                'name' => $item['artista'],
                'genre' => $item['genero'],
                'bio' => 'Artista do catálogo FIECfy.',
                'avatar_url' => 'covers/'.$item['capa'],
                'monthly_listeners' => random_int(500000, 9000000),
                'is_verified' => true,
            ]);

            $album = Album::create([
                'artist_id' => $artist->id,
                'title' => $item['album'],
                'release_date' => $item['lancamento'],
                'cover_url' => 'covers/'.$item['capa'],
                'category' => $item['categoria'],
                'description' => 'Trilha de abertura de '.$item['album'].'.',
            ]);

            $songs->push(Song::create([
                'album_id' => $album->id,
                'artist_id' => $artist->id,
                'title' => $item['musica'],
                'duration' => $item['duracao'],
                'audio_url' => 'songs/'.$item['arquivo'],
                'cover_url' => 'covers/'.$item['capa'],
                'category' => $item['categoria'],
                'plays_count' => random_int(100000, 5000000),
                'is_featured' => true,
                'released_at' => $item['lancamento'],
            ]));
        }

        $playlists = [
            ['Descobertas da Semana', 'cover_descobertas.jpg', 'Em alta', [0, 1, 2]],
            ['Anime Vibes', 'cover_anime.jpg', 'Músicas', [0, 2, 4]],
            ['Lo-fi Beats', 'cover_lofi.jpg', 'Músicas', [1, 3]],
            ['Top 50 Brasil', 'cover_top50.jpg', 'Jogos', [3, 4]],
        ];

        foreach ($playlists as [$nome, $capa, $categoria, $indices]) {
            $playlist = Playlist::create([
                'user_id' => $user->id,
                'name' => $nome,
                'description' => 'Playlist • FIECfy',
                'cover_url' => 'covers/'.$capa,
                'category' => $categoria,
                'is_public' => true,
                'is_system' => true,
            ]);

            foreach ($indices as $posicao => $indice) {
                $playlist->songs()->attach($songs[$indice]->id, ['position' => $posicao + 1]);
            }
        }

        Artist::factory()->count(4)->create()->each(function (Artist $artist) {
            $album = Album::factory()->create(['artist_id' => $artist->id]);

            Song::factory()->count(3)->create([
                'artist_id' => $artist->id,
                'album_id' => $album->id,
            ]);
        });
    }
}
