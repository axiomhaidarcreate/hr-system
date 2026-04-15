<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        $users = \App\Models\User::all(); // To show in roles table

        return view('settings.index', compact('settings', 'users'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);
        
        foreach ($data as $key => $value) {
            \App\Models\Setting::set($key, $value);
        }

        return back()->with('success', 'تم حفظ الإعدادات بنجاح.');
    }

    public function updateRole(Request $request, \App\Models\User $user)
    {
        $user->role = $request->input('role', 'employee');
        $user->save();

        return back()->with('success', 'تم تحديث صلاحية المستخدم بنجاح.');
    }
}
