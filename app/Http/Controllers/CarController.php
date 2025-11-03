<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
  public function search(Request $request)
    {
        $query = $request->query('query');

        $cars = Car::where('plate_number', 'like', "%{$query}%")
            ->orWhere('type', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'plate_number', 'type']);

        return response()->json($cars);
    }
    public function index(Request $request)
    {
        $q = $request->input('q');       // البحث حسب رقم السيارة
        $type = $request->input('type'); // فلترة حسب نوع السيارة

        $cars = Car::query()
            ->when($q, fn($query) => $query->where('plate_number', 'like', "%{$q}%"))
            ->when($type && $type !== 'all', fn($query) => $query->where('type', $type))
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('cars.index', compact('cars', 'q', 'type'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|unique:cars,plate_number',
            'type' => 'required|in:خفيفة,ثقيلة,رافعة'
        ]);

        Car::create($validated);

        return redirect()->route('cars.index')->with('success', 'تمت إضافة السيارة بنجاح.');
    }

    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'plate_number' => "required|unique:cars,plate_number,{$car->id}",
            'type' => 'required|in:خفيفة,ثقيلة,رافعة'
        ]);

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'تم تحديث بيانات السيارة بنجاح.');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return back()->with('success', 'تم حذف السيارة بنجاح.');
    }
}
