<?php

define('LARAVEL_START', microtime(true));

// Register the Composer autoloader
require __DIR__.'/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';

// Disable package discovery by creating the manifest file
$manifestPath = __DIR__.'/bootstrap/cache/packages.php';
$servicesPath = __DIR__.'/bootstrap/cache/services.php';

if (!file_exists($manifestPath)) {
    file_put_contents($manifestPath, '<?php return [];');
}

if (!file_exists($servicesPath)) {
    file_put_contents($servicesPath, '<?php return [];');
}

// Run the application
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
