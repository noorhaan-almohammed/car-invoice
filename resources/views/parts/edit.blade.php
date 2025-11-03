@extends('layouts.app')

@section('content')
<div class="p-6 space-y-8">

    <!-- العنوان العلوي -->
    <div class="flex flex-col sm:flex-row justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">تعديل بيانات القطعة</h1>
            <p class="text-gray-500 mt-1">قم بتعديل بيانات القطعة وحفظ التغييرات</p>
        </div>

        <a href="{{ route('parts.index') }}"
            class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-300 transition">
            <i class="fa-solid fa-arrow-left ml-2"></i> الرجوع للقائمة
        </a>
    </div>

    <!-- نموذج التعديل -->
    <div class="bg-white rounded-2xl shadow-md p-8 max-w-2xl mx-auto">
        <form method="POST" action="{{ route('parts.update', $part->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- اسم القطعة -->
            <div>
                <label for="part_name" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fa-solid fa-cogs ml-1 text-gray-400"></i> اسم القطعة
                </label>
                <input type="text" name="part_name" id="part_name"
                    value="{{ old('part_name', $part->part_name) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
                @error('part_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- مستبعدة -->
            <div class="flex items-center space-x-2 space-x-reverse">
                <input type="checkbox" name="is_excluded" id="is_excluded" value="1"
                    {{ old('is_excluded', $part->is_excluded) ? 'checked' : '' }}
                    class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                <label for="is_excluded" class="text-gray-700 text-sm">مستبعدة</label>
            </div>

            <!-- زر الحفظ -->
            <div class="flex justify-end pt-4">
                <button type="submit"
                    class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-md shadow hover:opacity-90 transition">
                    <i class="fa-solid fa-check ml-2"></i> تحديث القطعة
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
