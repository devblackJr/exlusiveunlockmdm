<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\ApiSesionController;
use App\Http\Controllers\Api\VerificarPagoController;
use App\Http\Controllers\Api\DeviceApiController;
use App\Http\Middleware\AdaptLegacyClient;
use App\Http\Middleware\DecryptApiPayload;
use Illuminate\Support\Facades\Route;


 
/*
|--------------------------------------------------------------------------
| API de licencias (cliente C#)  ->  /api/...
|--------------------------------------------------------------------------
*/
Route::middleware([DecryptApiPayload::class, AdaptLegacyClient::class])
    ->group(function () {
        Route::post('login',          [ApiSesionController::class, 'Login_check']);
        Route::post('check-login',    [ApiSesionController::class, 'Update_last']); // temporal, falta método real
        Route::post('datetime',       [ApiSesionController::class, 'GetserverTime']);
        Route::post('register',       [ApiSesionController::class, 'AccondId00']);
        Route::post('send-otp',       [ApiSesionController::class, 'Send_Ver']);
        Route::post('reset-password', [ApiSesionController::class, 'Reset_Password']);
        Route::post('reset-hwid',     [ApiSesionController::class, 'changeHwid']);
        Route::post('update-last',    [ApiSesionController::class, 'Update_last']);
        Route::post('banned',         [ApiSesionController::class, 'sendBanned']);
        Route::post('add-job',        [ApiSesionController::class, 'Send_job']);
    });

/*
|--------------------------------------------------------------------------
| API del agente Android (MyMDMApi.kt)  ->  /api/v1/device/...
|--------------------------------------------------------------------------
*/
 Route::prefix('device')->group(function () {
    Route::post('enroll', [DeviceApiController::class, 'enroll']);

    Route::middleware('device.auth')->group(function () {
        Route::post('heartbeat', [DeviceApiController::class, 'heartbeat']);
        Route::post('command/status', [DeviceApiController::class, 'commandStatus']);
        Route::post('reset/status', [DeviceApiController::class, 'resetStatus']);
        Route::get('policy', [DeviceApiController::class, 'policy']);
        Route::post('policy/status', [DeviceApiController::class, 'policyStatus']);
        Route::get('agent/update', [DeviceApiController::class, 'agentUpdate']);
        Route::get('library/{sha256}', [DeviceApiController::class, 'library'])
            ->where('sha256', '[a-fA-F0-9]{64}');
    });
});