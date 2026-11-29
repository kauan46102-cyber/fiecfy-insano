<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => null);
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $requisicao) => $requisicao->is('api/*') || $requisicao->expectsJson()
        );

        $exceptions->render(function (AuthenticationException $e, Request $requisicao) {
            if ($requisicao->is('api/*')) {
                return response()->json([
                    'sucesso' => false,
                    'erro' => 'Não autenticado. Token Bearer ausente ou inválido.',
                    'codigo' => 401,
                ], 401);
            }
        });

        $exceptions->render(function (ValidationException $e, Request $requisicao) {
            if ($requisicao->is('api/*')) {
                return response()->json([
                    'sucesso' => false,
                    'erro' => 'Erro de validação nos dados enviados.',
                    'erros' => $e->errors(),
                    'codigo' => 422,
                ], 422);
            }
        });

        $exceptions->render(function (ModelNotFoundException|NotFoundHttpException $e, Request $requisicao) {
            if ($requisicao->is('api/*')) {
                return response()->json([
                    'sucesso' => false,
                    'erro' => 'Recurso ou rota não encontrada.',
                    'codigo' => 404,
                ], 404);
            }
        });

        $exceptions->render(function (Throwable $e, Request $requisicao) {
            if (! $requisicao->is('api/*')) {
                return null;
            }

            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;

            return response()->json([
                'sucesso' => false,
                'erro' => config('app.debug') ? $e->getMessage() : 'Erro interno do servidor.',
                'codigo' => $status,
            ], $status);
        });
    })->create();
