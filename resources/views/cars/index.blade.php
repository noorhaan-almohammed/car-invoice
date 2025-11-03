@extends('layouts.app')

@section('content')
    <div class="p-6 space-y-8">

        <!-- العنوان العلوي -->
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">إدارة السيارات</h1>
                <p class="text-gray-500 mt-1">إضافة وتعديل وحذف السيارات</p>
            </div>

            <a href="{{ route('cars.create') }}"
                class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-md shadow hover:opacity-90 transition">
                <i class="fa-solid fa-plus ml-2"></i> إضافة سيارة جديدة
            </a>
        </div>

        <!-- البحث -->
        <form method="GET" action="{{ route('cars.index') }}"
            class="flex flex-col sm:flex-row sm:items-center gap-2 space-y-2 sm:space-y-0 sm:space-x-2 space-x-reverse max-w-md">
            <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="ابحث برقم السيارة..."
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <select name="type"
                class="w-full border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="all" {{ ($type ?? 'all') === 'all' ? 'selected' : '' }}>كل الأنواع</option>
                <option value="خفيفة" {{ ($type ?? '') === 'خفيفة' ? 'selected' : '' }}>خفيفة</option>
                <option value="ثقيلة" {{ ($type ?? '') === 'ثقيلة' ? 'selected' : '' }}>ثقيلة</option>
                <option value="رافعة" {{ ($type ?? '') === 'رافعة' ? 'selected' : '' }}>رافعة</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
        <!-- تنبيه النجاح -->
        @if (session('success'))
            <div id="successMessage" class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-md">
                <i class="fa-solid fa-circle-check ml-2"></i> {{ session('success') }}
            </div>
        @endif
        <!-- قائمة السيارات -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center">
                <i class="fa-solid fa-car text-blue-600 ml-2"></i>
                قائمة السيارات ({{ $cars->total() }})
            </h2>

            @if ($cars->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($cars as $car)
                        <div
                            class="bg-gray-50 border border-gray-100 rounded-xl shadow-sm hover:shadow-lg transition p-4 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 text-xl">
                                        <i class="fa-solid fa-car"></i>
                                    </div>
                                    <span class="text-sm text-gray-400">#{{ $car->id }}</span>
                                </div>

                                <div class="text-gray-700 space-y-2">
                                    <p>
                                        <span class="text-gray-500">رقم السيارة:</span>
                                        <span class="font-bold text-lg">{{ $car->plate_number }}</span>
                                    </p>

                                    <p>
                                        <span class="text-gray-500">نوع السيارة:</span>
                                        <span
                                            class="px-3 py-1 rounded-full text-sm font-semibold
                                            @if ($car->type === 'خفيفة') bg-blue-100 text-blue-700
                                            @elseif ($car->type === 'ثقيلة') bg-purple-100 text-purple-700
                                            @else bg-green-100 text-green-700 @endif">
                                            {{ $car->type }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex justify-between items-center mt-6">
                                <form action="{{ route('cars.destroy', $car) }}" method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذه السيارة؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md flex items-center space-x-2 space-x-reverse transition">
                                        <i class="fa-solid fa-trash"></i>
                                        <span>حذف</span>
                                    </button>
                                </form>

                                <a href="{{ route('cars.edit', $car) }}"
                                    class="px-4 py-2 bg-white border border-gray-300 rounded-md hover:bg-gray-50 flex items-center space-x-2 space-x-reverse transition">
                                    <i class="fa-solid fa-pen"></i>
                                    <span>تعديل</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $cars->links() }}
                </div>
            @else
                <div class="text-center py-10 text-gray-500">
                    <i class="fa-solid fa-circle-exclamation text-3xl mb-3"></i>
                    <p>لا توجد سيارات مسجلة بعد.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
