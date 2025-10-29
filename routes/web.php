<?php

use App\Http\Controllers\AllController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Models\Contact;
use App\Models\User;
use App\Models\UserSubscribe;
use Illuminate\Support\Facades\Hash;
use MyFatoorah\Library\MyFatoorah;
use MyFatoorah\Library\API\Payment\MyFatoorahPayment;
use App\Http\Controllers\MyFatoorahController;
use App\Models\OrderMeal;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



//Auth
Route::get('/', function () {
    return view('index');
})->name('index');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::view('/signup', 'auth.signup')->name('signup');
    Route::post('/signup', [AuthController::class, 'signup'])->name('signup');


    Route::view('/forgot-password', 'auth.forgot-password')->name('forgot-password');
    Route::view('/reset-password/{id}', 'auth.reset-password')->name('reset-password');
    Route::post('/reset-password/post', function () {
        request()->validate([
            'password' => 'required|string',
            'token' => 'required|string'
        ]);
        $user = User::where('reset_token', request()->token)->first();

        if (!$user) {
            return redirect()->back()->withErrors('الرمز غير متطابق');
        }
        $user->password = Hash::make(request()->password);
        $user->reset_token = null;
        $user->save();
        return redirect()->route('login')->with('success', 'تم اعادة تعين كلمة المرور بنجاح');
    })->name('reset-password.post');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
});
    Route::post('/contact', [AllController::class, 'contact'])->name('contact');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::view('/packages', 'packages')->name('packages');

    Route::view('/about', 'about')->name('about');


    Route::view('/contact', 'contact')->name('contact');
    
    // AI Chat Route
    Route::post('/chat', [ChatController::class, 'chat'])->name('chat');

