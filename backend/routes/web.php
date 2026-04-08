<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => config('app.name'),
        'status' => 'ok',
        'message' => 'Ecom backend is running.',
        'docs' => [
            'health' => url('/up'),
            'catalog' => url('/api/catalog/products'),
            'categories' => url('/api/catalog/categories'),
        ],
    ]);
});
