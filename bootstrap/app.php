<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php', // Define el archivo de rutas web
        commands: __DIR__.'/../routes/console.php', // Define el archivo de comandos de la consola
        health: '/up', // Define la ruta para la verificación de salud de la aplicación
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Registra los alias de middleware.
        // 'admin' es un alias para la clase \App\Http\Middleware\AdminMiddleware.
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'monday.only' => \App\Http\Middleware\CheckMondayMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Define cómo manejar las excepciones en la aplicación.
        // No hay lógica específica aquí.
    })->create();