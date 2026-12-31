<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\EmployeeUserRelationModalController;
use App\Http\Controllers\UserEmployeeRelationModalController;
use App\Http\Controllers\UserEmployeeSetRelationController;
use App\Http\Controllers\UserEmployeeUnsetRelationController;
use App\Http\Controllers\Users\UserBucketRelationModalController;
use App\Http\Controllers\Users\UserBucketSearchController;
use App\Http\Controllers\Users\UserBucketSetRelationController;
use App\Http\Controllers\Users\UserPerformanceController;
use App\Http\Controllers\Users\UsersController;
use App\Http\Controllers\Users\UserSummaryController;
use Illuminate\Support\Facades\Route;








Route::middleware('guest')->group(function () {

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::get('/users', [UsersController::class,'index'])->name('users.index')->middleware('permission:users.view');
Route::post('/users', [UsersController::class,'index'])->name('users.search')->middleware('permission:users.view');
Route::get('/users/create', [UsersController::class,'create'])->name('users.create')->middleware('permission:users.create');
Route::get('/users/{user}/edit', [UsersController::class,'edit'])->name('users.edit')->middleware('permission:users.edit');
Route::delete('/users/{user}', [UsersController::class,'destroy'])->name('users.destroy')->middleware('permission:users.delete');
Route::put('/users/{user}', [UsersController::class,'update'])->name('users.update')->middleware('permission:users.edit');
Route::post('/users/store', [UsersController::class,'store'])->name('users.store')->middleware('permission:users.create');
Route::post('/users/{user}/unset-relation', UserEmployeeUnsetRelationController::class);
Route::post('/users/{user}/set-relation', UserEmployeeSetRelationController::class);
Route::get('/users/{user}/user-employee-relation-modal', UserEmployeeRelationModalController::class);

Route::middleware('auth')->group(function () {

    Route::get('/users/{id}/buckets', [UsersController::class,'buckets'])->name('users.buckets');
    Route::post('/users/{bucket}/user-bucket-search', UserBucketSearchController::class);
    Route::post('/users/{bucket}/{user}/set-relation', UserBucketSetRelationController::class);
    Route::get('/users/{user}/performance', [UserPerformanceController::class, 'index'])->name('users.performance');
    Route::get('/users/{user}/summary', UserSummaryController::class)->name('users.dailysummary');
    Route::get('/users/{bucket}/{user}/user-bucket-relation-modal', UserBucketRelationModalController::class);


    //Route::resource('/users', UsersController::class);
    

    Route::post('/users/{id}/authorize', [UsersController::class, 'authorize']);

    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
