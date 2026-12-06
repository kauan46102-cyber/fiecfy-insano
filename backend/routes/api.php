<?php

use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\ArquivoController;
use App\Http\Controllers\Api\ArtistaController;
use App\Http\Controllers\Api\AutenticacaoController;
use App\Http\Controllers\Api\MusicaController;
use App\Http\Controllers\Api\PlaylistController;
use Illuminate\Support\Facades\Route;

Route::get('/saude', fn () => response()->json([
    'sucesso' => true,
    'servico' => 'FIECfy API RESTful',
    'versao' => '1.0.0',
]));

Route::get('/diagnostico', function () {
    $nomes = array_values(array_filter(array_keys(getenv()), fn ($n) => str_starts_with($n, 'DB_') || str_starts_with($n, 'MYSQL')));
    sort($nomes);
    $info = [
        'variaveis' => $nomes,
        'conexao_padrao' => config('database.default'),
        'host' => config('database.connections.mysql.host'),
        'porta' => config('database.connections.mysql.port'),
        'banco' => config('database.connections.mysql.database'),
        'url_definida' => (bool) config('database.connections.mysql.url'),
        'config_em_cache' => app()->configurationIsCached(),
    ];

    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        $info['conexao'] = 'ok';
    } catch (\Throwable $e) {
        $info['conexao'] = 'falhou';
        $info['erro'] = $e->getMessage();
    }

    return response()->json($info);
});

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
