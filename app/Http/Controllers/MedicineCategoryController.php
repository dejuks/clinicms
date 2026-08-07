<?php

namespace App\Http\Controllers;

use App\Models\MedicineCategory;
use Illuminate\Http\Request;

class MedicineCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = MedicineCategory::withCount('medicines')

            ->when($request->search, function ($query) use ($request) {

                $query->where('name', 'like', '%' . $request->search . '%');

            })

            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'settings.medicine-categories.index',
            compact('categories')
        );
    }

    public function create()
    {
        return view('settings.medicine-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|unique:medicine_categories,name',

        ]);

        MedicineCategory::create([

            'name' => $request->name,

        ]);

        return redirect()
            ->route('medicine-categories.index')
            ->with(
                'success',
                'Category created successfully.'
            );
    }

    public function edit($id)
    {
        $category = MedicineCategory::findOrFail($id);

        return view(
            'settings.medicine-categories.edit',
            compact('category')
        );
    }

    public function update(Request $request, $id)
    {
        $category = MedicineCategory::findOrFail($id);

        $request->validate([

            'name' => 'required|string|unique:medicine_categories,name,' . $category->id,

        ]);

        $category->update([

            'name' => $request->name,

        ]);

        return redirect()
            ->route('medicine-categories.index')
            ->with(
                'success',
                'Category updated successfully.'
            );
    }

    public function destroy($id)
    {
        MedicineCategory::findOrFail($id)->delete();

        return redirect()
            ->route('medicine-categories.index')
            ->with(
                'success',
                'Category deleted successfully.'
            );
    }
}
