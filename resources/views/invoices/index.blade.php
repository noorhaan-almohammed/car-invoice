@extends('layouts.app')

@section('title', 'الفواتير')

@section('content')
    <div class="p-6 space-y-8">

        <!-- العنوان -->
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">إدارة الفواتير</h1>
                <p class="text-gray-500 mt-1">عرض، بحث، إضافة وتعديل الفواتير</p>
            </div>

            <a href="{{ route('invoices.create') }}"
                class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-md shadow hover:opacity-90 transition">
                <i class="fa-solid fa-plus ml-2"></i> إضافة فاتورة جديدة
            </a>
        </div>

        <!-- 🔍 البحث والفلترة -->
        <form method="GET" action="{{ route('invoices.index') }}"
            class="bg-white p-4 rounded-xl shadow grid grid-cols-1 md:grid-cols-3 xl:grid-cols-7 gap-4 items-center">

            <!-- رقم الفاتورة -->
            <input type="text" name="invoice_number" value="{{ request('invoice_number') }}"
                placeholder="رقم الفاتورة..."
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <!-- نوع السيارة -->
            <select name="type"
                class="w-full border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="">كل الأنواع</option>
                @php
                    $types = $cars->pluck('type')->unique()->filter()->values();
                @endphp
                @foreach ($types as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}
                    </option>
                @endforeach
            </select>

            <!-- رقم اللوحة -->
            <div class="relative">
                <input type="text" id="plate_number" name="plate_number" value="{{ request('plate_number') }}"
                    placeholder="اكتب رقم اللوحة..." autocomplete="off"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <ul id="plateSuggestions"
                    class="absolute z-10 bg-white border border-gray-200 rounded-md shadow-md mt-1 w-full hidden max-h-48 overflow-y-auto">
                </ul>
            </div>

            <!-- car_id مخفي لتخزين id السيارة -->
            <input type="hidden" name="car_id" id="car_id">

            <!-- من تاريخ -->
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="من تاريخ">

            <!-- إلى تاريخ -->
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="إلى تاريخ">

            <!-- المستخدم (الذي أنشأ الفاتورة) -->
            @if (auth()->check() && auth()->user()->role === 'admin')
            <input type="text" name="created_by" value="{{ request('created_by') }}" placeholder="اسم المستخدم..."
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            @endif
            <!-- الأزرار -->
            <div class="flex justify-center gap-2 w-full md:col-span-3 xl:col-span-1">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <a href="{{ route('invoices.index') }}"
                    class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 text-gray-700 transition">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>

        <!-- تنبيه النجاح -->
        @if (session('success'))
            <div id="successMessage" class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-md">
                <i class="fa-solid fa-circle-check ml-2"></i> {{ session('success') }}
            </div>
        @endif

        <!-- قائمة الفواتير -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex w-full justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800 flex items-center">
        <i class="fa-solid fa-file-invoice text-blue-600 ml-2"></i>
        قائمة الفواتير ({{ $invoices->total() }})
    </h2>

    <div class="flex gap-3">
        <a href="{{ route('invoices.export', request()->query()) }}"
           class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2 rounded-lg">
           📊 تصدير Excel
        </a>

        <a href="{{ route('invoices.printAll', request()->query()) }}" target="_blank"
           class="bg-cyan-600 hover:bg-cyan-700 text-white font-medium px-6 py-2 rounded-lg">
           🖨️ طباعة
        </a>
    </div>
</div>

            <!-- ملخص المجاميع الكلية -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 text-center">
                <div class="p-3 bg-gray-50 rounded-lg border">
                    <p class="text-gray-500">عدد البنود (القطع)</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['total_items'] }}</p>
                </div>
                <div class="p-3 bg-yellow-50 rounded-lg border">
                    <p class="text-gray-500">الإجمالي القطع المستبعدة</p>
                    <p class="text-lg font-bold text-yellow-700">{{ number_format($stats['grand_total'], 2) }}</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg border">
                    <p class="text-gray-500">الإجمالي العام</p>
                    <p class="text-lg font-bold text-blue-700">{{ number_format($stats['total_with_excluded'], 2) }}</p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg border">
                    <p class="text-gray-500">الصافي (بدون المستبعدة)</p>
                    <p class="text-lg font-bold text-green-700">{{ number_format($stats['total_net'], 2) }}</p>
                </div>
            </div>

            @if ($invoices->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-right">رقم الفاتورة</th>
                                <th class="px-4 py-3 text-right">السيارة</th>
                                <th class="px-4 py-3 text-right">تاريخ الفاتورة</th>
                                <th class="px-4 py-3 text-right">عدد البنود</th>
                                <th class="px-4 py-3 text-right">إجمالي القطع المستبعدة</th>
                                <th class="px-4 py-3 text-right">الإجمالي العام</th>
                                <th class="px-4 py-3 text-right">الصافي</th>
                                @if (auth()->check() && auth()->user()->role === 'admin')
                                    <th class="px-4 py-3 text-right">أنشئت بواسطة</th>
                                @endif
                                <th class="px-4 py-3 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $invoice)
                                @php
                                    $items = $invoice->items;
                                    $count = $items->sum('count');
                                    $total = $invoice->total_with_excluded - $invoice->total_without_excluded;
                                @endphp

                                <tr class="border-t hover:bg-gray-50 transition">
                                    <td>{{ $invoice->invoice_number }}</td>
                                    <td>{{ $invoice->car->plate_number ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y/m/d') }}</td>
                                    <td class="text-center">{{ $count }}</td>
                                    <td class="text-yellow-700">{{ number_format($total) }}</td>
                                    <td class="text-blue-700">{{ $invoice->total_with_excluded }}</td>
                                    <td class="text-green-700">{{ $invoice->total_without_excluded }}</td>
                                    @if (auth()->check() && auth()->user()->role === 'admin')
                                        <td>{{ $invoice->createdBy->name ?? '-' }}</td>
                                    @endif
                                    <td class="text-center flex justify-center gap-2 flex-wrap">

                                    <td class="px-4 py-3 text-center flex justify-center gap-2 flex-wrap">
                                        <a href="{{ route('invoices.show', $invoice) }}"
                                            class="px-3 py-2 bg-blue-50 text-blue-700 border border-blue-200 rounded-md hover:bg-blue-100 flex items-center gap-1 transition">
                                            <i class="fa-solid fa-eye"></i> عرض
                                        </a>
                                        <a href="{{ route('invoices.edit', $invoice) }}"
                                            class="px-3 py-2 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-md hover:bg-yellow-100 flex items-center gap-1 transition">
                                            <i class="fa-solid fa-pen-to-square"></i> تعديل
                                        </a>
                                        <a href="{{ route('invoices.print', $invoice) }}" target="_blank"
                                            class="px-3 py-2 bg-green-50 text-green-700 border border-green-200 rounded-md hover:bg-green-100 flex items-center gap-1 transition">
                                            <i class="fa-solid fa-print"></i> طباعة
                                        </a>
                                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذه الفاتورة؟');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-2 bg-red-50 text-red-700 border border-red-200 rounded-md hover:bg-red-100 flex items-center gap-1 transition">
                                                <i class="fa-solid fa-trash"></i> حذف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $invoices->links() }}
                </div>
            @else
                <div class="text-center py-10 text-gray-500">
                    <i class="fa-solid fa-circle-exclamation text-3xl mb-3"></i>
                    <p>لا توجد فواتير مطابقة للبحث الحالي.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
