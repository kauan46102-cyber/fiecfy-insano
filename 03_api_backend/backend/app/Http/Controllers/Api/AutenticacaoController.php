<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CadastrarRequest;
use App\Http\Requests\Auth\EntrarRequest;
use App\Http\Resources\UsuarioResource;
use App\Mail\BoasVindasMail;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AutenticacaoController extends Controller
{
    public function cadastrar(CadastrarRequest $requisicao): JsonResponse
    {
        $usuario = Usuario::create([
            'nome' => $requisicao->nome,
            'email' => $requisicao->email,
            'senha' => Hash::make($requisicao->senha),
            'url_avatar' => 'covers/avatar_anime.jpg',
            'bio' => 'Ouvinte FIECfy.',
            'papel' => 'ouvinte',
        ]);

        try {
            Mail::to($usuario->email)->send(new BoasVindasMail($usuario));
        } catch (\Throwable $erro) {
            report($erro);
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Cadastro realizado com sucesso!',
            'token' => $usuario->createToken('fiecfy')->plainTextToken,
            'usuario' => new UsuarioResource($usuario),
        ], 201);
    }

    public function entrar(EntrarRequest $requisicao): JsonResponse
    {
        $usuario = Usuario::where('email', $requisicao->email)->first();

        if (! $usuario || ! Hash::check($requisicao->senha, $usuario->senha)) {
            return response()->json([
                'sucesso' => false,
                'erro' => 'E-mail ou senha incorretos.',
                'codigo' => 401,
            ], 401);
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Login realizado com sucesso!',
            'token' => $usuario->createToken('fiecfy')->plainTextToken,
            'usuario' => new UsuarioResource($usuario),
        ]);
    }

    public function sair(Request $requisicao): JsonResponse
    {
        $requisicao->user()->currentAccessToken()->delete();

        return $this->mensagem('Sessão encerrada com sucesso.');
    }

    public function eu(Request $requisicao): JsonResponse
    {
        return response()->json([
            'sucesso' => true,
            'usuario' => new UsuarioResource($requisicao->user()),
        ]);
    }
}
