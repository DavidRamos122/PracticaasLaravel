<?php

use App\Http\Controllers\OperacionControler;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/saludar', function () {
//     return "Bienvenio a mi paguina";
// });


//RUTA DE LA SUMA
Route::get('suma/{numUno}/{numDos}',[OperacionControler::class,'sumar']);

//RUTA DE LA RESTA
Route::get('resta/{numUno}/{numDos}',[OperacionControler::class,'resta']);
//RUTA DE LA DIVICION
Route::get('divicion/{numUno}/{numDos}',[OperacionControler::class,'divicion']);
//RUTA DE LA MULTIPLICACION
Route::get('multiplicacion/{numUno}/{numDos}',[OperacionControler::class,'multiplicacion']);
//RUTA DE LA CUADRATICA
Route::get('cuadratica/{numUno}/{numDos}/{numTres}',[OperacionControler::class,'ciadratica']);
