@extends('layouts.app')

@section('content')

    <div class="p-6 space-y-8">
        <!-- العنوان -->
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">تعديل بيانات السيارة</h1>
                <p class="text-gray-500 mt-1">يمكنك تعديل بيانات السيارة المحددة</p>
            </div>
        </div>

        <!-- رسائل النجاح أو الأخطاء -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- نموذج التعديل -->
        <form action="{{ route('cars.update', $car->id) }}" method="POST"
              class="bg-white p-6 rounded-2xl shadow-md space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="plate_number" class="block text-gray-700 font-semibold mb-2">رقم اللوحة:</label>
                <input type="text" name="plate_number" id="plate_number"
                       value="{{ old('plate_number', $car->plate_number) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="أدخل رقم اللوحة">
            </div>

            <div>
                <label for="type" class="block text-gray-700 font-semibold mb-2">نوع السيارة:</label>
                <select name="type" id="type"
                        class="w-full border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="خفيفة" {{ old('خفيفة', $car->type) == 'خفيفة' ? 'selected' : '' }}>خفيفة</option>
                    <option value="ثقيلة" {{ old('ثقيلة', $car->type) == 'ثقيلة' ? 'selected' : '' }}>ثقيلة</option>
                    <option value="رافعة" {{ old('رافعة', $car->type) == 'رافعة' ? 'selected' : '' }}>رافعة</option>
                </select>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('cars.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-md">
                    إلغاء
                </a>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md">
                    تحديث البيانات
                </button>
            </div>
        </form>
    </div>
@endsection
