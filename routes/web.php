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


/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/23
 * Servicios CRUD Campaign
 */
Route::get('campaign', 'CampaignController@index')->name('campaign.index');
Route::post('campaign', 'CampaignController@store')->name('campaign.store');
Route::get('campaign/{id}', 'CampaignController@show')->name('campaign.show');
Route::put('campaign', 'CampaignController@update')->name('campaign.update');
Route::delete('campaign/{id}', 'CampaignController@destroy')->name('campaign.destroy');
Route::delete('campaign/restore/{id}', 'CampaignController@restore')->name('campaign.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/23
 * Servicios CRUD Template
 */
Route::get('template', 'TemplateController@index')->name('template.index');
Route::post('template', 'TemplateController@store')->name('template.store');
Route::get('template/{id}', 'TemplateController@ishow')->name('template.show');
Route::put('template', 'TemplateController@update')->name('template.update');
Route::delete('template/{id}', 'TemplateController@destroy')->name('template.destroy');
Route::delete('template/restore/{id}', 'TemplateController@restore')->name('template.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/23
 * Servicios CRUD Client
 */
Route::get('client', 'ClientController@index')->name('client.index');
Route::post('client', 'ClientController@store')->name('client.store');
Route::get('client/{id}', 'ClientController@ishow')->name('client.show');
Route::put('client', 'ClientController@update')->name('client.update');
Route::delete('client/{id}', 'ClientController@destroy')->name('client.destroy');
Route::delete('client/restore/{id}', 'ClientController@restore')->name('client.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/24
 * Servicios CRUD Procedure
 */
Route::get('procedure', 'ProcedureController@index')->name('procedure.index');
Route::post('procedure', 'ProcedureController@store')->name('procedure.store');
Route::get('procedure/{id}', 'ProcedureController@ishow')->name('procedure.show');
Route::put('procedure', 'ProcedureController@update')->name('procedure.update');
Route::delete('procedure/{id}', 'ProcedureController@destroy')->name('procedure.destroy');
Route::delete('procedure/restore/{id}', 'ProcedureController@restore')->name('procedure.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/24
 * Servicios CRUD Doctor
 */
Route::get('doctor', 'DoctorController@index')->name('doctor.index');
Route::post('doctor', 'DoctorController@store')->name('doctor.store');
Route::get('doctor/{id}', 'DoctorController@ishow')->name('doctor.show');
Route::put('doctor', 'DoctorController@update')->name('doctor.update');
Route::delete('doctor/{id}', 'DoctorController@destroy')->name('doctor.destroy');
Route::delete('doctor/restore/{id}', 'DoctorController@restore')->name('doctor.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/24
 * Servicios CRUD Tipification
 */
Route::get('tipification', 'TipificationController@index')->name('tipification.index');
Route::post('tipification', 'TipificationController@store')->name('tipification.store');
Route::get('tipification/{id}', 'TipificationController@ishow')->name('tipification.show');
Route::put('tipification', 'TipificationController@update')->name('tipification.update');
Route::delete('tipification/{id}', 'TipificationController@destroy')->name('tipification.destroy');
Route::delete('tipification/restore/{id}', 'TipificationController@restore')->name('tipification.restore');
