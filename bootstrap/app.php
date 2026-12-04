<?php

use App\Http\Middleware\EnsureSiteIsWritable;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'writable' => EnsureSiteIsWritable::class,
            'admin' => EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $renderModelNotFound = function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return null;
            }

            if ($e->getModel() === Post::class) {
                return response()->view('errors.article-introuvable', [], 404);
            }

            if ($e->getModel() === Category::class) {
                return response()->view('errors.categorie-introuvable', [
                    'categories' => Category::orderBy('name')->get(),
                ], 404);
            }

            return null;
        };

        $exceptions->render(function (ModelNotFoundException $e, Request $request) use ($renderModelNotFound) {
            return $renderModelNotFound($e, $request);
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) use ($renderModelNotFound) {
            $previous = $e->getPrevious();

            if ($previous instanceof ModelNotFoundException) {
                return $renderModelNotFound($previous, $request);
            }

            return null;
        });
    })->create();
