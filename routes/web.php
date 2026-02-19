<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;


Route::get('/',[EventController::class, 'index']);
Route::get('/events/create',[EventController::class, 'create'])->middleware('auth'); /*Apenas usuarios logados podem acessar*/
Route::get('/events/{id}',[EventController::class, 'show']);

Route::delete('/events/{id}',[EventController::class,'destroy']);

Route::post('/events', [EventController::class, 'store'])
    ->middleware('auth')
    ->name('events.store');

Route::get('/events/edit/{id}', [EventController::class, 'edit'])->middleware('auth');
Route::put('events/update/{id}', [EventController::class,'update'])->middleware('auth');

Route::get('/contact', [EventController::class, 'contact']);


Route::get('/dashboard', [EventController::class,'dashboard'])->middleware('auth');