<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InvoicesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Invoice::with(['car', 'items', 'createdBy']);

        if (!empty($this->filters['invoice_number'])) {
            $query->where('invoice_number', 'like', '%' . $this->filters['invoice_number'] . '%');
        }

        if (!empty($this->filters['car_id'])) {
            $query->where('car_id', $this->filters['car_id']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $this->filters['date_to']);
        }

        if (!empty($this->filters['created_by'])) {
            $query->whereHas('createdBy', function ($q) {
                $q->where('name', 'like', '%' . $this->filters['created_by'] . '%');
            });
        }

        return $query->latest()->get();
    }

    public function map($invoice): array
    {
        $itemsDetails = $invoice->items->map(function ($item) {
            $partName = optional($item->part)->part_name ?? 'غير معروف';
            $qty = $item->count;
            $price = (float) $item->price; 
            $excluded = $item->is_excluded_at_time ? 'مستبعد' : 'مضمّن';

            $total = $price * $qty;

            $priceFormatted = number_format($price, 2);
            $totalFormatted = number_format($total, 2);

            return "{$partName} ({$excluded}) (عدد: {$qty}) × (سعر: {$priceFormatted}) = {$totalFormatted}";
        })->implode(', ');


        return [
            $invoice->invoice_number,
            optional($invoice->car)->plate_number,
            $invoice->invoice_date,
            $invoice->items->sum('count'),
            number_format($invoice->total_with_excluded, 2),
            number_format($invoice->total_without_excluded, 2),
            $itemsDetails,
            optional($invoice->createdBy)->name,
        ];
    }

    public function headings(): array
    {
        return [
            'رقم الفاتورة',
            'رقم السيارة',
            'تاريخ الفاتورة',
            'عدد البنود',
            'الإجمالي العام',
            'الصافي',
            'تفاصيل البنود',
            'أنشئت بواسطة',
        ];
    }
}
