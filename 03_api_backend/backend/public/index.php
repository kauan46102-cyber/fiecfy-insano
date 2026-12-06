<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($manutencao = __DIR__.'/../storage/framework/maintenance.php')) {
    require $manutencao;
}

require __DIR__.'/../vendor/autoload.php';

(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
