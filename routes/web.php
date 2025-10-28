<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Authentication;
use Illuminate\Support\Facades\Auth;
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


Route::group(['middleware' => ['auth']], function () {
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
    Route::get('campaign/paginate/{per_page}', 'CampaignController@paginate')->name('campaign.paginate');
    Route::get('campaign/paginate/{per_page}/filter/{filter?}', 'CampaignController@paginateFilter')->name('campaign.paginateFilter');
    Route::get('campaign/user/{user}', 'CampaignController@campaignByUser')->name('campaign.campaignByUser');
    Route::get('campaign/campaign/{campaign}', 'CampaignController@campaignByDoctor');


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
    Route::get('template/paginate/{per_page}', 'TemplateController@paginate')->name('template.paginate');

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
    Route::get('client/paginate/{per_page}', 'ClientController@paginate')->name('client.paginate');
    Route::get('client/identification/{identification}', 'ClientController@clientByIdentification')->name('client.clientByIdentification');



    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * Servicios CRUD Procedure
     */
    Route::get('procedure', 'ProcedureController@index')->name('procedure.index');
    Route::post('procedure', 'ProcedureController@store')->name('procedure.store');
    Route::get('procedure/{id}', 'ProcedureController@show')->name('procedure.show');
    Route::post('admin/updateProcedure', 'ProcedureController@update')->name('procedure.update');
    Route::delete('procedure/{id}', 'ProcedureController@destroy')->name('procedure.destroy');
    Route::delete('procedure/restore/{id}', 'ProcedureController@restore')->name('procedure.restore');
    Route::get('procedure/paginate/{per_page}', 'ProcedureController@paginate')->name('procedure.paginate');
    // Route::get('procedure/speciality/{speciality}', 'ProcedureController@procedureBySpeciality')->name('procedure.procedureBySpeciality');
    Route::get('procedure/campaign/{speciality}', 'ProcedureController@procedureByCampaign')->name('procedure.procedureByCampaign');
    Route::get('procedure/paginate/{per_page}/filter/{filter?}', 'ProcedureController@paginateFilter')->name('procedure.paginateFilter');
    Route::post("procedure/specialties", "ProcedureController@saveSpecialtyProcedures");
    Route::get("procedure/{id}/specialties", "ProcedureController@showSpecialtyProcedures");


    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * Servicios CRUD Doctor
     */
    Route::get('doctor', 'DoctorController@index')->name('doctor.index');
    Route::post('doctor', 'DoctorController@store')->name('doctor.store');
    Route::post('doctor/add', 'DoctorController@add')->name('doctor.add');
    Route::get('doctor/{id}', 'DoctorController@show')->name('doctor.show');
    Route::put('doctor', 'DoctorController@update')->name('doctor.update');
    Route::delete('doctor/{id}', 'DoctorController@destroy')->name('doctor.destroy');
    Route::delete('doctor/restore/{id}', 'DoctorController@restore')->name('doctor.restore');
    Route::get('doctor/paginate/{per_page}', 'DoctorController@paginate')->name('doctor.paginate');
    Route::get('doctor/consulting-room/{consultingRoom}', 'DoctorController@doctorByConsultingRoom')->name('doctor.doctorByConsultingRoom');
    //Route::get('doctor/user/{user}', 'DoctorController@doctorByUser')->name('doctor.doctorByUser');
    // Route::get('doctor/procedure/{procedure}', 'DoctorController@doctorByProcedure')->name('doctor.doctorByProcedure');
    Route::get('doctor/speciality/{speciality}', 'DoctorController@doctorBySpeciality')->name('doctor.doctorBySpeciality');
    Route::get('doctor/paginate/{per_page}/filter/{filter?}', 'DoctorController@paginateFilter')->name('doctor.paginateFilter');
    Route::post('doctor/by-criterion', 'DoctorController@byCriterion')->name('doctor.byCriterion');
    Route::get('doctor/campaign/{campaign}', 'DoctorController@doctorByCampaign')->name('doctor.doctorByCampaign');
    Route::post('doctor/procedure/multiple', 'DoctorController@doctorByProcedureMultiple')->name('doctor.doctorByProcedureMultiple');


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
    Route::get('parameter-type/paginate/{per_page}', 'ParameterTypeController@paginate')->name('parameter-type.paginate');
    Route::get('parameter_type_name/{name}', 'ParameterTypeController@parameterTypeByName')->name('parameter-type.parameterTypeByName');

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
    Route::get('parameter/paginate/{per_page}', 'ParameterController@paginate')->name('parameter.paginate');
    Route::get('parameter/byType/{type_id}', 'ParameterController@byType')->name('parameter.byType');
    Route::get('parameter/byType/state/{id}', 'ParameterController@parameterName')->name('parameter-type.parameterName');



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
    Route::get('campaign-user/paginate/{per_page}', 'CampaignUserController@paginate')->name('campaign-user.paginate');
    Route::get('campaign-user/user/{user}', 'CampaignUserController@campaignByUser')->name('campaign-user.campaignByUser');

    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/26
     * Servicios CRUD Speciality Service
     */
    // Route::get('speciality-service', 'SpecialityServiceController@index')->name('speciality-service.index');
    Route::post('speciality-service', 'SpecialityServiceController@store')->name('speciality-service.store');
    Route::get('speciality-service/{id}', 'SpecialityServiceController@show')->name('speciality-service.show');
    Route::put('speciality-service', 'SpecialityServiceController@update')->name('speciality-service.update');
    Route::delete('speciality-service/{id}', 'SpecialityServiceController@destroy')->name('speciality-service.destroy');
    Route::delete('speciality-service/restore/{id}', 'SpecialityServiceController@restore')->name('speciality-service.restore');
    Route::get('speciality-service/paginate/{per_page}', 'SpecialityServiceController@paginate')->name('speciality-service.paginate');
    // Route::get('speciality-service/campaign/{campaign}', 'SpecialityServiceController@specialityByCampaign')->name('speciality-service.specialityByCampaign');
    Route::post('speciality-service/campaign', 'SpecialityServiceController@specialityByCampaignEntity')->name('speciality-service.specialityByCampaignEntity');
    Route::get('speciality-service/doctor/{doctor}', 'SpecialityServiceController@specialityByDoctor')->name('speciality-service.specialityByDoctor');
    Route::get('speciality-service/paginate/{per_page}/filter/{filter?}', 'SpecialityServiceController@paginateFilter')->name('speciality-service.paginateFilter');
    Route::get('specialties/config', 'SpecialityServiceController@configureDoctorSpecialties')->name('speciality-service.configureDoctorSpecialties');



    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/26
     * Servicios CRUD consulting-room
     */

    Route::post('consulting-room', 'ConsultingRoomController@store')->name('consulting-room.store');
    Route::get('consulting-room/{id}', 'ConsultingRoomController@show')->name('consulting-room.show');
    Route::put('consulting-room', 'ConsultingRoomController@update')->name('consulting-room.update');
    Route::delete('consulting-room/{id}', 'ConsultingRoomController@destroy')->name('consulting-room.destroy');
    Route::delete('consulting-room/restore/{id}', 'ConsultingRoomController@restore')->name('consulting-room.restore');
    Route::get('consulting-room/paginate/{per_page}', 'ConsultingRoomController@paginate')->name('consulting-room.paginate');
    Route::get('consulting-room/campaign/{campaign}', 'ConsultingRoomController@consultingRoomByCampaign')->name('consulting-room.consultingRoomByCampaign');
    Route::get('consulting-room/paginate/{per_page}/filter/{filter?}', 'ConsultingRoomController@paginateFilter')->name('consulting-room.paginateFilter');
    Route::post('consulting-room/procedure/multiple', 'ConsultingRoomController@consultingRoomByProcedureMultiple')->name('consulting-room.consultingRoomByProcedureMultiple');

    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * Servicios CRUD Doctor-procedure-quota
     */
    // Route::get('doctor-procedure-quota', 'DoctorProcedureQuotaController@index')->name('doctor-procedure-quota.index');
    // Route::post('doctor-procedure-quota', 'DoctorProcedureQuotaController@store')->name('doctor-procedure-quota.store');
    // Route::get('doctor-procedure-quota/{id}', 'DoctorProcedureQuotaController@show')->name('doctor-procedure-quota.show');
    // Route::put('doctor-procedure-quota', 'DoctorProcedureQuotaController@update')->name('doctor-procedure-quota.update');
    // Route::delete('doctor-procedure-quota/{id}', 'DoctorProcedureQuotaController@destroy')->name('doctor-procedure-quota.destroy');
    // Route::delete('doctor-procedure-quota/restore/{id}', 'DoctorProcedureQuotaController@restore')->name('doctor-procedure-quota.restore');
    // Route::get('doctor-procedure-quota/paginate/{per_page}', 'DoctorProcedureQuotaController@paginate')->name('doctor-procedure-quota.paginate');
    // Route::get('doctor-procedure-quota/doctor/{doctor}', 'DoctorProcedureQuotaController@doctorProcedureQuotaByDoctor')->name('doctor-procedure-quota.doctorProcedureQuotaByDoctor');

    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * Servicios CRUD Doctor-schedulle
     */
    Route::get('doctor-schedule', 'DoctorScheduleController@index')->name('doctor-schedule.index');
    Route::post('doctor-schedule', 'DoctorScheduleController@store')->name('doctor-schedule.store');
    Route::get('doctor-schedule/generate/{id}', 'DoctorScheduleController@generate')->name('doctor-schedule.generate');
    Route::get('doctor-schedule/{id}', 'DoctorScheduleController@show')->name('doctor-schedule.show');
    Route::put('doctor-schedule', 'DoctorScheduleController@update')->name('doctor-schedule.update');
    Route::delete('doctor-schedule/{id}', 'DoctorScheduleController@destroy')->name('doctor-schedule.destroy');
    //Route::delete('doctor-schedule/confirmed/{id}', 'DoctorScheduleController@destroyConfirmed')->name('doctor-schedule.destroyConfirmed');
    Route::delete('doctor-schedule/restore/{id}', 'DoctorScheduleController@restore')->name('doctor-schedule.restore');
    Route::get('doctor-schedule/paginate/{per_page}', 'DoctorScheduleController@paginate')->name('doctor-schedule.paginate');
    // Route::get('doctor-schedule/doctor/{doctor_id}', 'DoctorScheduleController@doctorScheduleByDoctor')->name('doctor-schedule.doctorScheduleByDoctor');
    Route::get('doctor-schedule/speciality/doctor/{speciality_id}/{doctor_id}', 'DoctorScheduleController@doctorScheduleBySpecialityDoctor')->name('doctor-schedule.doctorScheduleBySpecialityDoctor');
    Route::post('doctor-schedule/block', 'DoctorScheduleController@blockSchedules')->name('doctor-schedule.block');
    Route::post('doctor-schedule/unlock', 'DoctorScheduleController@unlockSchedules')->name('doctor-schedule.unlock');
    Route::post('doctor-schedule/confirmed/delete', 'DoctorScheduleController@destroyConfirmed')->name('doctor-schedule.destroyConfirmed');



    /**
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * Servicios CRUD Doctor-procedure
     */
    Route::get('doctor-procedure', 'DoctorProcedureController@index')->name('doctor-procedure.index');
    Route::post('doctor-procedure', 'DoctorProcedureController@store')->name('doctor-procedure.store');
    Route::get('doctor-procedure/{id}', 'DoctorProcedureController@show')->name('doctor-procedure.show');
    Route::get('doctor-procedure/user/{id}', 'DoctorProcedureController@doctorProcedureByUser')->name('doctor-procedure.doctorProcedureByUser');
    Route::get('doctor-procedure/groupby-speciality/user/{id}', 'DoctorProcedureController@doctorProcedureByUserGroupBySpeciality')->name('doctor-procedure.doctorProcedureByUserGroupBySpeciality');
    Route::put('doctor-procedure', 'DoctorProcedureController@update')->name('doctor-procedure.update');
    Route::delete('doctor-procedure/{id}', 'DoctorProcedureController@destroy')->name('doctor-procedure.destroy');
    Route::delete('doctor-procedure/restore/{id}', 'DoctorProcedureController@restore')->name('doctor-procedure.restore');
    Route::get('admin/manageDoctors', 'DoctorProcedureController@manageDoctors')->name('doctor-procedure.manageDoctors');
    Route::post('admin/saveSpecialtyExam', 'DoctorProcedureController@saveSpecialtyExamRelationship')->name('doctor-procedure.saveSpecialtyExamRelationship');
    Route::get('admin/assignedSpecialties', 'DoctorProcedureController@assignedSpecialties')->name('doctor-procedure.assignedSpecialties');
    Route::get('admin/assignedSpecialtiesByCampaing', 'DoctorProcedureController@assignedSpecialtiesByCampaing')->name('doctor-procedure.assignedSpecialtiesByCampaing');







    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * Servicios CRUD Schedulle
     */
    Route::get('schedule', 'ScheduleController@index')->name('schedule.index');
    Route::post('schedule', 'ScheduleController@store')->name('schedule.store');
    Route::get('schedule/{id}', 'ScheduleController@show')->name('schedule.show');
    Route::put('schedule', 'ScheduleController@update')->name('schedule.update');
    Route::delete('schedule/{id}', 'ScheduleController@destroy')->name('schedule.destroy');
    Route::delete('schedule/restore/{id}', 'ScheduleController@restore')->name('schedule.restore');
    Route::get('schedule/paginate/{per_page}', 'ScheduleController@paginate')->name('schedule.paginate');
    Route::post('schedule/agendamiento', 'ScheduleController@agendamiento')->name('schedule.agendamiento');
    Route::get('schedule/client/{client}', 'ScheduleController@scheduleByclient')->name('schedule.scheduleByclient');
    Route::get('schedule/paginate/{per_page}/client/{client}/{campaign}/{sort_field}/{sort_order}', 'ScheduleController@paginateScheduleByclient')->name('schedule.paginateScheduleByclient');
    // Route::post('schedule/confirmation', 'ScheduleController@confirmation')->name('schedule.confirmation');
    // Route::post('schedule/cancel', 'ScheduleController@cancel')->name('schedule.cancel');
    Route::post('schedule/cancel-block', 'ScheduleController@cancelAndBlock')->name('schedule.cancelAndBlock');
    Route::post('schedule/scheduleByprocedureGroupByDay', 'ScheduleController@scheduleByprocedureGroupByDay')->name('schedule.scheduleByprocedureGroupByDay');
    Route::post('schedule/printScheduleByprocedureGroupByDay', 'ScheduleController@printScheduleByprocedureGroupByDay')->name('schedule.printScheduleByprocedureGroupByDay');
    Route::post('schedule/nextScheduleByprocedure', 'ScheduleController@nextScheduleByprocedure')->name('schedule.nextScheduleByprocedure');
    Route::post('schedule/printNextScheduleByprocedure', 'ScheduleController@printNextScheduleByprocedure')->name('schedule.printNextScheduleByprocedure');
    Route::get('schedule/client/doctor/{doctor}', 'ScheduleController@scheduleClientByDoctor')->name('schedule.scheduleClientByDoctor');
    Route::get('schedule/doctor/{doctor}', 'ScheduleController@scheduleByDoctor')->name('schedule.scheduleByDoctor');
    Route::get('schedule/client/paginate/{per_page}/{criterion}/{id}/{client}', 'ScheduleController@paginateScheduleByclientAndCriterion')->name('schedule.paginateScheduleByclientAndCriterion');
    Route::get('schedule/client/{criterion}/{id}', 'ScheduleController@scheduleByclientAndCriterion')->name('schedule.scheduleByclientAndCriterion');
    Route::get('schedule/calendar/client/{client}/{campaign}', 'ScheduleController@scheduleCalendarByclient')->name('schedule.scheduleCalendarByclient');
    Route::get('client_appointments', 'ScheduleController@clientAppointments')->name('schedule.clientAppointments');
    Route::get('schedules/medical_states', 'ScheduleController@scheduledMedicalStates')->name('schedule.scheduledMedicalStates');
    Route::get('seeSchedulesDoctor', 'DoctorScheduleController@seeSchedulesByDoctor')->name('doctor-schedule.index'); //->name('schedule.seeSchedulesByDoctor');
    Route::post('schedule/assistance', 'ScheduleController@Actualizacionstate')->name('schedule.actualizacionstate');

    //paginate/5/client/1/1

    Route::get('temporal-schedule', 'TemporalScheduleController@index')->name('temporal-schedule.index');
    Route::get('temporal-schedule/{id}', 'TemporalScheduleController@show')->name('temporal-schedule.show');
    // Route::post('temporal-schedule/agendamiento', 'TemporalScheduleController@agendamiento')->name('temporal-schedule.agendamiento');
    Route::post('temporal-schedule/agendamiento/hours', 'TemporalScheduleController@agendamientoHours')->name('temporal-schedule.agendamientoHours');
    Route::post('temporal-schedule/agendamiento-doctor', 'TemporalScheduleController@agendamientoDoctor')->name('temporal-schedule.agendamientoDoctor');
    // Route::post('temporal-schedule/agendamiento/register', 'TemporalScheduleController@agendamientoRegister')->name('temporal-schedule.agendamientoRegister');
    Route::get('temporal-schedule/maxAgendamiento/{campaign}', 'TemporalScheduleController@maxDateAgendamiento')->name('temporal-schedule.maxDateAgendamiento');
    Route::post('temporal-schedule/agendamiento/doctor/hours', 'TemporalScheduleController@agendamientoHoursDoctor')->name('temporal-schedule.agendamientoHoursDoctor');
    Route::delete('temporal-schedule/destroy/{id}/{user_id}', 'TemporalScheduleController@destroy')->name('temporal-schedule.destroy');
    Route::post('temporal-schedule/destroy-range', 'TemporalScheduleController@destroyRange')->name('temporal-schedule.destroyRange');
    Route::post('temporal-schedule/select/', 'TemporalScheduleController@selectTemporal')->name('temporal-schedule.selectTemporal');
    Route::post('temporal-schedule/release/', 'TemporalScheduleController@releaseTemporal')->name('temporal-schedule.releaseTemporal');

    /**
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * Servicios CRUD Tipification
     */
    Route::get('tipificationByAction/{action}', 'TipificationController@tipificationByAction')->name('tipification.tipificationByAction');
    Route::get('tipification/cancel', 'TipificationController@cancelAction')->name('tipification.cancelAction');




    /**
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * Servicios CRUD Doctor-user
     */
    Route::get('history/paginate/{per_page}/client/{client}/{campaign}/{sort_field}/{sort_order}', 'HistoryController@paginateHistoryByclient')->name('history.paginateHistoryByclient');
    Route::get('history/dating_history', 'HistoryController@datingHistory')->name('history.datingHistory');


    Route::get('entities', 'EntityController@index')->name('entity.index');
    Route::get('entities/{campaignId}', 'EntityController@entitiesByCampign')->name('entity.bycampaign');

    // Route::get('entitiesbyspeciality', 'EntitySpecialityserviceController@entitiesBySpeciality')->name('entity.index');
    // Route::get('specialitiesbyentity', 'EntitySpecialityserviceController@specialitiesByEntity')->name('entity.index');
    Route::get('preferred-doctor/{specialityId}', 'PreferredDoctorController@index')->name('preferred-doctor.index');
    Route::get('refered-doctor/{specialityId}', 'ReferringDoctorController@index')->name('refered-doctor.index');

    Route::get('consultingroom-procedure/{consultingRoomId}', 'ConsultingroomProcedureController@consultingRoomByRoom')->name('consultingroom-procedure.byroom');
    Route::get('consultingroom-procedure/procedure/{procedureId}', 'ConsultingroomProcedureController@consultingRoomByProcedure')->name('consultingroom-procedure.byprocedure');
    Route::put('consultingroom-procedure', 'ConsultingroomProcedureController@update')->name('consultingroom-procedure.update');

    Route::post('schedule/paginate', 'ScheduleController@paginateSchedule')->name('schedule.paginateSchedule');
    Route::post('schedule/download', 'ScheduleController@scheduleDownload')->name('schedule.scheduleDownload');


    /**
     * API's of RequestController
     */
    Route::post('public_portal/request/create', 'RequestController@create_request')->name('request.create_request');
    Route::put('public_portal/request/edit', 'RequestController@edit_request')->name('request.edit_request');
    Route::delete('public_portal/request/delete', 'RequestController@delete_request')->name('request.delete_request');
    Route::post('public_portal/request/list', 'RequestController@request_list')->name('request.requestList');
    Route::post('public_portal/request/request_list_excel', 'RequestController@requestListExcel');
    Route::post('public_portal/reports/info_schedule', 'ScheduleController@publicInfoSchedule')->name('request.requestList');
    Route::post('public_portal/reports/info_schedule_excel', 'ScheduleController@publicInfoScheduleExcel')->name('request.requestList');
    Route::get('auth/logout', 'AuthController@logout');
    Route::get('public_portal/type_request', 'RequestController@list_type_request')->name('request.listTypeRequest');
    Route::post('public_portal/request_downloand', 'RequestController@request_downloand')->name('request.requestDownloand');


    // Esto creará automáticamente todas las rutas necesarias para un CRUD. Por ejemplo:
    // GET /companies → index (listar todos).
    // POST /companies → store (guardar).
    // GET /companies/{id} → show (mostrar).
    // PUT/PATCH /companies/{id} → update (actualizar).
    // DELETE /companies/{id} → destroy (eliminar).
    Route::get('companies/list', 'CompanyController@list')->name('company.list');
    Route::resource('companies', "CompanyController");
    Route::put('companies/state/{id}', 'CompanyController@updateState')->name('company.updateState');


    /**
     * Tipos de Programacion (Duracion de las consultas)
     */
    #Apis para la gestión de relaciones
    Route::post("company/company_doctor", "CompanyController@CompanyDoctor");
    Route::post("company/doctor_company", "CompanyController@DoctorCompany");
    Route::post("company/company_procedure", "CompanyController@CompanyProcedure");

    Route::get("company/get_company_doctor", "CompanyController@GetCompanyDoctor");
    Route::get("company/get_company_procedure", "CompanyController@GetCompanyProcedure");

    Route::get("company/get_doctor_company", "CompanyController@GetDoctorCompany");
    Route::get("company/get_procedure_company", "CompanyController@GetProcedureCompany");
});
Route::resource('type-programming', 'TypeProgrammingController');
Route::get("resources/categories", "ResourceController@categoryIndex");
Route::apiResource("resources", "ResourceController");
Route::delete("resources/restore/{id}", "ResourceController@restore");

