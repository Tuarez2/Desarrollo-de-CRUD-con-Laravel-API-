<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicasController;

Route::get('/musicas', [MusicasController::class, 'getMusicas']);
Route::get('/musicas/{id}',[MusicasController::class, 'getMusica']);
Route::post('/musicas', [MusicasController::class, 'createMusica']);
Route::put('/musicas/{id}', [MusicasController::class, 'updateMusica']);
Route::delete('/musicas/{id}', [MusicasController::class, 'deleteMusica']);
