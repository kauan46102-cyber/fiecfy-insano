<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artista;
use App\Models\Musica;
use App\Models\Playlist;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = Usuario::updateOrCreate(
            ['email' => 'aluno@fiecfy.com'],
            [
                'nome' => 'Aluno FIEC',
                'senha' => Hash::make('12345678'),
                'url_avatar' => 'covers/avatar_anime.jpg',
                'bio' => 'Ouvinte FIECfy.',
                'papel' => 'admin',
            ]
        );

        $catalogo = [
            [
                'artista' => 'Kenshi Yonezu',
                'genero' => 'J-Pop',
                'album' => 'CHAINSAW MAN',
                'lancamento' => '2022-10-12',
                'titulo' => 'KICK BACK',
                'duracao' => 90,
                'audio' => 'songs/kick_back.mp3',
                'capa' => 'covers/kick_back.jpg',
                'categoria' => 'Em alta',
            ],
            [
                'artista' => 'Kazuya Yoshii',
                'genero' => 'J-Rock',
                'album' => 'DRAGON BALL SUPER',
                'lancamento' => '2015-07-05',
                'titulo' => 'Chouzetsu Dynamic',
                'duracao' => 83,
                'audio' => 'songs/chouzetsu_dynamic.mp3',
                'capa' => 'covers/chouzetsu_dynamic.jpg',
                'categoria' => 'Músicas',
            ],
            [
                'artista' => 'LiSA',
                'genero' => 'J-Pop',
                'album' => 'DEMON SLAYER',
                'lancamento' => '2019-07-03',
                'titulo' => 'Gurenge',
                'duracao' => 160,
                'audio' => 'songs/gurenge.mp3',
                'capa' => 'covers/gurenge.jpg',
                'categoria' => 'Em alta',
            ],
            [
                'artista' => 'nobodyknows+',
                'genero' => 'Hip Hop',
                'album' => 'NARUTO SHIPPUDEN',
                'lancamento' => '2007-01-01',
                'titulo' => "Hero's Come Back!!",
                'duracao' => 255,
                'audio' => 'songs/naruto_shippuden_op1.mp3',
                'capa' => 'covers/naruto_shippuden_op1.jpg',
                'categoria' => 'Jogos',
            ],
            [
                'artista' => 'Yoko Takahashi',
                'genero' => 'Anime',
                'album' => 'NEON GENESIS EVANGELION',
                'lancamento' => '1995-10-25',
                'titulo' => "A Cruel Angel's Thesis",
                'duracao' => 167,
                'audio' => 'songs/cruel_angels_thesis.mp3',
                'capa' => 'covers/cruel_angels_thesis.jpg',
                'categoria' => 'Músicas',
            ],
        ];

        $musicas = [];

        foreach ($catalogo as $item) {
            $artista = Artista::firstOrCreate(
                ['nome' => $item['artista']],
                [
                    'genero' => $item['genero'],
                    'bio' => 'Artista do catálogo FIECfy.',
                    'url_avatar' => 'covers/avatar_anime.jpg',
                    'ouvintes_mensais' => 120000,
                    'verificado' => true,
                ]
            );

            $album = Album::firstOrCreate(
                ['titulo' => $item['album'], 'artista_id' => $artista->id],
                [
                    'data_lancamento' => $item['lancamento'],
                    'url_capa' => $item['capa'],
                    'categoria' => $item['categoria'],
                    'descricao' => 'Trilha sonora de '.$item['album'].'.',
                ]
            );

            $musicas[] = Musica::firstOrCreate(
                ['titulo' => $item['titulo'], 'album_id' => $album->id],
                [
                    'artista_id' => $artista->id,
                    'duracao' => $item['duracao'],
                    'url_audio' => $item['audio'],
                    'url_capa' => $item['capa'],
                    'categoria' => $item['categoria'],
                    'total_reproducoes' => random_int(1000, 900000),
                    'destaque' => $item['categoria'] === 'Em alta',
                    'lancamento' => $item['lancamento'],
                ]
            );
        }

        $playlists = [
            [
                'nome' => 'Descobertas da Semana',
                'descricao' => 'As faixas que mais cresceram nos últimos sete dias.',
                'url_capa' => 'covers/cover_descobertas.jpg',
                'categoria' => 'Descobertas',
                'faixas' => [0, 2, 4],
            ],
            [
                'nome' => 'Anime Vibes',
                'descricao' => 'Aberturas que marcaram geração.',
                'url_capa' => 'covers/cover_anime.jpg',
                'categoria' => 'Anime',
                'faixas' => [0, 1, 3],
            ],
            [
                'nome' => 'Lo-fi Beats',
                'descricao' => 'Ritmo calmo para estudar e programar.',
                'url_capa' => 'covers/cover_lofi.jpg',
                'categoria' => 'Lo-fi',
                'faixas' => [2, 4],
            ],
            [
                'nome' => 'Top 50 Brasil',
                'descricao' => 'O que está tocando mais no país.',
                'url_capa' => 'covers/cover_top50.jpg',
                'categoria' => 'Top 50',
                'faixas' => [1, 3],
            ],
        ];

        foreach ($playlists as $item) {
            $playlist = Playlist::firstOrCreate(
                ['nome' => $item['nome'], 'usuario_id' => $usuario->id],
                [
                    'descricao' => $item['descricao'],
                    'url_capa' => $item['url_capa'],
                    'categoria' => $item['categoria'],
                    'publica' => true,
                    'sistema' => true,
                ]
            );

            foreach ($item['faixas'] as $posicao => $indice) {
                $playlist->musicas()->syncWithoutDetaching([
                    $musicas[$indice]->id => [
                        'posicao' => $posicao + 1,
                        'adicionada_em' => now(),
                    ],
                ]);
            }
        }

        if (Artista::count() === count($catalogo)) {
            Artista::factory()->count(3)->create()->each(function (Artista $artista) {
                Album::factory()->create(['artista_id' => $artista->id]);
            });
        }
    }
}
