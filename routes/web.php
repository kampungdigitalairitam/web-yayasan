<?php

use App\Livewire\DonasiWeb;
use App\Livewire\Home;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::get('/', Home::class);  
Route::get('/donasi', DonasiWeb::class);



// Preview File
// Route::get('/storage/{file}', function ($file) {
//     $path = storage_path('app/public' . $file);

//     if (!file_exists($path)) {
//         abort(404);
//     }

//     return response()->file($path, [
//         'Content-Type' => 'application/pdf',
//         'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
//     ]);
// })->where('file', '.*')->name('storage');