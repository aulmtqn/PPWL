<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // On Vercel serverless, emit a concise summary so 4KB log truncation never hides the exception message.
        $exceptions->reportable(function (Throwable $e): bool {
            if (env('VERCEL')) {
                $frames = array_slice($e->getTrace(), 0, 5);
                $trace = implode(' | ', array_map(
                    fn (array $f) => basename((string) ($f['file'] ?? '?')) . ':' . ($f['line'] ?? 0) . ' ' . ($f['function'] ?? ''),
                    $frames
                ));
                error_log(sprintf(
                    '[PPWL_ERR] %s: %s in %s:%d [%s]',
                    $e::class,
                    $e->getMessage(),
                    $e->getFile(),
                    $e->getLine(),
                    $trace
                ));

                return false;
            }

            return true;
        });

        // Force JSON error payloads on /api/* even when the client omits Accept: application/json.
        $exceptions->shouldRenderJsonWhen(fn (Request $request, Throwable $e) =>
            $request->is('api/*') || $request->expectsJson()
        );
    })->create();
