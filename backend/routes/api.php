<?php

use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\ArquivoController;
use App\Http\Controllers\Api\ArtistaController;
use App\Http\Controllers\Api\AutenticacaoController;
use App\Http\Controllers\Api\MusicaController;
use App\Http\Controllers\Api\PlaylistController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'sucesso' => true,
    'servico' => 'FIECfy API RESTful',
    'versao' => '1.0.0',
    'rotas' => [
        'publicas' => [
            'GET /api' => 'Este índice',
            'GET /api/saude' => 'Verificação de disponibilidade',
            'POST /api/cadastrar' => 'Cria uma conta e devolve o token',
            'POST /api/entrar' => 'Autentica e devolve o token',
            'GET /api/artistas' => 'Lista artistas com paginação e busca',
            'GET /api/artistas/{id}' => 'Detalha um artista com álbuns e músicas',
            'GET /api/albums' => 'Lista álbuns com paginação e busca',
            'GET /api/albums/{id}' => 'Detalha um álbum com artista e músicas',
            'GET /api/musicas' => 'Lista músicas com paginação, busca e categoria',
            'GET /api/musicas/{id}' => 'Detalha uma música',
            'GET /api/musicas/{id}/audio' => 'Transmite o áudio com suporte a Range',
            'GET /api/playlists' => 'Lista playlists com paginação e busca',
            'GET /api/playlists/{id}' => 'Detalha uma playlist com as músicas',
        ],
        'protegidas' => [
            'POST /api/sair' => 'Encerra a sessão do token atual',
            'GET /api/eu' => 'Devolve o usuário autenticado',
            'POST /api/enviar-arquivo' => 'Envia capa ou faixa MP3',
            'POST /api/artistas' => 'Cria artista',
            'PUT /api/artistas/{id}' => 'Atualiza artista',
            'DELETE /api/artistas/{id}' => 'Remove artista',
            'POST /api/albums' => 'Cria álbum',
            'PUT /api/albums/{id}' => 'Atualiza álbum',
            'DELETE /api/albums/{id}' => 'Remove álbum',
            'POST /api/musicas' => 'Cria música',
            'PUT /api/musicas/{id}' => 'Atualiza música',
            'DELETE /api/musicas/{id}' => 'Remove música',
            'POST /api/playlists' => 'Cria playlist',
            'PUT /api/playlists/{id}' => 'Atualiza playlist',
            'DELETE /api/playlists/{id}' => 'Envia playlist para a lixeira',
            'POST /api/playlists/{id}/restaurar' => 'Restaura playlist da lixeira',
            'DELETE /api/playlists/{id}/definitivo' => 'Exclui playlist em definitivo',
            'POST /api/playlists/{id}/musicas' => 'Adiciona música à playlist',
            'DELETE /api/playlists/{id}/musicas/{musicaId}' => 'Remove música da playlist',
        ],
    ],
    'autenticacao' => 'Bearer Token obtido em POST /api/entrar',
]));

Route::get('/saude', fn () => response()->json([
    'sucesso' => true,
    'servico' => 'FIECfy API RESTful',
    'versao' => '1.0.0',
]));

Route::post('/cadastrar', [AutenticacaoController::class, 'cadastrar']);
Route::post('/entrar', [AutenticacaoController::class, 'entrar']);

Route::get('/artistas', [ArtistaController::class, 'listar']);
Route::get('/artistas/{id}', [ArtistaController::class, 'mostrar'])->whereNumber('id');

Route::get('/albums', [AlbumController::class, 'listar']);
Route::get('/albums/{id}', [AlbumController::class, 'mostrar'])->whereNumber('id');

Route::get('/musicas', [MusicaController::class, 'listar']);
Route::get('/musicas/{id}', [MusicaController::class, 'mostrar'])->whereNumber('id');
Route::get('/musicas/{id}/audio', [MusicaController::class, 'audio'])->whereNumber('id');

Route::get('/playlists', [PlaylistController::class, 'listar']);
Route::get('/playlists/{id}', [PlaylistController::class, 'mostrar'])->whereNumber('id');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/sair', [AutenticacaoController::class, 'sair']);
    Route::get('/eu', [AutenticacaoController::class, 'eu']);
    Route::post('/enviar-arquivo', [ArquivoController::class, 'enviar']);

    Route::post('/artistas', [ArtistaController::class, 'salvar']);
    Route::put('/artistas/{id}', [ArtistaController::class, 'atualizar'])->whereNumber('id');
    Route::delete('/artistas/{id}', [ArtistaController::class, 'excluir'])->whereNumber('id');

    Route::post('/albums', [AlbumController::class, 'salvar']);
    Route::put('/albums/{id}', [AlbumController::class, 'atualizar'])->whereNumber('id');
    Route::delete('/albums/{id}', [AlbumController::class, 'excluir'])->whereNumber('id');

    Route::post('/musicas', [MusicaController::class, 'salvar']);
    Route::put('/musicas/{id}', [MusicaController::class, 'atualizar'])->whereNumber('id');
    Route::delete('/musicas/{id}', [MusicaController::class, 'excluir'])->whereNumber('id');

    Route::post('/playlists', [PlaylistController::class, 'salvar']);
    Route::put('/playlists/{id}', [PlaylistController::class, 'atualizar'])->whereNumber('id');
    Route::delete('/playlists/{id}', [PlaylistController::class, 'excluir'])->whereNumber('id');
    Route::post('/playlists/{id}/restaurar', [PlaylistController::class, 'restaurar'])->whereNumber('id');
    Route::delete('/playlists/{id}/definitivo', [PlaylistController::class, 'excluirDefinitivo'])->whereNumber('id');
    Route::post('/playlists/{id}/musicas', [PlaylistController::class, 'adicionarMusica'])->whereNumber('id');
    Route::delete('/playlists/{id}/musicas/{musicaId}', [PlaylistController::class, 'removerMusica'])->whereNumber('id', 'musicaId');
});