Route::post('auth/login', 'AuthController@login');
Route::post('auth/resetPassword', 'AuthController@reset_password');
Route::post('auth/updatePassword/{token}', 'AuthController@update_password');

Route::get('doctor/procedure/{specialty}/{agreement}', 'DoctorController@doctorByProcedure')->name('doctor.doctorByProcedure');
Route::get('procedure/speciality/{speciality}', 'ProcedureController@procedureBySpeciality')->name('procedure.procedureBySpeciality');
Route::get('doctor-schedules/date-consulting-room/{doctor_procedure_id}', 'DoctorScheduleController@getDoctorScheduleDatesByConsultingRoom')->name('doctor-schedules.getDoctorScheduleDatesByConsultingRoom');
Route::get('doctor-schedules/available-agendas/{doctor_schedule_id}/{resource_id}', 'DoctorScheduleController@getDoctorScheduleAvailableAgendas')->name('doctor-schedules.getDoctorScheduleAvailableAgendas');
Route::post('doctor-schedules/obtain_agendas', 'DoctorScheduleController@doctorScheduleObtainagendas')->name('doctor-schedules.doctorScheduleObtainagendas');
Route::get('speciality-service/campaign/{campaign}', 'SpecialityServiceController@specialityByCampaign')->name('speciality-service.specialityByCampaign');
Route::get('speciality-service', 'SpecialityServiceController@index')->name('speciality-service.index');


