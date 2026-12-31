<?php

use App\Http\Controllers\Accounts\AccountHistoryPopController;
use App\Http\Controllers\Blacklists\BlacklistsController;
use App\Http\Controllers\Blacklists\BlacklistsDeleteController;
use App\Http\Controllers\Blacklists\BlacklistsFinderController;
use App\Http\Controllers\Blacklists\BlacklistsPbxDeleteController;
use App\Http\Controllers\Blacklists\BlacklistsPbxFinderController;
use App\Http\Controllers\BucketsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Employees\EmployeesController;
use App\Http\Controllers\Employees\EmployeesFindController;
use App\Http\Controllers\Employees\EmployeeUserSetRelationController;
use App\Http\Controllers\Employees\EmployeeUserUnsetRelationController;
use App\Http\Controllers\Employees\EmployeeUserRelationModalController;
use App\Http\Controllers\FinderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QualifyServicesController;
use App\Http\Controllers\Roles\RolesController;
use App\Http\Controllers\LaunchSoporteOcaController;
use App\Http\Controllers\Utils\ResultCodesQueryController;
use Illuminate\Support\Facades\Route;







Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/{bucket?}', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/soporteoca/lanzar', LaunchSoporteOcaController::class)->name('soporteoca.launch');

});    


Route::middleware(['auth'])->group(function () {

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::post('/accounts/{bucket}/{id}/pop', AccountHistoryPopController::class);

    Route::resource('/buckets', BucketsController::class);
    Route::post('/buckets/list',[BucketsController::class,'list']);
    Route::post('/buckets/list/metrics',[BucketsController::class,'listmetrics']);
    Route::post('/buckets/verify', [BucketsController::class, 'verifydatabase']);
    
    Route::resource('/roles', RolesController::class);
    

    Route::get('/employees', [EmployeesController::class,'index'])->name('employees.index')->middleware('permission:employees.view');
    Route::post('/employees', [EmployeesController::class,'index'])->name('employees.search')->middleware('permission:employees.view');
    Route::get('/employees/create', [EmployeesController::class,'create'])->name('employees.create')->middleware('permission:employees.create');
    Route::get('/employees/{user}/edit', [EmployeesController::class,'edit'])->name('employees.edit')->middleware('permission:employees.edit');
    Route::delete('/employees/{user}', [EmployeesController::class,'destroy'])->name('employees.destroy')->middleware('permission:employees.delete');
    Route::put('/employees/{user}', [EmployeesController::class,'update'])->name('employees.update')->middleware('permission:employees.edit');
    Route::post('/employees/store', [EmployeesController::class,'store'])->name('employees.store')->middleware('permission:employees.create');
    Route::get('/employees/{employee}/employee-user-relation-modal', EmployeeUserRelationModalController::class);
    Route::post('/employees/{employee}/set-relation', EmployeeUserSetRelationController::class);
    Route::post('/employees/{employee}/unset-relation', EmployeeUserUnsetRelationController::class);


    Route::get('/finder',[FinderController::class,'index'])->name('finder');
    Route::post('/finder/find',[FinderController::class,'find'])->name('finder.find');

    Route::get('/qualifyservices',[QualifyServicesController::class,'index'])->name('qualifyservices');
    Route::post('/qualifyservices/qualify',[QualifyServicesController::class,'qualify'])->name('qualifyservices.qualify');

    Route::resource('/asesors', BucketsController::class);
    Route::resource('/blacklist', BlacklistsController::class);

    Route::get('/blacklist/{id}/pbxfinder',BlacklistsPbxFinderController::class);
    Route::post('/blacklist/{id}/pbxdelete',BlacklistsPbxDeleteController::class);

    require __DIR__.'/telephony_servers.php';

});

Route::middleware(['auth','bucket.connection'])->group(function () {
    Route::get('/resultcodes/{bucket}/{ca}', ResultCodesQueryController::class);
    Route::post('/blacklist/{bucket}/finder',BlacklistsFinderController::class);
    Route::post('/blacklist/{bucket}/delete',BlacklistsDeleteController::class);
    require __DIR__.'/accounts.php';    
});
    
require __DIR__.'/auth.php';
