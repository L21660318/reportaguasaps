<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\IncidentTypeController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí es donde se registran las rutas web de la aplicación.
|
*/

// Página de bienvenida
Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');


// Rutas públicas relacionadas con incidentes en la página de bienvenida
Route::prefix('welcome/incident')->group(function () {
    Route::get('/create', [WelcomeController::class, 'createIncident'])->name('welcome.create.incident');
    Route::post('/store', [WelcomeController::class, 'storeIncident'])->name('welcome.store.incident');
    Route::get('/search/{code?}', [WelcomeController::class, 'searchIncident'])->name('welcome.search.incident');
    Route::get('/show/{code?}', [WelcomeController::class, 'showIncident'])->name('welcome.show.incident');
});

// Rutas de noticias públicas si quieres mostrar algo en home (opcional)
// Route::get('/news', [NewsController::class, 'index'])->name('news.index');


// Rutas protegidas por autenticación
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile-photo', [ProfileController::class, 'destroyPhoto'])->name('profile.destroyPhoto');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Seguridad: Módulos, Roles, Permisos, Usuarios
    Route::resource('module', ModuleController::class)->parameters(['module' => 'module']);
    Route::resource('permission', PermissionController::class)->names('permission');
    Route::resource('role', RoleController::class)->parameters(['role' => 'role']);
    Route::resource('user', UserController::class)->parameters(['user' => 'user']);

    // Incidentes y tipos de incidentes
    Route::resource('incidentType', IncidentTypeController::class)->parameters(['incidentType' => 'incidentType']);
    Route::resource('incident', IncidentController::class)->parameters(['incident' => 'incident']);
    Route::get('incident/assign/{incident}', [IncidentController::class, 'assign'])->name('incident.assign');
    Route::post('incident-assigned/{incident}', [IncidentController::class, 'assigned'])->name('incident.assigned');
    Route::post('incident-evidenced/{incident}', [IncidentController::class, 'evidenced'])->name('incident.evidenced');

    // Noticias
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news/store', [NewsController::class, 'store']);
    Route::resource('news', NewsController::class);
});

require __DIR__ . '/auth.php';
