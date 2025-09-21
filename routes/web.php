<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
});

Route::get('/', 'AuthController@index')->name('login');
Route::post('/', 'AuthController@store')->name('login');
Route::get('/dashboard/rekap', 'DashboardController@get_rekap_data');
Route::resource('/quick-count', 'QuickCountController',  [
    'uses' => ['index']
]);

Route::group(['middleware' => ['auth']], function () {
    Route::get('/logout', 'AuthController@logout')->name('logout');
    
    // Hanya Untuk Role Admin (role 1)
    Route::group(['middleware' => ['check.role:1']], function () {
        Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
        Route::resource('/user', 'UserController',  [
            'uses' => ['index', 'store', 'show', 'update', 'destroy']
        ]);

        Route::get('/guru/import', 'GuruController@download_format_import');
        Route::post('/guru/import', 'GuruController@import');
        Route::resource('/guru', 'GuruController',  [
            'uses' => ['index', 'store', 'show', 'update', 'destroy']
        ]);
        
        Route::get('/siswa/import', 'SiswaController@download_format_import');
        Route::post('/siswa/import', 'SiswaController@import');
        Route::resource('/siswa', 'SiswaController',  [
            'uses' => ['index', 'store', 'show', 'update', 'destroy']
        ]);

        Route::resource('/kandidat', 'KandidatController',  [
            'uses' => ['index', 'store', 'show', 'update', 'destroy']
        ]);

        Route::post('/setting-global/reset_data', 'SettingGlobalController@reset_data');
        Route::resource('/setting-global', 'SettingGlobalController',  [
            'uses' => ['index', 'store']
        ]);
    });

    // Untuk Role Guru (role 3) dan Siswa (role 2)
    Route::group(['middleware' => ['check.role:2,3']], function () {
        Route::resource('/voting', 'VotingController',  [
            'uses' => ['index', 'store']
        ]);
    });
});