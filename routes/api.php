<?php

use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/queues', function () {
    return Queue::with([
        'user',
        'service'
    ])->get();
});
