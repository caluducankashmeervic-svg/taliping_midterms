<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Ensure bootstrap cache directory and files exist BEFORE Laravel boots
$bootstrapCache = __DIR__.'/../bootstrap/cache';
if (!is_dir($bootstrapCache)) {
    mkdir($bootstrapCache, 0755, true);
}
if (!file_exists($bootstrapCache.'/packages.php')) {
    file_put_contents($bootstrapCache.'/packages.php', '<?php return [];');
}
if (!file_exists($bootstrapCache.'/services.php')) {
    file_put_contents($bootstrapCache.'/services.php', '<?php return [];');
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
