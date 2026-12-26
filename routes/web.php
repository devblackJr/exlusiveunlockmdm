<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AgentReleaseController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AppController;
use App\Http\Controllers\Admin\ConfigurationController;
use App\Http\Controllers\Admin\CustomPermissionController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\MembershipController as AdminMembershipController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\UpdateConfigController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LicensedExampleController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DevicesHistory;
use App\Http\Controllers\User\EnrollmentController;
use App\Http\Controllers\User\HistoryController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\UserDashboarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

/*
 * Pantallas del motor CRUD. config/gentelella.php las pone detrás del grupo
 * de middleware "admin"; cada controlador añade su permiso.
 */
Route::gentelella('admin/announcements', AnnouncementController::class, ['except' => ['show', 'reorder', 'saveReorder']]);
Route::gentelella('admin/apps', AppController::class, ['except' => ['show', 'reorder', 'saveReorder']]);

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('dashboard/log-chart', [AdminController::class, 'getLogChartData'])->middleware('can:logs.view')->name('dashboard.log.chart');
    Route::get('dashboard/registration-chart', [AdminController::class, 'getRegistrationChartData'])->middleware('can:admin.access')->name('dashboard.registration.chart');

    // Herramientas y configuración de actualizaciones
    Route::middleware('can:admin.access')->group(function () {
        Route::get('tools', [ToolController::class, 'index'])->name('tools.index');
        Route::post('tools', [ToolController::class, 'store'])->name('tools.store');
        Route::delete('tools/{tool}', [ToolController::class, 'destroy'])->name('tools.destroy');

        Route::get('update', [UpdateConfigController::class, 'edit'])->name('update.edit');
        Route::post('update', [UpdateConfigController::class, 'update'])->name('update.save');
    });

       Route::middleware('can:users.manage')->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('users');
        Route::post('users/{user}/impersonate', [ImpersonationController::class, 'start'])->name('users.impersonate');
        Route::post('users/{user}/invite', [UserController::class, 'resendInvite'])->name('users.invite');
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::post('users/{id}/restore', [UserController::class, 'restoreUser'])->name('users.restore-user');
        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{id}/destroy', [UserController::class, 'destroy'])->name('users.destroy');
    });


    Route::middleware(['licensing', 'can:membership.manage'])->group(function () {
        Route::get('membership', [AdminMembershipController::class, 'index'])->name('membership');
        Route::post('membership/{user}/repeat', [AdminMembershipController::class, 'repeat'])->name('membership.repeat');
    });

    Route::get('activity', [ActivityController::class, 'index'])->middleware('can:activity.view')->name('activity');

    Route::middleware('can:devices.manage')->controller(DeviceController::class)->group(function () {
        Route::get('devices', 'index')->name('devices.index');
        Route::put('devices/{device}/name', 'rename')->name('devices.rename');
        Route::put('devices/{device}/configuration', 'configuration')->name('devices.configuration');
        Route::post('devices/{device}/command', 'command')->name('devices.command');
        Route::post('devices/{device}/reset', 'reset')->middleware('password.confirm')->name('devices.reset');
        Route::post('devices/{device}/reset/cancel', 'cancelReset')->name('devices.reset.cancel');
        Route::post('devices/{device}/revoke', 'revoke')->name('devices.revoke');
        Route::delete('devices/{device}', 'destroy')->name('devices.destroy');
    });

    Route::middleware('can:agent-releases.manage')->controller(AgentReleaseController::class)->group(function () {
        Route::get('agent-releases', 'index')->name('agent-releases.index');
        Route::get('agent-releases/source', 'source')->name('agent-releases.source');
        Route::post('agent-releases', 'store')->name('agent-releases.store');
        Route::post('agent-releases/use-default', 'useDefault')->name('agent-releases.use-default');
        Route::get('agent-releases/{release}/download', 'download')->name('agent-releases.download');
        Route::post('agent-releases/{release}/activate', 'activate')->name('agent-releases.activate');
        Route::delete('agent-releases/{release}', 'destroy')->name('agent-releases.destroy');
    });

    Route::middleware('can:configurations.manage')->controller(ConfigurationController::class)->group(function () {
        Route::get('configurations', 'index')->name('configurations.index');
        Route::post('configurations', 'store')->name('configurations.store');
        Route::put('configurations/{configuration}', 'update')->name('configurations.update');
        Route::post('configurations/{configuration}/regenerate', 'regenerate')->name('configurations.regenerate');
        Route::delete('configurations/{configuration}', 'destroy')->name('configurations.destroy');
    });

    Route::middleware('can:roles.manage')->group(function () {
        // Permisos
        Route::controller(PermissionController::class)->group(function () {
            Route::get('permissions', 'index')->name('permissions');
            Route::get('permissions/compare', 'compare')->name('permissions.compare');
            Route::get('permissions/review', 'review')->name('permissions.review');
            Route::post('permissions/review', 'reviewed')->name('permissions.reviewed');
            Route::get('permissions/export', 'export')->name('permissions.export');
        });

        Route::controller(CustomPermissionController::class)->group(function () {
            Route::get('permissions/custom', 'index')->name('permissions.custom');
            Route::post('permissions/custom', 'store')->name('permissions.custom.store');
            Route::delete('permissions/custom/{customPermission}', 'destroy')->name('permissions.custom.destroy');
        });
Route::middleware('can:admin.access')->controller(\App\Http\Controllers\Admin\AppController::class)->group(function () {
    Route::get('apps', 'index')->name('apps.index');
    Route::post('apps', 'store')->name('apps.store');
    Route::delete('apps/{asset}', 'destroy')->name('apps.destroy');
});
        // Roles
        Route::controller(RoleController::class)->group(function () {
            Route::get('roles', 'index')->name('roles.index');
            Route::get('roles/create', 'create')->name('roles.create');
            Route::post('roles', 'store')->name('roles.store');
            Route::get('roles/{role}/edit', 'edit')->name('roles.edit');
            Route::put('roles/{role}', 'update')->name('roles.update');
            Route::delete('roles/{role}', 'destroy')->name('roles.destroy');
            Route::post('roles/{role}/duplicate', 'duplicate')->name('roles.duplicate');
            Route::post('roles/{role}/members', 'addMembers')->name('roles.members.store');
            Route::delete('roles/{role}/members/{user}', 'removeMember')->name('roles.members.destroy');
        });
    });
});

