<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenetikAlgoritmaController;
use App\Http\Controllers\LinearSearchController;
use App\Http\Controllers\BineriSearchController;
use App\Http\Controllers\ParticleSwarmOptimizationController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/genetik-algoritma', [GenetikAlgoritmaController::class, 'index']);
Route::get('/particle-swarm-optimization', [ParticleSwarmOptimizationController::class, 'index']);
Route::get('/', [LinearSearchController::class, 'index'])->name('home');
Route::post('/', [LinearSearchController::class, 'cari'])->name('cari');
Route::put('/', [BineriSearchController::class, 'search'])->name('search');