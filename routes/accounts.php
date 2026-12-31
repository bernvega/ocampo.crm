<?php

use App\Http\Controllers\Accounts\AccountAgreementsDataController;
use App\Http\Controllers\Accounts\AccountCommentsDataController;
use App\Http\Controllers\Accounts\AccountDemographicsDataController;
use App\Http\Controllers\Accounts\AccountFinancialDataController;
use App\Http\Controllers\Accounts\AccountGeneralDataController;
use App\Http\Controllers\Accounts\AccountMainDataController;
use App\Http\Controllers\Accounts\AccountPaymentsDataController;
use App\Http\Controllers\Accounts\AccountStoreCommentsModalController;
use App\Http\Controllers\Accounts\AccountStoreEmailModalController;
use App\Http\Controllers\Accounts\AccountStoreTelephoneModalController;
use App\Http\Controllers\Accounts\AddCommentModalController;
use App\Http\Controllers\Accounts\AddEmailModalController;
use App\Http\Controllers\Accounts\AddTelephoneModalController;







Route::get('/accounts/{bucket}/{id}', AccountMainDataController::class);
Route::get('/accounts/{bucket}/{id}/main', AccountMainDataController::class);
Route::get('/accounts/{bucket}/{id}/financial', AccountFinancialDataController::class);
Route::get('/accounts/{bucket}/{id}/general', AccountGeneralDataController::class);
Route::get('/accounts/{bucket}/{id}/comments', AccountCommentsDataController::class);
Route::get('/accounts/{bucket}/{id}/payments', AccountPaymentsDataController::class);
Route::get('/accounts/{bucket}/{id}/demographics', AccountDemographicsDataController::class);
Route::get('/accounts/{bucket}/{id}/agreements', AccountAgreementsDataController::class);
Route::get('/accounts/{bucket}/{id}/add-comment-modal', AddCommentModalController::class);
Route::get('/accounts/{bucket}/{id}/add-telephone-modal', AddTelephoneModalController::class);
Route::get('/accounts/{bucket}/{id}/add-email-modal', AddEmailModalController::class);
Route::post('/accounts/{bucket}/{id}/store-comment', AccountStoreCommentsModalController::class);
Route::post('/accounts/{bucket}/{id}/store-telephone', AccountStoreTelephoneModalController::class);
Route::post('/accounts/{bucket}/{id}/store-email', AccountStoreEmailModalController::class);
