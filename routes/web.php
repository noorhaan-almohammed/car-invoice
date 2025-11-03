<?php

use App\Exports\InvoicesExport;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

// تسجيل alias للـ middleware باسم "role"
Route::aliasMiddleware('role', RoleMiddleware::class);

// بعد ذلك تضيف باقي الـ routes
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\{
    ProfileController,
    CarController,
    InvoiceController,
    InvoiceImageController,
    PartController,
    UserController
};
use App\Models\Car;
use App\Models\Invoice;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
// Route::get('/', function () {
//     $totalAmount = DB::table('invoices')->sum('total_with_excluded');
//     $invoicesCount = Invoice::count();
//     $carsCount = Car::count();
//     $latestInvoice = Invoice::with(['car', 'items'])->latest()->first();

//     return view('dashboard', compact(
//         'totalAmount',
//         'invoicesCount',
//         'carsCount',
//         'latestInvoice'
//     ));
// })->middleware(['auth', 'verified', 'role:admin,accountant'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Routes accessible to admin and accountant
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:admin,accountant'])->group(function () {
    Route::get('/', function () {
        // إجمالي المبالغ لجميع الفواتير (بما فيها المستبعدة)
        $totalAmount = Invoice::sum('total_with_excluded');

        // عدد الفواتير والسيارات
        $invoicesCount = Invoice::count();
        $carsCount = Car::count();

        // آخر 3 فواتير مع علاقاتها
        $latestInvoices = Invoice::with(['car', 'items'])
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'totalAmount',
            'invoicesCount',
            'carsCount',
            'latestInvoices'
        ));
    })->name('dashboard');
    Route::resource('cars', CarController::class)->except(['show']);
    Route::get('/cars/search', [CarController::class, 'search'])->name('cars.search');
    Route::get('/invoices/print-all', [InvoiceController::class, 'printAll'])->name('invoices.printAll');
    Route::get('/invoices/export', function (\Illuminate\Http\Request $request) {
        $filters = $request->all();
        return Excel::download(new InvoicesExport($filters), 'الفواتير.xlsx');
    })->name('invoices.export');
    Route::get('/invoices/{invoice}/export-excel', [InvoiceController::class, 'exportExcel'])->name('invoices.exportExcel');

    Route::resource('/invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'downloadPDF'])->name('invoices.download');
    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::delete('/invoice-images/{image}', [InvoiceImageController::class, 'destroy'])
        ->name('invoice-images.destroy');

    Route::resource('parts', PartController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin-only routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
});


/*
|--------------------------------------------------------------------------
| Auth routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
