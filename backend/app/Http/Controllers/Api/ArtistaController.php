<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AtualizarArtistaRequest;
use App\Http\Requests\SalvarArtistaRequest;
use App\Http\Resources\ArtistaResource;
use App\Models\Artista;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtistaController extends Controller
{
    public function listar(Request $requisicao): JsonResponse
    {
        $consulta = Artista::with('albums');

        if ($requisicao->filled('busca')) {
            $consulta->where('nome', 'like', '%'.$requisicao->busca.'%');
        }

        return $this->paginado($consulta->paginate(15), ArtistaResource::class);
    }

    public function mostrar(int $id): JsonResponse
    {
        $artista = Artista::with('albums', 'musicas')->findOrFail($id);

        return $this->item(ArtistaResource::class, $artista);
    }

    public function salvar(SalvarArtistaRequest $requisicao): JsonResponse
    {
        $dados = $requisicao->validated();

        if ($requisicao->hasFile('avatar')) {
            $dados['url_avatar'] = Storage::disk('public')->putFile('covers', $requisicao->file('avatar'));
        }

        $artista = Artista::create($dados);

        return $this->item(ArtistaResource::class, $artista, 201);
    }

    public function atualizar(AtualizarArtistaRequest $requisicao, int $id): JsonResponse
    {
        $artista = Artista::findOrFail($id);
        $dados = $requisicao->validated();

        if ($requisicao->hasFile('avatar')) {
            $dados['url_avatar'] = Storage::disk('public')->putFile('covers', $requisicao->file('avatar'));
        }

        $artista->update($dados);

        return $this->item(ArtistaResource::class, $artista);
    }

    public function excluir(int $id): JsonResponse
    {
        Artista::findOrFail($id)->delete();

        return $this->mensagem('Artista removido com sucesso.');
    }
}
