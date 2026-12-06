<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    protected function paginado(LengthAwarePaginator $paginador, string $recurso): JsonResponse
    {
        return response()->json([
            'sucesso' => true,
            'dados' => $recurso::collection($paginador->items()),
            'meta' => [
                'total' => $paginador->total(),
                'por_pagina' => $paginador->perPage(),
                'pagina_atual' => $paginador->currentPage(),
                'ultima_pagina' => $paginador->lastPage(),
            ],
        ]);
    }

    protected function item(string $recurso, mixed $modelo, int $status = 200): JsonResponse
    {
        return response()->json([
            'sucesso' => true,
            'dados' => new $recurso($modelo),
        ], $status);
    }

    protected function mensagem(string $texto, int $status = 200): JsonResponse
    {
        return response()->json([
            'sucesso' => true,
            'mensagem' => $texto,
        ], $status);
    }
}
