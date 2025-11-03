@extends('layouts.app')

@section('content')
    <div class="p-6 space-y-8">

        <!-- العنوان العلوي -->
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">إضافة سيارة جديدة</h1>
                <p class="text-gray-500 mt-1">قم بإدخال بيانات السيارة وحفظها في النظام</p>
            </div>

            <a href="{{ route('cars.index') }}"
                class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-300 transition">
                <i class="fa-solid fa-arrow-left ml-2"></i> الرجوع للقائمة
            </a>
        </div>

        <!-- نموذج الإضافة -->
        <div class="bg-white rounded-2xl shadow-md p-8 max-w-2xl mx-auto">
            <form method="POST" action="{{ route('cars.store') }}" class="space-y-6">
                @csrf

                <!-- رقم السيارة -->
                <div>
                    <label for="plate_number" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-hashtag ml-1 text-gray-400"></i> رقم السيارة
                    </label>
                    <input type="text" name="plate_number" id="plate_number"
                        value="{{ old('plate_number') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        required>
                    @error('plate_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- نوع السيارة -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-car ml-1 text-gray-400"></i> نوع السيارة
                    </label>
                    <select name="type" id="type"
                        class="w-full border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value=""> اختر نوع السيارة </option>
                        <option value="خفيفة" {{ old('type') === 'خفيفة' ? 'selected' : '' }}>خفيفة</option>
                        <option value="ثقيلة" {{ old('type') === 'ثقيلة' ? 'selected' : '' }}>ثقيلة</option>
                        <option value="رافعة" {{ old('type') === 'رافعة' ? 'selected' : '' }}>رافعة</option>
                    </select>
                    @error('type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- زر الحفظ -->
                <div class="flex justify-end pt-4">
                    <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-md shadow hover:opacity-90 transition">
                        <i class="fa-solid fa-check ml-2"></i> حفظ السيارة
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
