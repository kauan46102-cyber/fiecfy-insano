<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AtualizarAlbumRequest;
use App\Http\Requests\SalvarAlbumRequest;
use App\Http\Resources\AlbumResource;
use App\Models\Album;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function listar(Request $requisicao): JsonResponse
    {
        $consulta = Album::with('artista', 'musicas');

        if ($requisicao->filled('busca')) {
            $consulta->where('titulo', 'like', '%'.$requisicao->busca.'%');
        }

        if ($requisicao->filled('categoria')) {
            $consulta->where('categoria', $requisicao->categoria);
        }

        return $this->paginado($consulta->paginate(15), AlbumResource::class);
    }

    public function mostrar(int $id): JsonResponse
    {
        $album = Album::with('artista', 'musicas')->findOrFail($id);

        return $this->item(AlbumResource::class, $album);
    }

    public function salvar(SalvarAlbumRequest $requisicao): JsonResponse
    {
        $dados = $requisicao->validated();

        if ($requisicao->hasFile('capa')) {
            $dados['url_capa'] = Storage::disk('public')->putFile('covers', $requisicao->file('capa'));
        }

        $album = Album::create($dados);

        return $this->item(AlbumResource::class, $album, 201);
    }

    public function atualizar(AtualizarAlbumRequest $requisicao, int $id): JsonResponse
    {
        $album = Album::findOrFail($id);
        $dados = $requisicao->validated();

        if ($requisicao->hasFile('capa')) {
            $dados['url_capa'] = Storage::disk('public')->putFile('covers', $requisicao->file('capa'));
        }

        $album->update($dados);

        return $this->item(AlbumResource::class, $album);
    }

    public function excluir(int $id): JsonResponse
    {
        Album::findOrFail($id)->delete();

        return $this->mensagem('Álbum removido com sucesso.');
    }
}
