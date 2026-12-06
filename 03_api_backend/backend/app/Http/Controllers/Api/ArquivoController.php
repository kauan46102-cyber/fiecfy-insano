<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArquivoController extends Controller
{
    public function enviar(Request $requisicao): JsonResponse
    {
        $dados = $requisicao->validate([
            'arquivo' => ['required', 'file', 'max:20480'],
            'pasta' => ['nullable', 'in:covers,songs'],
        ]);

        $pasta = $dados['pasta'] ?? 'covers';
        $caminho = Storage::disk('public')->putFile($pasta, $dados['arquivo']);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Arquivo enviado com sucesso.',
            'caminho' => $caminho,
            'url' => asset('storage/'.$caminho),
        ], 201);
    }
}
