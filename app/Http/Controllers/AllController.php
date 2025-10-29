<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AllController extends Controller
{
    public function contact(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);
        Contact::create($request->all());
        return redirect()->back()->with('success', 'تم إرسال الرسالة بنجاح');
    }
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'password' => 'nullable|string',
        ]); 
        $user = Auth::user();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return redirect()->back()->with('success', 'تم تحديث البيانات بنجاح');
    }
    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image',
        ]);
        $profile_image = $request->file('profile_image')->store('', 'public');
        $user = Auth::user();
        $user->profile_image = $profile_image;
        $user->save();
        return redirect()->back()->with('success', 'تم تحديث الصورة بنجاح');
    }
}
