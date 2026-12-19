<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Normalize SCRIPT_NAME so Symfony Request does not treat "/api" as a subdirectory baseUrl
// (otherwise /api/projects would lose its /api prefix and hit web /projects instead of REST API).
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// Ensure writable temporary storage directories exist on Vercel's read-only filesystem.
$tmpStorage = '/tmp/storage';
foreach ([
    $tmpStorage . '/app/public/projects/thumbnails',
    $tmpStorage . '/app/public/projects/gallery',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/framework/views',
    $tmpStorage . '/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

$app->handleRequest(Request::capture());
