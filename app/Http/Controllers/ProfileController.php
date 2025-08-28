<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // عرض صفحة البروفايل
    public function show()
    {
        return view('profile');
    }

    // عرض صفحة تعديل البروفايل
    public function edit()
    {
        $user = Auth::user(); // بيانات المستخدم الحالي
        return view('profile.edit', compact('user'));
    }

    // تحديث البيانات
    public function update(Request $request)
    {
        $user = Auth::user();

        // التحقق من صحة البيانات
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        // تحديث الحقول المسموح بها فقط
        $user->update($request->only(['name', 'email']));

return redirect()->route('profile.show')->with('success', 'تم تحديث البيانات!');
    }
}
