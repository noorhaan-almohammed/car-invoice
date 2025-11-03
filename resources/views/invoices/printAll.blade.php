@extends('layouts.app') <!-- تخطيط خاص بالطباعة -->

@section('title', 'طباعة الفواتير')

@section('content')
    <div class="p-6">
        <div class="flex w-full justify-between items-end border-b-2 border-blue-600 pb-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">المؤسسة العامة لكهرباء حمص</h1>
                <span class="text-xl text-gray-800">نظام إدارة إصلاحات المركبات</span>
            </div>
            <span class="text-md text-gray-800">اسم المستثمر: {{ Auth::user()->name }}</span>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4 text-right">قائمة الفواتير</h2>

        <!-- جدول الفواتير -->
        <table class="w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">رقم الفاتورة</th>
                    <th class="border px-4 py-2">السيارة</th>
                    <th class="border px-4 py-2">تاريخ الفاتورة</th>
                    <th class="border px-4 py-2">عدد البنود</th>
                    <th class="border px-4 py-2">إجمالي القطع المستبعدة</th>
                    <th class="border px-4 py-2">الإجمالي العام</th>
                    <th class="border px-4 py-2">الصافي</th>
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <th class="border px-4 py-2">أنشئت بواسطة</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                    @php
                        $items = $invoice->items;
                        $count = $items->sum('count');
                        $total = $invoice->total_with_excluded - $invoice->total_without_excluded;
                    @endphp
                    <tr class="border-t odd:bg-white even:bg-gray-100">
                        <td class="border px-4 py-2">{{ $invoice->invoice_number }}</td>
                        <td class="border px-4 py-2">{{ $invoice->car->plate_number ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y/m/d') }}
                        </td>
                        <td class="border px-4 py-2 text-center">{{ $count }}</td>
                        <td class="border px-4 py-2 text-yellow-900">{{ number_format($total, 2) }}</td>
                        <td class="border px-4 py-2 text-blue-900">{{ number_format($invoice->total_with_excluded, 2) }}
                        </td>
                        <td class="border px-4 py-2 text-green-900">{{ number_format($invoice->total_without_excluded, 2) }}
                        </td>
                        @if (auth()->check() && auth()->user()->role === 'admin')
                            <td class="border px-4 py-2">{{ $invoice->createdBy->name ?? '-' }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!-- ملخص الإحصائيات -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 my-6 text-center stat">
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

        <p class="mt-6 text-gray-500 text-sm">عدد الفواتير: {{ $invoices->count() }}</p>

    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                background: white !important;
                margin: 0;
                padding: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            nav,
            header,
            footer,
            .print\:hidden {
                display: none !important;
                visibility: hidden !important;
            }

            .stat {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stat div {
                padding: 2px;
            }

            table th,
            table td {
                border:none;
                border-bottom: 1px solid #ccc !important;
                padding: 10px 2px !important;
                font-size: 14px;
                text-align:center;
            }



            @page {
                margin: 0;
                size: A4 landscape;
            }
        }
    </style>
@endsection
