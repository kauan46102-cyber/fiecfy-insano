<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AtualizarMusicaRequest;
use App\Http\Requests\SalvarMusicaRequest;
use App\Http\Resources\MusicaResource;
use App\Models\Musica;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MusicaController extends Controller
{
    public function listar(Request $requisicao): JsonResponse
    {
        $consulta = Musica::with('artista', 'album');

        if ($requisicao->filled('busca')) {
            $consulta->where('titulo', 'like', '%'.$requisicao->busca.'%');
        }

        if ($requisicao->filled('categoria')) {
            $consulta->where('categoria', $requisicao->categoria);
        }

        return $this->paginado($consulta->paginate(15), MusicaResource::class);
    }

    public function mostrar(int $id): JsonResponse
    {
        $musica = Musica::with('artista', 'album')->findOrFail($id);

        return $this->item(MusicaResource::class, $musica);
    }

    public function audio(int $id)
    {
        $musica = Musica::findOrFail($id);
        $caminho = Storage::disk('public')->path($musica->url_audio);

        abort_unless(is_file($caminho), 404, 'Arquivo de áudio não encontrado.');

        return response()->file($caminho, [
            'Content-Type' => 'audio/mpeg',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    public function salvar(SalvarMusicaRequest $requisicao): JsonResponse
    {
        $dados = $requisicao->validated();

        if ($requisicao->hasFile('audio')) {
            $dados['url_audio'] = Storage::disk('public')->putFile('songs', $requisicao->file('audio'));
        }

        if ($requisicao->hasFile('capa')) {
            $dados['url_capa'] = Storage::disk('public')->putFile('covers', $requisicao->file('capa'));
        }

        $musica = Musica::create($dados);

        return $this->item(MusicaResource::class, $musica, 201);
    }

    public function atualizar(AtualizarMusicaRequest $requisicao, int $id): JsonResponse
    {
        $musica = Musica::findOrFail($id);
        $dados = $requisicao->validated();

        if ($requisicao->hasFile('audio')) {
            $dados['url_audio'] = Storage::disk('public')->putFile('songs', $requisicao->file('audio'));
        }

        if ($requisicao->hasFile('capa')) {
            $dados['url_capa'] = Storage::disk('public')->putFile('covers', $requisicao->file('capa'));
        }

        $musica->update($dados);

        return $this->item(MusicaResource::class, $musica);
    }

    public function excluir(int $id): JsonResponse
    {
        Musica::findOrFail($id)->delete();

        return $this->mensagem('Música removida com sucesso.');
    }
}
