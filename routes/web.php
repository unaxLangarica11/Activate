<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sesión 1 · Reto "Ficha técnica"
|--------------------------------------------------------------------------
*/

// Si una ruta devuelve un array, Laravel lo convierte en JSON.
Route::get('/status', function () {
    return response()->json([
        'app' => config('app.name'),
        'env' => config('app.env'),
        'debug' => config('app.debug'),
        'versions' => [
            'laravel' => app()->version(),
            'php' => PHP_VERSION,
        ],
        'db' => config('database.default'),
        'timezone' => config('app.timezone'),
        'now' => now()->toDateTimeString(),
    ]);
})->name('status');

// Extra: compara APP_DEBUG=true y false. En producción nunca true: enseñaría el código y el .env.
Route::get('/boom', function () {
    throw new RuntimeException('Excepción de prueba');
});

/*
|--------------------------------------------------------------------------
| Sesiones 2-3 · Páginas
|--------------------------------------------------------------------------
*/

// Controlador invocable: Laravel ejecuta automáticamente su método __invoke().
Route::get('/', HomeController::class)->name('home');

// Route::view(): página estática, sin lógica → no necesita controlador.
Route::view('/about', 'about')->name('about');

// Redirección permanente (301) de la URL en castellano a la buena.
Route::permanentRedirect('/actividades', '/activities');

/*
|--------------------------------------------------------------------------
| Sesión 7 · Actividades: CRUD completo con Route::resource
|--------------------------------------------------------------------------
| Una sola línea crea las 7 rutas (index, create, store, show, edit, update,
| destroy) con sus nombres activities.index, activities.show…
| Compruébalo con: php artisan route:list --name=activities
*/
Route::resource('activities', ActivityController::class);

/*
|--------------------------------------------------------------------------
| Sesiones 4-5 · Categorías y perfiles
|--------------------------------------------------------------------------
*/

// {category:slug} → route model binding buscando por la columna slug (no por id).
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');

/*
|--------------------------------------------------------------------------
| Sesión 6 · Formulario de contacto (GET muestra, POST recibe)
|--------------------------------------------------------------------------
*/
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Sesión 7 · Reto: mensajes de contacto (recurso limitado a 4 acciones)
|--------------------------------------------------------------------------
| Ojo: el parámetro que crea es {contact_message} → en el controlador
| la variable tiene que llamarse $contactMessage para que haya binding.
*/
Route::resource('contact-messages', ContactMessageController::class)
    ->only(['index', 'show', 'update', 'destroy']);
