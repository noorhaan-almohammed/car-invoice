<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class SingleInvoiceExport implements FromCollection, WithDrawings
{
    protected $invoice;
    protected $imagePaths = [];

    public function __construct($invoice)
    {
        $this->invoice = $invoice;

        $this->imagePaths = $invoice->images->map(function ($image) {
            return storage_path('app/public/' . $image->image_path);
        })->filter(function ($path) {
            return file_exists($path);
        })->values()->toArray();
    }

    public function collection()
    {
        $rows = collect();

        $rows->push(['رقم الفاتورة:', $this->invoice->invoice_number]);
        $rows->push(['رقم السيارة:', $this->invoice->car->plate_number ?? '-']);
        $rows->push(['نوع السيارة:', $this->invoice->car->type ?? '-']);
        $rows->push(['تاريخ الفاتورة:', $this->invoice->invoice_date ? $this->invoice->invoice_date : '']);
        $rows->push(['']);

        $rows->push([
            'اسم القطعة',
            'العدد',
            'السعر',
            'الإجمالي',
            'النوع (مستبعد/غير مستبعد)',
            'صور الفاتورة'
        ]);

        foreach ($this->invoice->items as $item) {
            $partName = optional($item->part)->part_name ?? 'غير معروف';
            $qty = $item->count ?? 1;
            $price = (float) $item->price;
            $total = $qty * $price;
            $excluded = $item->is_excluded_at_time ? 'مستبعد' : 'غير مستبعد';

            $rows->push([
                $partName,
                $qty,
                number_format($price, 2),
                number_format($total, 2),
                $excluded,
                '',
            ]);
        }

        $rows->push(['']);

        $rows->push([
            'إجمالي الإصلاحات المستبعدة',
            '',
            '',
            number_format($this->invoice->subtotalExcluded(), 2),
            'ل.س',
            '',
        ]);
        $rows->push([
            'إجمالي الإصلاحات غير المستبعدة',
            '',
            '',
            number_format($this->invoice->subtotalIncluded(), 2),
            'ل.س',
            '',
        ]);
        $rows->push([
            'الإجمالي الكلي',
            '',
            '',
            number_format($this->invoice->total(), 2),
            'ل.س',
            '',
        ]);

        return new Collection($rows);
    }

    public function drawings()
    {
        $drawings = [];

        if (empty($this->imagePaths)) {
            return [];
        }


        $infoRows = 5;
        $headerRow = $infoRows + 1;
        $firstItemRow = $headerRow + 1;
        $itemsCount = $this->invoice->items->count();
        $startRow = $firstItemRow;

        $gap = 8;
        foreach ($this->imagePaths as $index => $path) {
            $drawing = new Drawing();
            $drawing->setName('صورة ' . ($index + 1));
            $drawing->setDescription('صورة الفاتورة ' . ($index + 1));
            $drawing->setPath($path);
            $drawing->setHeight(500);
            $row = $startRow + ($index * $gap);
            $drawing->setCoordinates('G' . $row);
            $drawings[] = $drawing;
        }

        return $drawings;
    }
}
