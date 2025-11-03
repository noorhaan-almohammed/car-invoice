@extends('layouts.app')

@section('title', 'عرض الفاتورة')

@section('content')
    <!-- Header & Actions (خارج البطاقة) -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center w-full">
        <div class="text-center sm:text-right ">
            <h1 class="text-3xl font-bold text-gray-800 mb-1">فاتورة رقم {{ $invoice->invoice_number }}</h1>
            <p class="text-gray-500">نظام إدارة الإصلاحات</p>
        </div>

        <div class="mt-4 sm:mt-0 flex gap-2">
            <a href="{{ route('invoices.print', $invoice) }}" target="_blank"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700 transition">
                🖨️ طباعة
            </a>

            <a href="{{ route('invoices.download', $invoice->id) }}"
                class="inline-flex items-center px-4 py-2 bg-pink-600 text-white rounded-md shadow hover:bg-pink-700 transition">
                📥 تنزيل PDF
            </a>

            <a href="{{ route('invoices.exportExcel', $invoice->id) }}"
                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 transition">
                📊 تصدير Excel
            </a>

            <a href="{{ route('invoices.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-300 transition">
                <i class="fa-solid fa-arrow-left ml-2"></i> العودة للقائمة
            </a>
        </div>

    </div>
    <div class="pt-10 flex flex-col items-center space-y-6">
        <!-- بطاقة الفاتورة -->
        <div class="bg-white rounded-2xl shadow-md p-8  w-full space-y-6">

            <!-- معلومات الفاتورة -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-gray-700 mb-6 leading-relaxed">
                <div><strong>رقم الفاتورة:</strong> {{ $invoice->invoice_number }}</div>
                <div><strong>رقم السيارة:</strong> {{ $invoice->car->plate_number ?? '-' }}</div>
                <div><strong>نوع السيارة:</strong> {{ ucfirst($invoice->car->type) ?? '-' }}</div>
                <div><strong>تاريخ الفاتورة:</strong> {{ $invoice->invoice_date }}</div>
            </div>

            <!-- البنود / القطع -->
            <h2 class="text-xl font-bold text-gray-800 mb-3 border-b pb-2">تفاصيل الإصلاحات والقطع</h2>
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
                    @foreach ($invoice->items as $index => $item)
                        <tr class="border hover:bg-gray-50">
                            <td class="p-2 border">{{ $index + 1 }}</td>
                            <td class="p-2 border">{{ $item->part->part_name ?? '-' }}</td>
                            <td class="p-2 border">{{ $item->count ?? 1 }}</td>
                            <td class="p-2 border">{{ number_format($item->price, 2) }}</td>
                            <td class="p-2 border">{{ number_format($item->price * $item->count, 2) }}</td>
                            <td class="p-2 border">
                                @if ($item->is_excluded_at_time)
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">مستبعد</span>
                                @else
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">غير مستبعد</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <h2 class="text-xl font-bold text-gray-800 mb-3">صور الفاتورة</h2>

            <!-- الصور القديمة -->
            <div class="flex flex-wrap gap-3" id="existing-images">
                @forelse ($invoice->images as $image)
                    <div class="relative group w-24 h-24 rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                            class="w-full h-full object-cover cursor-pointer preview-img transition duration-200 group-hover:opacity-90">
                        <button type="button"
                            class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
                            data-id="{{ $image->id }}">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm italic">لا توجد صور مرفقة لهذه الفاتورة.</p>
                @endforelse
            </div>

            <!-- الإجماليات -->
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

            nav,
            header,
            footer,
            .print\:hidden {
                display: none !important;
                visibility: hidden !important;
            }

            .max-w-3xl {
                width: 100%;
                margin: 0;
                padding: 10mm;
                box-sizing: border-box;
            }

            table th,
            table td {
                border: 1px solid #999 !important;
            }

            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
    <script>
        // تكبير الصورة عند النقر عليها
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('preview-img')) {
                const src = e.target.getAttribute('src');
                const overlay = document.createElement('div');
                overlay.className = "fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50";
                overlay.innerHTML = `
            <img src="${src}" class="max-h-[80vh] max-w-[90vw] rounded-lg shadow-lg">
            <button class="absolute top-4 right-6 text-white text-3xl font-bold hover:opacity-80" id="closePreview">&times;</button>
        `;
                document.body.appendChild(overlay);
                document.getElementById('closePreview').onclick = () => overlay.remove();
            }
        });
    </script>
@endsection