Route::get('member/example', LicensedExampleController::class)
    ->middleware(['auth', 'can:members.view', 'protection:'.config('protection.membership.product_module_number').',protection.membership.failed'])
    ->name('member.example');

// Rutas de usuario
Route::prefix('user')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('dashboard', [UserDashboarController::class, 'dashboard_home'])->name('user.dashboard');
    Route::get('history', [HistoryController::class, 'index'])->name('user.history');
    Route::get('last-login', [LoginController::class, 'fetch_login_data'])->name('user.lastlogin');

    // Enrolamiento
    Route::controller(EnrollmentController::class)->prefix('enrollment')->group(function () {
        Route::get('/', 'page')->name('user.enrollment');
        Route::post('/', 'store')->middleware('throttle:10,1')->name('user.enrollment.store'); // cobra créditos
        Route::get('list', 'index')->name('user.enrollment.list'); // antes de {enrollment}
        Route::get('{enrollment}', 'show')->name('user.enrollment.show');
    });

    // Dispositivos
    Route::controller(DevicesHistory::class)->prefix('devices')->group(function () {
        Route::get('/', 'page')->name('user.devices');
        Route::get('list', 'index')->name('user.devices.list'); // antes de {device}
        Route::get('full', 'devices')->name('user.devices.full');

        // Grupos (solo admin: comprobar en el controlador)
        Route::get('groups', 'groups')->name('user.devices.groups');
        Route::post('groups', 'createGroup')->name('user.devices.groups.store');
        Route::put('groups/{group}', 'updateGroup')->name('user.devices.groups.update');
        Route::delete('groups/{group}', 'deleteGroup')->name('user.devices.groups.destroy');

        // Un dispositivo
        Route::prefix('{device}')->group(function () {
            Route::get('/', 'show')->name('user.devices.show');
            Route::get('detail', 'device')->name('user.devices.detail');
            Route::post('action/{action}', 'action')->name('user.devices.action');
            Route::put('identity', 'updateDeviceIdentity')->name('user.devices.identity');
            Route::put('policy', 'updateDevice')->name('user.devices.policy');
            Route::post('command', 'command')->name('user.devices.command');
            Route::post('configuration', 'assignConfiguration')->name('user.devices.configuration.assign');
            Route::delete('configuration', 'detachConfiguration')->name('user.devices.configuration.detach');
        });
    });

    // Perfil
    Route::controller(ProfileController::class)->prefix('profile')->group(function () {
        Route::get('/', 'show')->name('user.profile');
        Route::put('/', 'update')->name('user.profile.update');
        Route::put('password', 'password')->middleware('throttle:5,1')->name('user.profile.password');
        Route::put('api', 'api')->name('user.profile.api');
        Route::post('api/regenerate', 'regenerateApiKey')->middleware('throttle:3,1')->name('user.profile.api.regenerate');
    });
});

// Cuenta del usuario con sesión iniciada
Route::middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('profile', 'edit')->name('profile.edit');
    Route::patch('profile', 'update')->name('profile.update');
    Route::delete('profile', 'destroy')->name('profile.destroy');
});

Route::name('protection.')->middleware(['auth', 'licensing'])->controller(MembershipController::class)->group(function () {
    Route::get('membership', 'index')->name('membership');
    Route::get('membership/access-denied', 'failed')->name('membership.failed');
    Route::post('membership/check', 'check')->middleware('throttle:6,1')->name('membership.check');
    Route::get('membership/clear-cache', 'clearValidationCache')->name('membership.clear_validation_cache');
});

require __DIR__.'/auth.php';