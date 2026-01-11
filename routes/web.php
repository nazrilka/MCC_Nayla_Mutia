<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComicController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/finished');
});

/*
|--------------------------------------------------------------------------
| PUBLIC COMICS PAGES (GUEST BOLEH AKSES)
|--------------------------------------------------------------------------
*/
Route::get('/{status}', [ComicController::class, 'index'])
    ->whereIn('status', ['finished', 'ongoing', 'wishlist']);

/*
|--------------------------------------------------------------------------
| COMICS ACTIONS (NANTI BARU DI-PROTECT)
|--------------------------------------------------------------------------
*/
Route::get('/comics/create', [ComicController::class, 'create']);
Route::post('/comics', [ComicController::class, 'store']);

Route::get('/comics/{comic}/edit', [ComicController::class, 'edit']);
Route::put('/comics/{comic}', [ComicController::class, 'update']);
Route::delete('/comics/{comic}', [ComicController::class, 'destroy']);

Route::patch('/comics/{comic}/finished', [ComicController::class, 'markAsFinished']);
Route::patch('/comics/{comic}/ongoing', [ComicController::class, 'markAsOngoing']);
Route::patch('/comics/{comic}/chapter', [ComicController::class, 'updateChapter']);

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
