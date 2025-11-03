<?php

namespace App\Http\Controllers;

use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $q = $request->input('q');
        $excluded = $request->input('excluded'); // قيمة: all / yes / no

        $parts = Part::query()
            ->when($q, fn($query) => $query->where('part_name', 'like', "%{$q}%"))
            ->when($excluded && $excluded !== 'all', function ($query) use ($excluded) {
                if ($excluded === 'yes') {
                    $query->where('is_excluded', true);
                } else if ($excluded === 'no') {
                    $query->where('is_excluded', false);
                }
            })
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('parts.index', compact('parts', 'q', 'excluded'));
    }


    public function create()
    {
        return view('parts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'part_name' => 'required|string|max:255|unique:parts,part_name',
            'is_excluded' => 'nullable|boolean'
        ]);

        $validated['is_excluded'] = $request->boolean('is_excluded');
        Part::create($validated);

        return redirect()->route('parts.index')->with('success', 'تمت إضافة القطعة بنجاح.');
    }

    public function edit(Part $part)
    {
        return view('parts.edit', compact('part'));
    }

    public function update(Request $request, Part $part)
    {
        $validated = $request->validate([
            'part_name' => "required|string|max:255|unique:parts,part_name,{$part->id}",
            'is_excluded' => 'nullable|boolean'
        ]);

        $validated['is_excluded'] = $request->boolean('is_excluded');
        $part->update($validated);

        return redirect()->route('parts.index')->with('success', 'تم تحديث القطعة بنجاح.');
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return back()->with('success', 'تم حذف القطعة بنجاح.');
    }
}
