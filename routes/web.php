<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnexoFinanciamientoPdfController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::statamic('example', 'example-view', [
//    'title' => 'Example'
// ]);

Route::get('/blog', function () {
         return view('blog.index');
})->name('eventos');

Route::get('/blog', function () {
           return view('blog.show');
})->name('vista');

Route::post('/formulario-financiamiento-de-articulos-cientificos/pdf', AnexoFinanciamientoPdfController::class)
    ->middleware('throttle:5,1')
    ->name('formulario-financiamiento.pdf');

