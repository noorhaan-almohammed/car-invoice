@extends('layouts.app')

@section('title', 'فاتورة إصلاح سيارة')

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-xl p-6 print:p-0 print:shadow-none print:bg-white">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6 print:hidden">
        <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> العودة للفواتير
        </a>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg">
                🖨️ طباعة الفاتورة
            </button>
           <a href="{{ route('invoices.download', $invoice->id) }}"
           class="bg-pink-600 hover:bg-pink-700 text-white font-medium px-4 py-2 rounded-lg">
            📥 تنزيل PDF
        </a>
        </div>
    </div>

    <!-- Title -->
    <div class="text-center border-b-2 border-blue-600 pb-4 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">فاتورة إصلاح سيارة</h1>
        <p class="text-gray-500">نظام إدارة الإصلاحات</p>
    </div>

    <!-- Invoice Info -->
    <div class="grid grid-cols-2 md:grid-cols-2 gap-4 mb-6 text-gray-700 leading-relaxed">
        <div><strong>رقم الفاتورة:</strong> {{ $invoice->invoice_number }}</div>
        <div></div>
        <span><strong>رقم السيارة:</strong> {{ $invoice->car->plate_number ?? '-' }}</span>
        <span><strong>نوع السيارة:</strong> {{ $invoice->car->type ?? '-' }}</span>
        <span><strong>تاريخ الفاتورة:</strong> {{ $invoice->invoice_date }}</span>

        <!-- New Fields -->
        <span><strong>تاريخ أمر الصرف:</strong> ________</span>
        <span><strong>رقم أمر الصرف:</strong> ________</span>
        <span><strong>اسم التاجر:</strong> ________</span>
    </div>

    <!-- Table -->
    <h2 class="text-xl font-bold text-gray-800 mb-3">تفاصيل الإصلاحات والقطع</h2>
    <table class="w-full border border-gray-300 text-center text-sm">
        <thead>
            <tr class="bg-blue-600 text-white">
                <th class="p-2 border w-12">#</th>
                <th class="p-2 border">اسم القطعة</th>
                <th class="p-2 border w-32">العدد</th>
                <th class="p-2 border w-40">السعر (ليرة سورية)</th>
                <th class="p-2 border w-32">الإجمالي</th>
                <th class="p-2 border w-32">نوع الإصلاح</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $index => $item)
            <tr class="border">
                <td class="p-2 border">{{ $index + 1 }}</td>
                <td class="p-2 border">{{ $item->part->part_name ?? '-' }}</td>
                <td class="p-2 border">{{ $item->count ?? 1 }}</td>
                <td class="p-2 border">{{ number_format($item->price, 2) }}</td>
                <td class="p-2 border">{{ number_format($item->price * $item->count, 2) }}</td>
                <td class="p-2 border">
                     @if($item->part->is_excluded)
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">مستبعد</span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">غير مستبعد</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="mt-6 border border-gray-200 rounded-lg p-4 text-gray-800 text-sm md:text-base">
        <p class="text-red-600 font-semibold">
            إجمالي الإصلاحات المستبعدة:
            {{ number_format($invoice->subtotalExcluded(), 2) }} ليرة سورية
        </p>
        <p class="text-green-600 font-semibold">
            إجمالي الإصلاحات غير المستبعدة:
            {{ number_format($invoice->subtotalIncluded(), 2) }} ليرة سورية
        </p>
        <p class="text-blue-700 font-bold text-lg mt-2">
            الإجمالي الكلي:
            {{ number_format($invoice->total(), 2) }} ليرة سورية
        </p>
    </div>

    <!-- Footer -->
    <div class="text-center mt-8 text-gray-500 text-sm border-t pt-4">
        شكراً لتعاملكم معنا
    </div>
</div>

<style>
@media print {
    body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        background: white !important;
        margin: 0;
        padding: 0;
    }

    /* إخفاء عناصر الـ layout */
    nav, header, footer, .print\:hidden {
        display: none !important;
        visibility: hidden !important;
    }

    .max-w-5xl {
        width: 100%;
        margin: 0;
        padding: 10mm 10mm; /* هوامش جانبية أقل */
        box-sizing: border-box;
    }

    table th, table td {
        border: 1px solid #999 !important;
    }

    @page {
        size: A4;
        margin: 10mm;
    }
}
</style>
@endsection
