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
Route::get('template/{id}', 'TemplateController@show')->name('template.show');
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
Route::get('client/{id}', 'ClientController@show')->name('client.show');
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
Route::get('procedure/{id}', 'ProcedureController@show')->name('procedure.show');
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
Route::get('doctor/{id}', 'DoctorController@show')->name('doctor.show');
Route::put('doctor', 'DoctorController@update')->name('doctor.update');
Route::delete('doctor/{id}', 'DoctorController@destroy')->name('doctor.destroy');
Route::delete('doctor/restore/{id}', 'DoctorController@restore')->name('doctor.restore');

// /**
//  * @author:  Cesar Cuellar
//  * Fecha creación:  2021/11/24
//  * Servicios CRUD Tipification
//  */
// Route::get('tipification', 'TipificationController@index')->name('tipification.index');
// Route::post('tipification', 'TipificationController@store')->name('tipification.store');
// Route::get('tipification/{id}', 'TipificationController@show')->name('tipification.show');
// Route::put('tipification', 'TipificationController@update')->name('tipification.update');
// Route::delete('tipification/{id}', 'TipificationController@destroy')->name('tipification.destroy');
// Route::delete('tipification/restore/{id}', 'TipificationController@restore')->name('tipification.restore');


/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/26
 * Servicios CRUD Parameter-type
 */
Route::get('parameter-type', 'ParameterTypeController@index')->name('parameter-type.index');
Route::post('parameter-type', 'ParameterTypeController@store')->name('parameter-type.store');
Route::get('parameter-type/{id}', 'ParameterTypeController@show')->name('parameter-type.show');
Route::put('parameter-type', 'ParameterTypeController@update')->name('parameter-type.update');
Route::delete('parameter-type/{id}', 'ParameterTypeController@destroy')->name('parameter-type.destroy');
Route::delete('parameter-type/restore/{id}', 'ParameterTypeController@restore')->name('parameter-type.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/26
 * Servicios CRUD Parameter
 */
Route::get('parameter', 'ParameterController@index')->name('parameter.index');
Route::post('parameter', 'ParameterController@store')->name('parameter.store');
Route::get('parameter/{id}', 'ParameterController@show')->name('parameter.show');
Route::put('parameter', 'ParameterController@update')->name('parameter.update');
Route::delete('parameter/{id}', 'ParameterController@destroy')->name('parameter.destroy');
Route::delete('parameter/restore/{id}', 'ParameterController@restore')->name('parameter.restore');


/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/26
 * Servicios CRUD Campaign-user
 */
Route::get('campaign-user', 'CampaignUserController@index')->name('campaign-user.index');
Route::post('campaign-user', 'CampaignUserController@store')->name('campaign-user.store');
Route::get('campaign-user/{id}', 'CampaignUserController@show')->name('campaign-user.show');
Route::put('campaign-user', 'CampaignUserController@update')->name('campaign-user.update');
Route::delete('campaign-user/{id}', 'CampaignUserController@destroy')->name('campaign-user.destroy');
Route::delete('campaign-user/restore/{id}', 'CampaignUserController@restore')->name('campaign-user.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/26
 * Servicios CRUD Speciality Service
 */
Route::get('speciality-service', 'SpecialityServiceController@index')->name('speciality-service.index');
Route::post('speciality-service', 'SpecialityServiceController@store')->name('speciality-service.store');
Route::get('speciality-service/{id}', 'SpecialityServiceController@show')->name('speciality-service.show');
Route::put('speciality-service', 'SpecialityServiceController@update')->name('speciality-service.update');
Route::delete('speciality-service/{id}', 'SpecialityServiceController@destroy')->name('speciality-service.destroy');
Route::delete('speciality-service/restore/{id}', 'SpecialityServiceController@restore')->name('speciality-service.restore');

/**
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/11/26
 * Servicios CRUD consulting-room
 */
Route::get('consulting-room', 'ConsultingRoomController@index')->name('consulting-room.index');
Route::post('consulting-room', 'ConsultingRoomController@store')->name('consulting-room.store');
Route::get('consulting-room/{id}', 'ConsultingRoomController@show')->name('consulting-room.show');
Route::put('consulting-room', 'ConsultingRoomController@update')->name('consulting-room.update');
Route::delete('consulting-room/{id}', 'ConsultingRoomController@destroy')->name('consulting-room.destroy');
Route::delete('consulting-room/restore/{id}', 'ConsultingRoomController@restore')->name('consulting-room.restore');
