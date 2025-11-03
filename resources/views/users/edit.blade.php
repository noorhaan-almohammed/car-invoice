@extends('layouts.app')

@section('title', 'تعديل المستخدم')

@section('content')
<div class="p-6 space-y-8">

    <!-- العنوان العلوي -->
    <div class="flex flex-col sm:flex-row justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">تعديل المستخدم</h1>
            <p class="text-gray-500 mt-1">قم بتعديل بيانات المستخدم</p>
        </div>

        <a href="{{ route('users.index') }}"
            class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-300 transition">
            <i class="fa-solid fa-arrow-left ml-2"></i> الرجوع للقائمة
        </a>
    </div>

    <!-- نموذج التعديل -->
    <div class="bg-white rounded-2xl shadow-md p-8 max-w-2xl mx-auto">
        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    الاسم الكامل
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    البريد الإلكتروني
                </label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                    الدور
                </label>
                <select name="role" id="role"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="accountant" {{ old('role', $user->role) == 'accountant' ? 'selected' : '' }}>محاسب</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير</option>
                </select>
                @error('role')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end pt-6 border-t">
                <button type="submit"
                    class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-md shadow hover:opacity-90 transition">
                    <i class="fa-solid fa-pen-to-square ml-2"></i> تحديث المستخدم
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
