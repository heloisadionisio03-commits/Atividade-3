<?php

use App\Http\Controllers\ptincipalcontroller;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

route::get('/bakery', [ptincipalcontroller::class, 'bakery']);

route::get('sobre-nos',[ptincipalcontroller::class,'sobre-nos']);

route::get('contato',[ptincipalcontroller::class,'contato']);