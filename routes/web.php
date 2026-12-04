<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FieldController;
use App\Http\Controllers\Admin\InlineEditController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio público
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('country-club', [HomeController::class, 'countryClub'])->name('country-club');
Route::get('la-cumbre', [HomeController::class, 'laCumbre'])->name('la-cumbre');
Route::get('parque-acuatico', [HomeController::class, 'parqueAcuatico'])->name('parque-acuatico');
Route::permanentRedirect('ecopark', '/parque-acuatico'); // dirección del sitio anterior
Route::get('galeria', [HomeController::class, 'galeria'])->name('galeria');
Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('blog/{post}', [BlogController::class, 'show'])->name('blog.show');
Route::post('contacto', [HomeController::class, 'contact'])->middleware('throttle:5,1')->name('contact.store');
Route::post('suscripcion', [HomeController::class, 'subscribe'])->middleware('throttle:5,1')->name('subscribe.store');

/*
|--------------------------------------------------------------------------
| Panel de administración
|--------------------------------------------------------------------------
| admin        → edita textos e imágenes del sitio y su perfil.
| developer    → todo lo anterior + define campos y gestiona usuarios.
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
    });

    Route::middleware(['auth', 'active'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('contenidos', [ContentController::class, 'index'])->name('contents.index');
        Route::get('contenidos/{section}', [ContentController::class, 'edit'])->name('contents.edit');
        Route::put('contenidos/{section}', [ContentController::class, 'update'])->name('contents.update');

        Route::get('perfil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('perfil', [ProfileController::class, 'update'])->name('profile.update');

        // Modo edición sobre la página
        Route::get('editar-pagina', fn () => redirect()->route('home', ['editar' => 1]))->name('inline.start');
        Route::post('editar/{key}', [InlineEditController::class, 'update'])
            ->where('key', '[a-z0-9_.\-]+')
            ->name('inline.update');
        Route::post('editar/{key}/galeria', [InlineEditController::class, 'galleryAdd'])
            ->where('key', '[a-z0-9_.\-]+')
            ->name('inline.gallery.add');
        Route::post('editar/{key}/galeria/quitar', [InlineEditController::class, 'galleryRemove'])
            ->where('key', '[a-z0-9_.\-]+')
            ->name('inline.gallery.remove');

        Route::resource('blog', PostController::class)->except('show')->parameters(['blog' => 'post'])->names('posts');

        Route::get('mensajes', [MessageController::class, 'index'])->name('messages.index');
        Route::get('mensajes/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::delete('mensajes/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('suscriptores', [SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('suscriptores/exportar', [SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('suscriptores/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        Route::middleware('role:developer')->group(function () {
            Route::resource('campos', FieldController::class)
                ->except('show')
                ->parameters(['campos' => 'content'])
                ->names('fields');

            Route::resource('usuarios', UserController::class)
                ->except('show')
                ->parameters(['usuarios' => 'user'])
                ->names('users');
        });
    });
});
