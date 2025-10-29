<?php

use App\Http\Controllers\AuthController;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\UserSubscribe;
use \App\Models\User;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
Route::post('/verify-password', [AuthController::class, 'verifyPassword'])->name('verify-password');

Route::post('/apply-promo-code', function (Request $request) {
    $promoCode = PromoCode::where('code', $request->code)->first();

    if ($promoCode) {
        if ($promoCode->expiry_date < now()) {
            return response()->json(['error' => 'البرومو كود منتهي'], 400);
        }
        if ($promoCode->start_date > now()) {
            return response()->json(['error' => 'البرومو كود غير مفعل بعد'], 400);
        }
        return response()->json(['discount' => $promoCode->discount_percentage]);
    } else {
        return response()->json(['error' => 'البرومو كود غير صحيح'], 400);
    }
})->name('apply-promo-code');
Route::post('/isSubscribe', function () {
    $user = \App\Models\User::find(request()->id);
});


Route::post('/changeCheckboxToday', function (Request $request) {
    $userId = $request->input('user_id');
    $todayMeals = $request->input('today_meals');
    $userSubscribe = User::where('id', $userId)->first();
    if ($todayMeals !== null) {
        $userSubscribe->today = $todayMeals;
    }
    $userSubscribe->save();
    return response()->json(['success' => 'Today meals updated successfully']);
})->name('checkbox-today');

Route::post('/changeCheckboxTomorrow', function (Request $request) {
    $userId = $request->input('user_id');
    $tomorrowMeals = $request->input('tomorrow_meals');
    $userSubscribe = User::where('id', $userId)->first();
    if ($tomorrowMeals !== null) {
        $userSubscribe->tommorow = $tomorrowMeals;
    }
    $userSubscribe->save();
    return response()->json(['success' => 'Tomorrow meals updated successfully']);
})->name('checkbox-tomorrow');
