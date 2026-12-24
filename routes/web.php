<?php

use App\Http\Controllers\DatasetController;
use App\Http\Controllers\RunController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/datasets', [DatasetController::class, 'index'])->name('datasets.index');
Route::post('/datasets', [DatasetController::class, 'store'])->name('datasets.store');

Route::post('/datasets/{dataset}/runs', [RunController::class, 'store'])->name('runs.store');
Route::get('/runs', [RunController::class, 'index'])->name('runs.index');
Route::get('/runs/{run}', [RunController::class, 'show'])->name('runs.show');
Route::get('/runs/{run}/download', [RunController::class, 'download'])->name('runs.download');