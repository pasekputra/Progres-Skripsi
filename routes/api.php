<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

// permintaan get/post  
Route::match(['get', 'post'], '/webhook', function (Request $request) {
    Log::info('Webhook masuk', $request->all());
    return response()->json(['status' => 'ok']);
});