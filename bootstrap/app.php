<?php

// Ensure cache directory and files exist BEFORE anything else
$cacheDir = __DIR__.'/cache';
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0755, true);
}
if (!file_exists($cacheDir.'/packages.php')) {
    @file_put_contents($cacheDir.'/packages.php', '<?php return [];');
}
if (!file_exists($cacheDir.'/services.php')) {
    @file_put_contents($cacheDir.'/services.php', '<?php return [];');
}

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
