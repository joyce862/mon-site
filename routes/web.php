<?php

use App\Http\Controllers\ProfileController;
use App\http\Controllers\ProduitsController;
use App\http\Controllers\CommentairesController;
use Illuminate\Support\Facades\Route;

 Route::get('/welcome', function () {
   return view('welcome');
   })->name('welcome');

Route::get('/about', function () {
   return view('about');
   })->name('about');

Route::get('/dashboard', function () {
     return redirect()->route('produits.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::middleware(['auth'])->group(function () {
    Route::resource('produits', ProduitsController::class);
    Route::resource('commentaires', CommentairesController::class);

});
