<?php

use App\Http\Controllers\Admin\BeneficiarioController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\RegistroController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UbicacionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicController;
use App\Models\CasaDeAbuelo;
use App\Models\Comuna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Termwind\Components\Hr;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//rutas publicas
Route::get('/', [PublicController::class, 'index'])->name('inicio');
Route::get('/empresa', [PublicController::class, 'empresa']);

//rutas para admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function(){
    Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('dashboard');
    // Admin / User
    Route::resource('/user', UserController::class);
    // Admin / Category
    Route::resource('/category', CategoryController::class);
    // Admin / Service
    Route::resource('/service', ServiceController::class);
    // Admin / Post
    Route::resource('/post', PostController::class);
    // Admin / Page
    Route::resource('/page', PageController::class);
    // Admin / Registro
    Route::resource('/registro', RegistroController::class);
    // Admin / Beneficiarios
    Route::resource('/beneficiario', BeneficiarioController::class);
    Route::get('/municipios/{estado_id}', [UbicacionController::class, 'getMunicipios']);
    Route::get('/parroquias/{municipio_id}', [UbicacionController::class, 'getParroquias']);
   // Route::get('/api/comunas/{parroquia_id}', function ($parroquia_id) {
   // return Comuna::where('parroquia_id', $parroquia_id)->get();
   // });

    //Route::get('/api/casas-abuelos/{comuna_id}', function ($comuna_id) {
    //    return CasaDeAbuelo::where('comuna_id', $comuna_id)->get();
    //});
    //Route::get('/api/comunas/{parroquia_id}', [UbicacionController::class, 'getComunas']);
    //Route::get('/api/casas-abuelos/{comuna_id}', [UbicacionController::class, 'getCasasAbuelos']);
    Route::get('/comunas-por-parroquia/{parroquia}', [UbicacionController::class, 'getComunas'])->name('comunas.por.parroquia');
    Route::get('/casas-por-comuna/{comuna}', [UbicacionController::class, 'getCasasAbuelos'])->name('casas.por.comuna');
    // Otras rutas para admin
});


//rutas para editor
Route::prefix('editor')->name('editor.')->middleware(['auth', 'role:editor'])->group(function(){
    Route::get('/dashboard', [HomeController::class, 'editorDashboard'])->name('dashboard');
    // Otras rutas para editor
});
