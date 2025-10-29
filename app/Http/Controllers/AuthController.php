<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class AuthController extends Controller
{
    public function login()
    {
        request()->validate([
            'phone' => 'required|string',
            'password' => 'required|string'
        ]);

        $user = User::where('phone', request('phone'))->first();

        if (!$user || !Hash::check(request('password'), $user->password)) {
            return redirect()->back()->withErrors('رقم الهاتف أو كلمة المرور غير متطابقين');
        }

        auth()->login($user);
        return redirect()->route('profile')->with('success', 'تم تسجيل الدخول بنجاح');
    }
    public function signup()
    {
        request()->validate([
            'name' => 'required|string',
            'phone' => 'required|string|unique:users,phone',
            'address' => 'required|string',
            'password' => 'required|string'
        ]);

        $user = User::create([
            'name' => request()->name,
            'phone' => request()->phone,
            'address' => request()->address,
            'password' => Hash::make(request()->password),
            'status' => 'active',
        ]);
        auth()->login($user);
        return redirect()->route('subscribe')->with('success', 'تم إنشاء الحساب بنجاح');

    }
    public function logout()
    {
        auth()->logout();
        return redirect()->route('index')->with('success', 'تم تسجيل الخروج بنجاح');
    }
    public function forgotPassword()
    {
        request()->validate([
            'phone' => 'required|string'
        ]);
        
        $phone = request()->phone;
        if (strpos($phone, '+') !== 0) {
            $phone = '+' . $phone;
        }
        $user = User::where('phone', $phone)->first();
        if (!$user) {
            return response()->json(['error' => 'رقم الهاتف غير موجود'], 400);
        }

        $otp = rand(100000, 999999);
        $params=array(
            'token' => 'xw7k7myjmc2pnqp7',
            'to' => $user->phone,
            'body' => 'رقم التأكيد لاسترجاع حسابك هو ' . $otp
            );
            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => "https://api.ultramsg.com/instance100940/messages/chat",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_SSL_VERIFYHOST => 0,
              CURLOPT_SSL_VERIFYPEER => 0,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS => http_build_query($params),
              CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded"
              ),
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);

        $user->update([
            'otp' => $otp,
            'reset_token' => Str::random(10),
        ]);


        return response()->json(['success' => 'تم إرسال الرمز بنجاح']);

    }
    public function resetPassword()
    {
        request()->validate([
            'password' => 'required|string'
        ]);

        $user = User::where('reset_token', request('reset_token'))->first();
        if (!$user) {
            return redirect()->back()->withErrors('رمز الإعادة غير موجود');
        }
        if (request('otp') != $user->otp) {
            return redirect()->back()->withErrors('الرمز غير متطابق');
        }
        $user->update([
            'password' => Hash::make(request('password'))
        ]);
        $user->update([
            'reset_token' => null,
            'otp' => null
        ]);
        return redirect()->route('index')->with('success', 'تم إعادة تعين كلمة المرور بنجاح');
    }
    public function verifyPassword()
    {
        request()->validate([
            'phone' => 'required|string',
            'otp' => 'required|string'
        ]);

        $user = User::where('phone', request()->phone)->first();
        if (!$user) {
            return response()->json(['error' => 'رقم الهاتف غير موجود'], 400);
        }
        if (request()->otp != $user->otp) {
            return response()->json(['error' => 'الرمز غير متطابق'], 400);
        }
        $user->update([
            'otp' => null
        ]);
        $token = $user->reset_token;
        return response()->json(['success' => 'تم التحقق بنجاح', 'token' => $token]);
    }
}
