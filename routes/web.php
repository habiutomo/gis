<?php

use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MapController::class, 'index'])->name('dashboard');
Route::get('/api/wilayah', [MapController::class, 'data'])->name('wilayah.data');
Route::get('/analysis', [MapController::class, 'page'])->defaults('page', 'analysis')->name('analysis');
Route::get('/map', [MapController::class, 'page'])->defaults('page', 'map')->name('map');
Route::get('/data', [MapController::class, 'page'])->defaults('page', 'data')->name('data.index');
Route::post('/data', [MapController::class, 'store'])->name('data.store');
Route::put('/data/{wilayah}', [MapController::class, 'update'])->name('data.update');
Route::delete('/data/{wilayah}', [MapController::class, 'destroy'])->name('data.destroy');
Route::get('/data/export', [MapController::class, 'export'])->name('data.export');
Route::get('/layers', [MapController::class, 'page'])->defaults('page', 'layers')->name('layers.index');
Route::post('/layers', [MapController::class, 'saveLayer'])->name('layers.store');
Route::patch('/layers/{layer}/toggle', [MapController::class, 'toggleLayer'])->name('layers.toggle');
Route::delete('/layers/{layer}', [MapController::class, 'deleteLayer'])->name('layers.destroy');
Route::get('/import', [MapController::class, 'page'])->defaults('page', 'import')->name('import.index');
Route::post('/import', [MapController::class, 'import'])->name('import.store');
Route::get('/import/template', [MapController::class, 'template'])->name('import.template');
Route::get('/history', [MapController::class, 'page'])->defaults('page', 'history')->name('history');
Route::get('/settings', [MapController::class, 'page'])->defaults('page', 'settings')->name('settings');
Route::put('/settings', [MapController::class, 'saveSettings'])->name('settings.save');
