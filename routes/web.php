<?php

use App\Http\Controllers\EpargneController;
use Illuminate\Support\Facades\Route;


Route::post('/', [EpargneController::class, 'index'])->name('index');
Route::post('/calculer', [EpargneController::class, 'calculer'])->name('calculEpargne');

?>