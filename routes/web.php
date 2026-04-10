<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/operacionesSumar/{num1}/{num2}',[OperacionesController::class,'suma']);
Route::get('/operacionesRestar/{num1}/{num2}',[OperacionesController::class,'resta']);
Route::get('/operacionesMultiplicar/{num1}/{num2}',[OperacionesController::class,'multiplicacion']);
Route::get('/operacionesDividir/{num1}/{num2}',[OperacionesController::class,'division']);
Route::get('/hallarX/{a}/{b}/{c}',[OperacionesController::class,'equivalentesEcuaciones']);
Route::get('/areaCuadrado/{lado}',[OperacionesController::class,'areaCuadrado']);
Route::get('/areaTriangulo/{base}/{altura}',[OperacionesController::class,'areaTriangulo']);
Route::get('/areaRectangulo/{base}/{altura}',[OperacionesController::class,'areaRectangulo']);
Route::get('/areaParalelogramo/{h}/{base}',[OperacionesController::class,'areaParalelogramo']);
Route::get('/areaCirculo/{radio}',[OperacionesController::class,'areaCirculo']);
Route::get('/areaTrapecio/{a}/{b}/{h}',[OperacionesController::class,'areaTrapecio']);