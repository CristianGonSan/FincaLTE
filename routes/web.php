<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\{
    ForgotPasswordController,
    LoginController,
    RegisterController,
    ResetPasswordController,
    VerificationController
};
use App\Http\Controllers\CattleRaising\{
    BreedController,
    CattleController,
    CattleEventController,
    CollaboratorController,
};
use App\Http\Controllers\CattleRaising\{
    MedicationController
};

use App\Http\Controllers\Lookups\{
    BreedLookup,
    CattleLookup,
    CollaboratorLookup
};

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Export\ExportController;
use App\Http\Controllers\Lookups\MedicationLookup;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'))
    ->name('root');

Route::get('/home', fn() => redirect()->route('dashboard'))
    ->name('home');

Route::get('/welcome', fn() => redirect()->route('dashboard'))
    ->name('welcome');

Route::get('/disabled', fn() => view('auth.disabled'))
    ->name('auth.disabled');

// Inicio de Sesión
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Cierre de Sesión
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//Registro
//Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
//Route::post('register', [RegisterController::class, 'register']);

// Restablecimiento de Contraseña
//Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
//Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

//Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
//Route::post('/password/reset', [ResetPasswordController::class, 'reset']);

// Verificación de Correo Electrónico (si está habilitada)
//Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
//Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
//Route::get('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
//Route::get('/email/{id}/verify', [VerificationController::class, 'sendEmailVerification'])->name('verification.send');


Route::middleware(['auth', 'enabled'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('account', [AccountController::class, 'show'])->name('account');

    Route::get('export', [ExportController::class, 'index'])->name('export.index');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'update', 'destroy']);
        Route::resource('roles', RoleController::class)->except(['show', 'update', 'destroy']);
    });

    Route::resource('cattle', CattleController::class)->only(['index', 'show', 'create', 'edit']);
    Route::resource('breeds', BreedController::class)->only(['index', 'create', 'edit']);
    Route::resource('medications', MedicationController::class)->only(['index', 'create', 'edit']);
    Route::resource('collaborators', CollaboratorController::class)->only(['index', 'create', 'edit']);
    Route::resource('cattle-events', CattleEventController::class)->only(['index', 'create', 'edit']);

    Route::prefix('cattle')->name('cattle.')->group(function () {
        Route::get('{cattle}/weighings', [CattleController::class, 'weighings'])->name('weighings');
        Route::get('{cattle}/milkings', [CattleController::class, 'milkings'])->name('milkings');
    });

    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/users', [ExportController::class, 'users']);
        Route::get('/cattle/{cattle?}/milkings', [ExportController::class, 'milkings'])->name('cattle.milkings');
        Route::get('/cattle/{cattle?}/weighings', [ExportController::class, 'weighings'])->name('cattle.weighings');
    });

    Route::prefix('lookups')->name('lookups.')->group(function () {
        Route::get('breeds/select2', [BreedLookup::class, 'select2'])->name('breeds.select2');
        Route::get('cattle/select2', [CattleLookup::class, 'select2'])->name('cattle.select2');
        Route::get('collaborators/select2', [CollaboratorLookup::class, 'select2'])->name('collaborators.select2');
        Route::get('medications/select2', [MedicationLookup::class, 'select2'])->name('medications.select2');
    });
});

Route::prefix('media')->name('media.')->group(function () {
    Route::get('{media}', [MediaController::class, 'show'])->name('show');
    Route::get('{media}/download', [MediaController::class, 'download'])->name('download');
});
