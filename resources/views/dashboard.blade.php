@extends('layouts.app')

@section('content')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            لوحة التحكم
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- العنوان --}}
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">لوحة التحكم</h1>
                <p class="text-gray-500">نظرة عامة على نظام الفواتير</p>
            </div>

            {{-- البطاقات --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white border-l-4 border-purple-500 rounded-xl shadow p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-600 font-medium">إجمالي المبالغ</h3>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($totalAmount, 0) }} <span class="text-sm font-normal text-gray-500">ليرة سورية</span></p>
                    </div>
                    <div class="bg-purple-100 text-purple-600 rounded-full p-3">
                        <i class="fa-solid fa-chart-line text-2xl"></i>
                    </div>
                </div>

                <div class="bg-white border-l-4 border-blue-500 rounded-xl shadow p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-600 font-medium">إجمالي الفواتير</h3>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $invoicesCount }}</p>
                        <p class="text-sm text-gray-500">فاتورة صادرة</p>
                    </div>
                    <div class="bg-blue-100 text-blue-600 rounded-full p-3">
                        <i class="fa-solid fa-file-invoice text-2xl"></i>
                    </div>
                </div>

                <div class="bg-white border-l-4 border-indigo-500 rounded-xl shadow p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-600 font-medium">إجمالي السيارات</h3>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $carsCount }}</p>
                        <p class="text-sm text-gray-500">سيارة مسجلة</p>
                    </div>
                    <div class="bg-indigo-100 text-indigo-600 rounded-full p-3">
                        <i class="fa-solid fa-car text-2xl"></i>
                    </div>
                </div>
            </div>

          {{-- آخر الفواتير --}}
<div class="bg-white rounded-xl shadow p-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <i class="fa-regular fa-calendar text-blue-600"></i>
            آخر الفواتير
        </h3>
    </div>

    @forelse($latestInvoices as $invoice)
        <div class="p-4 border rounded-lg mb-3 hover:bg-gray-50 transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-700 font-semibold">
                        فاتورة رقم: {{ $invoice->invoice_number }}
                    </p>
                    <p class="text-gray-500 text-sm">
                        {{ $invoice->car->plate_number ?? 'غير محددة' }} —
                        {{ $invoice->invoice_date }}
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-blue-600 font-bold">
                        {{ number_format($invoice->items->sum('price')) }} ليرة سورية
                    </p>
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-500 text-center py-4">لا توجد فواتير بعد.</p>
    @endforelse

    <div class="text-center mt-4">
        <a href="{{ route('invoices.index') }}" class="text-blue-600 hover:underline">
            عرض كل الفواتير →
        </a>
    </div>
</div>


        </div>
    </div>
@endsection
