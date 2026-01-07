<?php


use Illuminate\Support\Facades\Route;
use Modules\Core\app\Http\Controllers\CityController;
use Modules\Core\app\Http\Controllers\CountryController;
use Modules\Core\app\Http\Controllers\NotificationController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

Route::get('countries', [CountryController::class, 'index']);
Route::get('cities', [CityController::class, 'index']);
Route::post('similarity', [\Modules\Core\app\Http\Controllers\TextSimilarityController::class, 'findSimilarity']);

Route::post('send-push-notification/{user}', [NotificationController::class, 'sendPushNotification']);

Route::middleware(['auth:api', 'is_blocked'])->group(function () {
    Route::get('my-notifications', [NotificationController::class, 'myNotifications']);
});
