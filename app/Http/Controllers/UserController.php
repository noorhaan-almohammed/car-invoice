<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // عرض جميع المستخدمين
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())->latest()->get();
        return view('users.index', compact('users'));
    }


    // صفحة إنشاء مستخدم جديد
    public function create()
    {
        return view('users.create');
    }

    // حفظ المستخدم الجديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'accountant',
            'inable' => true,
        ]);

        return redirect()->route('users.index')->with('success', 'تم إنشاء حساب المحاسب بنجاح.');
    }

    // صفحة تعديل المستخدم
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // تحديث بيانات المستخدم
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$user->id}",
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,accountant', // validation للحقل role
        ]);

        $data = $request->only(['name', 'email', 'role']); // إضافة 'role'

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    }

    public function toggleStatus(User $user)
    {
        $user->inable = !$user->inable;
        $user->save();

        return response()->json([
            'success' => true,
            'inable' => $user->inable,
        ]);
    }

    // حذف المستخدم
    // public function destroy(User $user)
    // {
    //     if ($user->role === 'admin') {
    //         return back()->with('error', 'لا يمكن حذف حساب الأدمن.');
    //     }

    //     $user->delete();
    //     return back()->with('success', 'تم حذف المستخدم بنجاح.');
    // }
}