Route::get('speciality-service/campaignByCode/{code_campaign}', 'SpecialityServiceController@specialityByCodeCampaign')->name('speciality-service.specialityByCodeCampaign');
Route::get('procedure/specialityByCode/{code_speciality}', 'ProcedureController@procedureByCodeSpeciality')->name('procedure.procedureByCodeSpeciality');
Route::get('doctor-schedule/ByCodeDoctor/{code_doctor}', 'DoctorScheduleController@doctorScheduleByCodeDoctor')->name('doctor-schedule.doctorScheduleByCodeDoctor');
Route::get('doctor/doctorByCodeProcedure/{code_procedure}', 'DoctorController@doctorByCodeProcedure')->name('doctor.doctorByCodeProcedure');
Route::get('consulting-room/procedure/{procedure}', 'ConsultingRoomController@consultingRoomByProcedure')->name('consulting-room.consultingRoomByProcedure');
Route::post('schedule/confirmation', 'ScheduleController@confirmation')->name('schedule.confirmation');
Route::post('schedule/cancel', 'ScheduleController@cancel')->name('schedule.cancel');

Route::post('temporal-schedule/agendamiento', 'TemporalScheduleController@agendamiento')->name('temporal-schedule.agendamiento');
Route::post('temporal-schedule/agendamiento/register', 'TemporalScheduleController@agendamientoRegister')->name('temporal-schedule.agendamientoRegister');

