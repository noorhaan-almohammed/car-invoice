<?php

namespace App\Http\Controllers;

use App\Exports\SingleInvoiceExport;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Models\Car;
use App\Models\Part;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    /**
     * @method static \Illuminate\Routing\ControllerMiddlewareOptions middleware($middleware, array $options = [])
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    // public function index(Request $request)
    // {
    //     $query = Invoice::with(['car', 'createdBy', 'items.part'])
    //         ->when($request->invoice_number, fn($q) => $q->where('invoice_number', 'like', "%{$request->invoice_number}%"))
    //         ->when($request->plate_number, fn($q) => $q->whereHas('car', fn($car) => $car->where('plate_number', 'like', "%{$request->plate_number}%")))
    //         ->when($request->type, fn($q) => $q->whereHas('car', fn($car) => $car->where('type', $request->type)))
    //         ->when($request->date_from, fn($q) => $q->whereDate('invoice_date', '>=', $request->date_from))
    //         ->when($request->date_to, fn($q) => $q->whereDate('invoice_date', '<=', $request->date_to))
    //         ->when($request->created_by, function ($q) use ($request) {
    //             $value = $request->created_by;
    //             if (is_numeric($value)) {
    //                 $q->where('created_by', $value);
    //             } else {
    //                 $q->whereRelation('createdBy', 'name', 'like', "%$value%");
    //             }
    //         });
    //     $invoices = $query->paginate(10);

    //     // --- الحسابات الكلية لجميع الفواتير باستخدام القيم المخزنة ---
    //     $total_items = 0;
    //     $total_without_excluded = 0;
    //     $total_with_excluded = 0;
    //     $grand_total = 0;

    //     // foreach ($query->get() as $invoice) {
    //     //     $total_items += $invoice->parts_count ?? 0;
    //     //     $total_without_excluded += $invoice->total_without_excluded ?? 0;
    //     //     $total_with_excluded += $invoice->total_with_excluded ?? 0;
    //     //     $grand_total += ($invoice->total_with_excluded ?? 0) - ($invoice->total_without_excluded ?? 0);
    //     // }
    //     foreach ($query->get() as $invoice) {
    //         $total_items += $invoice->parts_count ?? 0;
    //         $total_without_excluded += $invoice->items->sum(fn($item) => $item->is_excluded_at_time ? 0 : $item->price * $item->count); // ✅ التعديل هنا
    //         $total_with_excluded += $invoice->total_with_excluded ?? 0;
    //         $grand_total += ($invoice->total_with_excluded ?? 0) - ($invoice->total_without_excluded ?? 0);
    //     }

    //     $stats = [
    //         'total_items' => $total_items,
    //         'total_net' => $total_without_excluded,                 // الصافي
    //         'total_with_excluded' => $total_with_excluded,
    //         'grand_total' => $grand_total,   // الإجمالي العام المستبعدة وغير مستبعدة
    //     ];

    //     return view('invoices.index', compact('invoices', 'stats'))->with('cars', Car::all());
    // }

    public function create()
    {
        $cars = Car::all();
        $parts = Part::orderBy('part_name')->get();
        return view('invoices.create', compact('cars', 'parts'));
    }

    public function store(InvoiceRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $invoice = Invoice::create([
                'invoice_number' => $data['invoice_number'],
                'car_id' => $data['car_id'],
                'invoice_date' => $data['invoice_date'],
                'created_by' => Auth::id(),
                'total_with_excluded' => 0,
                'total_without_excluded' => 0,
            ]);

            $totalWithExcluded = 0;
            $totalWithoutExcluded = 0;
            $totalPartsCount = 0;

            foreach ($data['items'] as $item) {
                $part = Part::findOrFail($item['part_id']);
                $count = $item['count'] ?? 1;
                $price = $item['price'];

                $invoice->items()->create([
                    'part_id' => $part->id,
                    'price' => $price,
                    'count' => $count,
                    'is_excluded_at_time' => $part->is_excluded, // يعتمد على القيمة الحالية في الجدول
                ]);

                $subtotal = $price * $count;
                $totalPartsCount += $count;
                $totalWithExcluded += $subtotal;
                if (!$part->is_excluded) {
                    $totalWithoutExcluded += $subtotal;
                }
            }

            // حفظ الصور إذا تم إرسالها
            if (isset($data['images']) && is_array($data['images'])) {
                foreach ($data['images'] as $image) {
                    $path = $image->store('invoices', 'public');
                    $invoice->images()->create(['image_path' => $path]);
                }
            }

            $invoice->update([
                'total_with_excluded' => $totalWithExcluded,
                'total_without_excluded' => $totalWithoutExcluded,
                'parts_count' => $totalPartsCount,
            ]);
        });

        return redirect()->route('invoices.index')->with('success', 'تم إنشاء الفاتورة بنجاح.');
    }
    public function show(Invoice $invoice)
    {
        $invoice->load(['car', 'items.part', 'createdBy']);
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $cars = Car::all();
        $parts = Part::all();
        $invoice->load('items.part');

        return view('invoices.edit', compact('invoice', 'cars', 'parts'));
    }


    public function update(InvoiceRequest $request, Invoice $invoice)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $invoice) {
            $invoice->update([
                'invoice_number' => $data['invoice_number'],
                'car_id' => $data['car_id'],
                'invoice_date' => $data['invoice_date'],
            ]);

            // حذف العناصر القديمة
            $invoice->items()->delete();

            $totalWithExcluded = 0;
            $totalWithoutExcluded = 0;
            $totalPartsCount = 0;

            foreach ($data['items'] as $item) {
                $part = Part::findOrFail($item['part_id']);
                $count = $item['count'] ?? 1;
                $price = $item['price'];

                $invoice->items()->create([
                    'part_id' => $part->id,
                    'price' => $price,
                    'count' => $count,
                    'is_excluded_at_time' => $part->is_excluded, // يعتمد على القيمة الحالية في الجدول
                ]);

                $subtotal = $price * $count;
                $totalPartsCount += $count;
                $totalWithExcluded += $subtotal;
                if (!$part->is_excluded) {
                    $totalWithoutExcluded += $subtotal;
                }
            }

            if (isset($data['images']) && is_array($data['images'])) {
                foreach ($data['images'] as $image) {
                    $path = $image->store('invoices', 'public');
                    $invoice->images()->create(['image_path' => $path]);
                }
            }

            $invoice->update([
                'total_with_excluded' => $totalWithExcluded,
                'total_without_excluded' => $totalWithoutExcluded,
                'parts_count' => $totalPartsCount,
            ]);
        });

        return redirect()->route('invoices.index', $invoice)->with('success', 'تم تحديث الفاتورة بنجاح.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'تم حذف الفاتورة بنجاح.');
    }

    // ✅ صفحة الطباعة
    public function print(Invoice $invoice)
    {
        $invoice->load(['car', 'items.part', 'createdBy']);
        return view('invoices.print', compact('invoice'));
    }

    // public function printAll(Request $request)
    // {
    //     $query = Invoice::query()->with('car', 'createdBy', 'items');

    //     if ($request->invoice_number) {
    //         $query->where('invoice_number', 'like', "%{$request->invoice_number}%");
    //     }

    //     if ($request->type) {
    //         $query->whereHas('car', fn($q) => $q->where('type', $request->type));
    //     }

    //     if ($request->plate_number) {
    //         $query->whereHas('car', fn($q) => $q->where('plate_number', 'like', "%{$request->plate_number}%"));
    //     }

    //     if ($request->date_from) {
    //         $query->whereDate('invoice_date', '>=', $request->date_from);
    //     }

    //     if ($request->date_to) {
    //         $query->whereDate('invoice_date', '<=', $request->date_to);
    //     }

    //     $invoices = $query->get();

    //     // $stats = [
    //     //     'total_items' => $invoices->sum(fn($inv) => $inv->items->sum('count')),
    //     //     'grand_total' => $invoices->sum(fn($inv) => $inv->total_with_excluded - $inv->total_without_excluded),
    //     //     'total_with_excluded' => $invoices->sum('total_with_excluded'),
    //     //     'total_net' => $invoices->sum('total_without_excluded'),
    //     // ];
    //     $stats = [
    //         'total_items' => $invoices->sum(fn($inv) => $inv->items->sum('count')),
    //         'grand_total' => $invoices->sum(fn($inv) => $inv->items->sum(fn($item) => $item->is_excluded_at_time ? 0 : $item->price * $item->count) -
    //             $inv->items->sum(fn($item) => !$item->is_excluded_at_time ? $item->price * $item->count : 0)),
    //         'total_with_excluded' => $invoices->sum(fn($inv) => $inv->items->sum(fn($item) => $item->price * $item->count)),
    //         'total_net' => $invoices->sum(fn($inv) => $inv->items->sum(fn($item) => !$item->is_excluded_at_time ? $item->price * $item->count : 0)),
    //     ];

    //     return view('invoices.printAll', compact('invoices', 'stats'));
    // }

    public function index(Request $request)
    {
        $query = Invoice::with(['car', 'createdBy', 'items.part'])
            ->when($request->invoice_number, fn($q) => $q->where('invoice_number', 'like', "%{$request->invoice_number}%"))
            ->when($request->plate_number, fn($q) => $q->whereHas('car', fn($car) => $car->where('plate_number', 'like', "%{$request->plate_number}%")))
            ->when($request->type, fn($q) => $q->whereHas('car', fn($car) => $car->where('type', $request->type)))
            ->when($request->date_from, fn($q) => $q->whereDate('invoice_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('invoice_date', '<=', $request->date_to))
            ->when($request->created_by, function ($q) use ($request) {
                $value = $request->created_by;
                if (is_numeric($value)) {
                    $q->where('created_by', $value);
                } else {
                    $q->whereRelation('createdBy', 'name', 'like', "%$value%");
                }
            });

        $invoices = $query->paginate(10);

        // حساب الإجماليات باستخدام is_excluded_at_time
        $total_items = 0;
        $total_with_excluded = 0;
        $total_without_excluded = 0;
        $grand_total = 0;

        foreach ($query->get() as $invoice) {
            $total_items += $invoice->parts_count ?? 0;
            $total_with_excluded += $invoice->items->sum(fn($item) => $item->price * $item->count);
            $total_without_excluded += $invoice->items->sum(fn($item) => !$item->is_excluded_at_time ? $item->price * $item->count : 0);
            $grand_total += $total_with_excluded - $total_without_excluded;
        }

        $stats = [
            'total_items' => $total_items,
            'total_net' => $total_without_excluded,
            'total_with_excluded' => $total_with_excluded,
            'grand_total' => $grand_total,
        ];

        return view('invoices.index', compact('invoices', 'stats'))->with('cars', Car::all());
    }

    public function printAll(Request $request)
    {
        $query = Invoice::query()->with('car', 'createdBy', 'items');

        if ($request->invoice_number) {
            $query->where('invoice_number', 'like', "%{$request->invoice_number}%");
        }

        if ($request->type) {
            $query->whereHas('car', fn($q) => $q->where('type', $request->type));
        }

        if ($request->plate_number) {
            $query->whereHas('car', fn($q) => $q->where('plate_number', 'like', "%{$request->plate_number}%"));
        }

        if ($request->date_from) {
            $query->whereDate('invoice_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('invoice_date', '<=', $request->date_to);
        }

        $invoices = $query->get();

        // الحسابات باستخدام is_excluded_at_time لكل عنصر
        $stats = [
            'total_items' => $invoices->sum(fn($inv) => $inv->items->sum('count')),
            'total_with_excluded' => $invoices->sum(fn($inv) => $inv->items->sum(fn($item) => $item->price * $item->count)),
            'total_net' => $invoices->sum(fn($inv) => $inv->items->sum(fn($item) => !$item->is_excluded_at_time ? $item->price * $item->count : 0)),
            'grand_total' => $invoices->sum(
                fn($inv) =>
                $inv->items->sum(fn($item) => $item->price * $item->count) -
                    $inv->items->sum(fn($item) => !$item->is_excluded_at_time ? $item->price * $item->count : 0)
            ),
        ];

        return view('invoices.printAll', compact('invoices', 'stats'));
    }

    public function downloadPdf($id)
    {
        $invoice = Invoice::with('items.part', 'car')->findOrFail($id);

        $html = view('invoices.pdf', compact('invoice'))->render();

        $mpdf = new Mpdf([
            'default_font' => 'Amiri',
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);
        return $mpdf->Output("فاتورة-{$invoice->invoice_number}.pdf", "D");
    }

    public function exportExcel($id)
{
    $invoice = Invoice::with(['car', 'items.part'])->findOrFail($id);
    $fileName = 'فاتورة_' . $invoice->invoice_number . '.xlsx';
    return Excel::download(new SingleInvoiceExport($invoice), $fileName);
}
}
