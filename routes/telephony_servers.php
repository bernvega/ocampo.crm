<?php

use App\Http\Controllers\TelephonyServers\DestroyTelephonyServersController;
use App\Http\Controllers\TelephonyServers\ModifyTelephonyServersController;
use App\Http\Controllers\TelephonyServers\RegisterTelephonyServersController;
use App\Http\Controllers\TelephonyServers\StoreTelephonyServersController;
use App\Http\Controllers\TelephonyServers\TelephonyServersController;
use App\Http\Controllers\TelephonyServers\TestTelephonyServersController;
use App\Http\Controllers\TelephonyServers\UpdateTelephonyServersController;







Route::get('/telephony-servers', TelephonyServersController::class)->name('telephony-servers');
Route::get('/telephony-servers/create', RegisterTelephonyServersController::class)->name('telephony-servers.create');
Route::put('/telephony-servers/{id}', UpdateTelephonyServersController::class)->name('telephony-servers.update');
Route::get('/telephony-servers/{id}/edit', ModifyTelephonyServersController::class)->name('telephony-servers.modify');
Route::post('/telephony-servers/store', StoreTelephonyServersController::class)->name('telephony-servers.store');
Route::delete('/telephony-servers/{id}', DestroyTelephonyServersController::class)->name('telephony-servers.destroy');
Route::post('/telephony-servers/test', TestTelephonyServersController::class)->name('telephony-servers.test');
