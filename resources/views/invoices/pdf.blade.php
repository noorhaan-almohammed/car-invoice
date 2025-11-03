<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة إصلاح سيارة</title>
    <style>

        body {
            font-family: 'Cairo',sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 14px;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #0052cc;
            color: #fff;
        }

        h2 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .summary p {
            margin: 3px 0;
        }

        .excluded { color: red; }
        .included { color: green; }
    </style>
</head>
<body class="font-sans">

    <h2>فاتورة إصلاح سيارة</h2>
    <p style="text-align:center;">نظام إدارة الإصلاحات</p>
    <hr>

    <table style="margin-top:10px;">
        <tr>
            <td><strong>رقم الفاتورة:</strong> {{ $invoice->invoice_number }}</td>
            <td><strong>رقم السيارة:</strong> {{ $invoice->car->plate_number ?? '-' }}</td>
            <td><strong>نوع السيارة:</strong> {{ $invoice->car->model ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>تاريخ الفاتورة:</strong> {{ $invoice->invoice_date }}</td>
            <td><strong>رقم أمر الصرف:</strong> _____________</td>
            <td><strong>تاريخ أمر الصرف:</strong> _____________</td>
        </tr>
    </table>

    <h3 style="margin-top:20px;">تفاصيل الإصلاحات والقطع</h3>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>اسم القطعة</th>
                <th>نوع الإصلاح</th>
                <th>السعر (ليرة سورية)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->part->part_name ?? '-' }}</td>
                <td>
                    @if($item->is_excluded)
                        <span class="excluded">مستبعد</span>
                    @else
                        <span class="included">غير مستبعد</span>
                    @endif
                </td>
                <td>{{ number_format($item->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary" style="margin-top:20px;">
        <p style="color:red;">إجمالي الإصلاحات المستبعدة: {{ number_format($invoice->subtotalExcluded(), 2) }} ليرة سورية</p>
        <p style="color:green;">إجمالي الإصلاحات غير المستبعدة: {{ number_format($invoice->subtotalIncluded(), 2) }} ليرة سورية</p>
        <p style="color:#0052cc; font-size:16px;">الإجمالي الكلي: {{ number_format($invoice->total(), 2) }} ليرة سورية</p>
    </div>

    <div style="text-align:center; margin-top:30px; color:gray;">
        شكراً لتعاملكم معنا
    </div>

</body>
</html>
