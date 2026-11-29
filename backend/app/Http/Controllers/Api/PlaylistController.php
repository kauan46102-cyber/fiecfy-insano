<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AtualizarPlaylistRequest;
use App\Http\Requests\SalvarPlaylistRequest;
use App\Http\Resources\PlaylistResource;
use App\Models\Playlist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaylistController extends Controller
{
    private function carregar(): Builder
    {
        return Playlist::with('musicas.artista', 'musicas.album')->withCount('musicas');
    }

    public function listar(Request $requisicao): JsonResponse
    {
        $consulta = $this->carregar();

        if ($requisicao->boolean('excluidas')) {
            $consulta->onlyTrashed();
        }

        if ($requisicao->filled('busca')) {
            $consulta->where('nome', 'like', '%'.$requisicao->busca.'%');
        }

        return $this->paginado($consulta->paginate(15), PlaylistResource::class);
    }

    public function mostrar(int $id): JsonResponse
    {
        return $this->item(PlaylistResource::class, $this->carregar()->findOrFail($id));
    }

    public function salvar(SalvarPlaylistRequest $requisicao): JsonResponse
    {
        $dados = $requisicao->validated();
        $dados['usuario_id'] = $requisicao->user()->id;

        if ($requisicao->hasFile('capa')) {
            $dados['url_capa'] = Storage::disk('public')->putFile('covers', $requisicao->file('capa'));
        }

        $playlist = Playlist::create($dados);

        return $this->item(PlaylistResource::class, $playlist, 201);
    }

    public function atualizar(AtualizarPlaylistRequest $requisicao, int $id): JsonResponse
    {
        $playlist = Playlist::findOrFail($id);
        $dados = $requisicao->validated();

        if ($requisicao->hasFile('capa')) {
            $dados['url_capa'] = Storage::disk('public')->putFile('covers', $requisicao->file('capa'));
        }

        $playlist->update($dados);

        return $this->item(PlaylistResource::class, $playlist);
    }

    public function excluir(int $id): JsonResponse
    {
        Playlist::findOrFail($id)->delete();

        return $this->mensagem('Playlist enviada para a lixeira.');
    }

    public function restaurar(int $id): JsonResponse
    {
        Playlist::onlyTrashed()->findOrFail($id)->restore();

        return $this->mensagem('Playlist restaurada com sucesso.');
    }

    public function excluirDefinitivo(int $id): JsonResponse
    {
        Playlist::onlyTrashed()->findOrFail($id)->forceDelete();

        return $this->mensagem('Playlist excluída definitivamente.');
    }

    public function adicionarMusica(Request $requisicao, int $id): JsonResponse
    {
        $dados = $requisicao->validate([
            'musica_id' => ['required', 'integer', 'exists:musicas,id'],
            'posicao' => ['nullable', 'integer', 'min:1'],
        ]);

        $playlist = Playlist::findOrFail($id);
        $posicao = $dados['posicao'] ?? $playlist->musicas()->count() + 1;

        $playlist->musicas()->syncWithoutDetaching([
            $dados['musica_id'] => ['posicao' => $posicao, 'adicionada_em' => now()],
        ]);

        return $this->item(PlaylistResource::class, $this->carregar()->findOrFail($id));
    }

    public function removerMusica(int $id, int $musicaId): JsonResponse
    {
        Playlist::findOrFail($id)->musicas()->detach($musicaId);

        return $this->item(PlaylistResource::class, $this->carregar()->findOrFail($id));
    }
}
