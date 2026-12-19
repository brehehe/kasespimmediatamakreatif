<?php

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

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

	// HALAMAN UTAMA ADMIN
    Route::get('/admin', \Admin\Admin::class);

    // HALAMAN REGISTRASI
    Route::get('/admin/registrasi', \Registrasi\Registrasi::class);

    // HALAMAN MEJA TAMU
    Route::get('/admin/meja-tamu', \Mejatamu\Mejatamu::class);

    // HALAMAN KEHADIRAN
    Route::get('/admin/kehadiran', \Kehadiran\Kehadiran::class);

    Route::get('/storagelink', function () {        
       $target = '/home/u447318651/domains/mediatama.info/public_html/kasespim';
       $shortcut = '/home/u447318651/domains/mediatama.info/public_html/kasespim-web/storage';
       symlink($target, $shortcut);
    });

});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // HALAMAN UTAMA
    Route::get('/', \Main\Index::class);

});

Auth::routes();