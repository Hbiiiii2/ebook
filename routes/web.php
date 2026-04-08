<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('books', BookController::class);

// Test route untuk akses PDF
Route::get('/test-pdf/{filename}', function ($filename) {
    $path = storage_path('app/public/books/' . $filename);
    if (file_exists($path)) {
        return response()->file($path);
    }
    return response('File not found', 404);
});
