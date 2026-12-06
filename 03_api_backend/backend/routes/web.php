<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'sucesso' => true,
        'servico' => 'FIECfy API RESTful',
        'documentacao' => url('/api/saude'),
    ]);
});