Route::get('admin/manageProcedures', 'ProcedureController@listAdminProcedure')->name('procedure.listAdminProcedure');

/**
 * endpoint publico para empresas
 */
Route::get('companies/agreement/{type_id}', 'CompanyController@agreement')->name('company.agreement');
Route::post('process-data/servinte/{stage}', 'FormProcessAndSendServinteDataController');

Route::get('consulting-room', 'ConsultingRoomController@index')->name('consulting-room.index');

Route::get('servinte/appointment/consult', 'ConsultAppointmentController');

Route::get('doctor-procedures/price', 'DoctorProcedureController@getPrice');

/**
 * endpoind para procesar y enviar datos para confirmar o cancelar citas en portal público.
 *  @author: Yulisa Jiménez
 *  @date: 28-04-2025
 */
Route::post('confirmation-schedule', 'FormProcessAndSendServinteDataController@confirmationSchedule')->name('confirmation.schedule');

/**
 * Retorna las listas pendientes de acuerdo a lo recibido
 *  @author: Yulisa Jiménez
 *  @date: 13-05-2025
 */
Route::get('pending-schedule', 'PendingSchedulesController@index')->name('pending-schedules.index');
/**
 * Obtener las tareas del backoffice con paginación
 *  @author: Yulisa Jiménez
 *  @date: 13-05-2025
 */
