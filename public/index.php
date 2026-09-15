<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Serve uploaded/static assets directly if the built-in PHP server is used.
if (PHP_SAPI === 'cli-server' && $_SERVER['SCRIPT_NAME'] !== '/index.php') {
    return false;
}

require __DIR__.'/../vendor/autoload.php';

(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
