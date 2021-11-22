<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Authentication;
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

Auth::routes();
Route::get('/', 'AppMasterController@inicio')->name('start');

Route::get('/home', 'HomeController@index')->name('home');

// Route::get('/ejemplo/{ejemplo}', 'EjemploController@index')->name('index');

Route::get('campaign', 'CampaignController@index')->name('index');
Route::post('campaign', 'CampaignController@store')->name('store');