Route::get('backoffice-task', 'BackofficeTaskController@index')->name('backoffice-task.index');
/**
 * Actualiza las relaciones de homologación entre recursos padres e hijos
 *  @author: Yulisa Jiménez
 *  @date: 20-06-2025
 */
Route::post('homologation-resources', 'HomologationResourceController@updateHomologationResources')->name('homologation.resources');
/**
 * Consulta todos los recursos hijos asociados a un recurso padre a través de la tabla de homologación.
 *  @author: Yulisa Jiménez
 *  @date: 20-06-2025
 */
Route::get('homologation-resources/{id_padre}', 'HomologationResourceController@consultHomologationResources')->name('homologation-resources.id_padre');

/**
 * Creación y actualización de pacientes.
 * @author: Yulisa Jiménez
 * @Fecha creación: 2025/07/09
 */
Route::post('patients/create-or-update', 'PatientController@createOrUpdatePatient')->name('patients.createOrUpdate');

/**
 * Informacion base del cliente, mas data generica 
 */
Route::post('patients/info','PatientController@patientInfo')->name('patientInfo');
/**
 * Endpoint público que intenta login con el API de Servinte para que no se visualice las credenciales.
 * @author Yulisa Jiménez
 * Fecha creación: 2025/10/28
 */
Route::get('/servinte/test-connection', [AuthController::class, 'testConnection'])->name('test-connection-servinte');

