<?php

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
    return view('layouts.app');
});

Route::get('/register/preview', function () {
    return view('auth.preview');
})->name('register.preview');

Auth::routes(['verify' => true]);


Route::get('/payments/list/{studioId}/{eventId}', 'User\Payments@list');
Route::get('/payments/edit/{paymentId}', 'User\Payments@edit');
Route::post('/payments/edit/{paymentId}', 'User\Payments@update');

Route::group(['middleware' => ['auth']], function () {

    Route::group(['namespace' => 'User', 'prefix' => 'user'], function () {

        Route::post('studio', 'StudioController@store')->name('user.studio.store');
        Route::get('studio/create', 'StudioController@create')->name('user.studio.create');

        //todo fix middleware group
        Route::group(['middleware' => ['verify.studio']], function () {
        });

        Route::get('home', 'HomeController@index')->name('user.home');
        Route::put('reset/password', 'UserController@resetPassword')->name('user.reset.password');

        Route::get('students', 'StudentController@index')->name('user.students');
        Route::get('students/create', 'StudentController@create');
        Route::post('students', 'StudentController@store');

        Route::get('students/families', 'FamilyController@index');
        Route::get('students/families/create', 'FamilyController@create');
        Route::get('students/families/{family}/edit', 'FamilyController@edit');
        Route::patch('students/families/{family}', 'FamilyController@update');
        Route::delete('students/families/{family}', 'FamilyController@delete');
        Route::post('students/families', 'FamilyController@store');

        Route::get('students/{student}', 'StudentController@show');
        Route::patch('students/{student}', 'StudentController@update');
        Route::delete('students', 'StudentController@delete');

        Route::get('events', 'EventController@index')->name('user.events');
        Route::get('events/search', 'EventController@search')->name('user.events.search');

        Route::get('events/{event}/reserve', 'EventReservationController@index');
        Route::post('events/{event}/reserve', 'EventReservationController@store');

        Route::get('events/{event}/performances/create', 'PerformanceController@create')->middleware('free.reservation.slots');
        Route::post('events/{event}/performances', 'PerformanceController@store')->middleware('free.reservation.slots');
        Route::get('performances', 'PerformanceController@index')->name('user.performances');
        Route::get('performances/{performance}/edit', 'PerformanceController@edit');
        Route::patch('performances/{performance}', 'PerformanceController@update');

        Route::get('studio/edit', 'StudioController@edit')->name('user.studio.edit');
        Route::patch('studio', 'StudioController@update')->name('user.studio.update');

        Route::get('costs', 'CostController@index')->name('user.costs');

        Route::get('cart', 'CartController@index')->name('user.cart');
        Route::post('cart/pay', 'CartController@pay');

        Route::get('payments', 'PaymentController@index')->name('user.payments');

    });

    Route::group(['namespace' => 'Admin', 'prefix' => 'admin'], function () {

        Route::get('/', 'AdminController@index')->name('admin.list');
        Route::get('create', 'AdminController@create')->name('admin.create');
        Route::post('/', 'RegisterAdminController@register')->name('admin.store');
        Route::put('/{user}/reset/password', 'AdminController@resetPassword')->name('admin.reset.password');

        Route::get('studios', 'StudioController@index')->name('admin.studios');
        Route::delete('studios/{studio}', 'StudioController@delete')->name('admin.studios.delete');
        Route::get('studios/create', 'StudioController@create')->name('admin.studios.create');
        Route::get('studios/search', 'StudioController@search')->name('admin.studios.search');
        Route::post('studios', 'StudioController@store')->name('admin.studios.store');
        Route::get('studios/{studio}', 'StudioController@show')->name('admin.studios.show');
        Route::patch('studios/{studio}', 'StudioController@update')->name('admin.studios.edit');

        Route::post('studios/{studio}/user', 'UserController@createNewForStudio')->name('admin.studios.user.new');

        Route::get('students', 'StudentsController@index')->name('admin.students');
        Route::get('students/{student}', 'StudentsController@show')->name('admin.students.show');
        Route::patch('students/{student}', 'StudentsController@update');
        Route::get('students/search', 'StudentsController@search')->name('admin.students.search');
        Route::get('studios/{studio}/students/create', 'StudentsController@create')->name('admin.students.create');
        Route::post('studios/{studio}/students', 'StudentsController@store')->name('admin.students.store');
        Route::patch('students/classification', 'StudentsController@setClassification')->name('admin.students.select');
        Route::delete('students', 'StudentsController@delete');

        Route::get('events', 'EventController@index')->name('admin.events');
        Route::get('events/search', 'EventController@search')->name('admin.events.search');
        Route::get('events/create', 'EventController@create')->name('admin.events.create');
        Route::post('events', 'EventController@store')->name('admin.events.store');
        Route::get('events/{event}', 'EventController@edit');
        Route::patch('events/{event}', 'EventController@update');

        Route::get('home', 'HomeController@index')->name('admin.home');

        Route::get('email-templates', 'EmailTemplateController@index')->name('admin.email.templates');
        Route::get('email-templates/create', 'EmailTemplateController@create')->name('admin.email.templates.create');
        Route::get('email-templates/{template}/edit', 'EmailTemplateController@edit');
        Route::post('email-templates', 'EmailTemplateController@store');
        Route::delete('email-templates/{template}', 'EmailTemplateController@delete');
        Route::patch('email-templates/{template}', 'EmailTemplateController@update');

        Route::get('costs', 'CostController@index')->name('admin.fee');
        Route::patch('costs', 'CostController@update');

        Route::get('home/content', 'ContentController@index')->name('admin.home.manage.content');
        Route::patch('home/content', 'ContentController@update')->name('admin.home.manage.content.update');

        Route::delete('/{user}', 'AdminController@delete')->name('admin.delete');
    });
});