Route::middleware('auth')->group(function () {
    Route::view('/address', 'address')->name('address');
    Route::post('/address/update', function() {
        request()->validate([
            'address' => 'required|string'
        ]);
        auth()->user()->address = request()->address;
        auth()->user()->save();
        return redirect()->back()->with('success', 'تم تحديث العنوان بنجاح');
    })->name('address.update');
    Route::post('/profile/update', [AllController::class, 'updateProfile'])->name('profile.update');
    Route::view('/subscribe/{id?}', 'auth.subscribe')->name('subscribe');
    Route::post('/subscribe', function () {
        request()->validate([
            'plan_id' => 'required|exists:plans,id',
            'subscription_time' => 'required|string',
            'meals_count' => 'required|string',
            'weight' => 'required|string',
            'delivery_way' => 'required|string',
            'carb_weight' => 'required|string',
            'protein_weight' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $plan = App\Models\Plan::find(request()->plan_id);
        $planSettings = App\Models\PlanSetting::all();




        $userAddress =  (array) json_decode(auth()->user()->address);
$areasSetting = json_decode(App\Models\Setting::first()->mapLayers[0]['shape'], true);

$deliveryPrice = 0;

if (!function_exists('pointInPolygon')) {
    function pointInPolygon($point, $polygon) {
        $x = $point['lat'];
        $y = $point['lng'];
        $inside = false;
        $verticesCount = count($polygon);
        $j = $verticesCount - 1;

        for ($i = 0; $i < $verticesCount; $j = $i++) {
            $xi = $polygon[$i]['lat'];
            $yi = $polygon[$i]['lng'];
            $xj = $polygon[$j]['lat'];
            $yj = $polygon[$j]['lng'];

            $intersect = (($yi > $y) != ($yj > $y)) &&
                ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
            if ($intersect) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}

foreach ($areasSetting as $area) {
    if ($area['type'] === 'polygon' && pointInPolygon($userAddress, $area['paths'])) {
        $deliveryPrice = $area['price'];
        break;
    }
}





        $durationPrice = 0;
        $mealsPrice = 0;
        $subDays = 0;

        foreach ($planSettings as $planSetting) {
            foreach ($planSetting->subscription_time as $timeOption) {
                if ($timeOption['name'] == request()->subscription_time) {
                    $durationPrice = $timeOption['price'];
                    $subDays = $timeOption['time'];
                }
            }
            foreach ($planSetting->meals_count as $mealOption) {

                if ($mealOption['name'] == request()->meals_count) {
                    $mealsPrice = $mealOption['price'];
                    $mealsCountNumber = $mealOption['count'];
                }
            }
            foreach ($planSetting->protein_weight as $mealOption) {
                if ($mealOption['name'] == request()->protein_weight) {
                    $mealsPrice = $mealOption['price'];
                }
            }
            foreach ($planSetting->carb_weight as $mealOption) {
                if ($mealOption['name'] == request()->carb_weight) {
                    $mealsPrice = $mealOption['price'];
                }
            }

        }

        if ($subDays === 0) {
            abort(400, 'Invalid subscription time selected.');
        }

        $totalPrice = $plan->price + $durationPrice + $mealsPrice + $deliveryPrice;

        $userSubscription = UserSubscribe::where('user_id', auth()->user()->id)->first();

        if ($userSubscription) {
            $userSubscription->update([
                'plan_id' => request()->plan_id,
                'subscription_time' => request()->subscription_time,
                'meals_count' => request()->meals_count,
                'meals_count_number' => $mealsCountNumber,
                'weight' => request()->weight,
                'notes' => request()->notes,
                'total_price' => $totalPrice,
                'delivery_way' => request()->delivery_way,
                'carb_weight' => request()->carb_weight,
                'protein_weight' => request()->protein_weight,
                'sub_days' => $subDays,
            ]);
            $message = 'تم تحديث الاشتراك بنجاح';
        } else {
            UserSubscribe::create([
                'user_id' => auth()->user()->id,
                'plan_id' => request()->plan_id,
                'subscription_time' => request()->subscription_time,
                'meals_count' => request()->meals_count,
                'meals_count_number' => $mealsCountNumber,
                'weight' => request()->weight,
                'delivery_way' => request()->delivery_way,
                'notes' => request()->notes,
                'sub_days' => $subDays,
                'carb_weight' => request()->carb_weight,
                'protein_weight' => request()->protein_weight,
                'total_price' => $totalPrice,
            ]);
            $message = 'تم الاشتراك بنجاح';
        }

        return redirect()->route('profile')->with('success', $message);
    })->name('subscribe.post');
    Route::post('/profile/update-picture', [AllController::class, 'updateProfilePicture'])->name('profile.update-picture');

    Route::view('/checkout', 'checkout')->name('checkout');

    Route::view('/success', 'success')->name('success');

    Route::view('/profile', 'my-profile')->name('profile');

    Route::view('/meals', 'meals')->name('meals');

    Route::view('/checkout', 'check-out')->name('checkout');

    Route::post('/checkout/post', [MyFatoorahController::class, 'checkout'])->name('checkout.post');
    Route::get('/callback', [MyFatoorahController::class, 'callback'])->name('myfatoorah.callback');
});


Route::view('/privacy', 'privacy');

Route::view('/reset-password', 'auth.reset-password')->name('reset-password');

Route::post('/order', function () {
    // Get user's subscription
    $userSubscribe = UserSubscribe::where('user_id', auth()->user()->id)->first();
    
    // Check if user has an active subscription
    if (!$userSubscribe) {
        return redirect()->back()->withErrors('عذراً، ليس لديك اشتراك نشط. يرجى الاشتراك أولاً.');
    }
    
    // Get the maximum meals allowed per day from subscription
    $maxMealsPerDay = $userSubscribe->meals_count_number;
    
    // Count how many meals the user has ordered today
    $todayOrdersCount = OrderMeal::where('user_id', auth()->user()->id)
        ->whereDate('created_at', today())
        ->count();
    
    // Check if user has exceeded their daily limit
    if ($todayOrdersCount >= $maxMealsPerDay) {
        return redirect()->back()->withErrors('عذراً، لقد وصلت إلى الحد الأقصى للوجبات اليومية (' . $maxMealsPerDay . ' وجبات). لا يمكنك طلب المزيد اليوم.');
    }
    
    // Create the order
    $order = new OrderMeal();
    $order->user_id = auth()->user()->id;
    $order->meal_id = request()->meal_id;
    $order->notes = request()->notes;
    $order->save();

    return redirect()->back()->with('success', 'تم طلب الوجبة بنجاح (' . ($todayOrdersCount + 1) . '/' . $maxMealsPerDay . ' وجبات اليوم)');
})->name('order');

// routes/web.php
Route::delete('/delete-account', function (){
     $user = Auth::user();

        // Optional: logout user before deleting the account
        Auth::logout();

        // Delete the user account
        $user->delete();

        // Redirect to home or login page with a success message
        return redirect('/')->with('status', 'تم حذف الحساب بنجاح');
})->name('delete_account');


