<?php

namespace App\Http\Controllers;

use App\Models\LabCategory;
use Illuminate\Http\Request;

class LabCategoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST + SEARCH + PAGINATION
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $categories = LabCategory::when(
            $request->search,
            function ($query) use ($request) {
                $query->where(
                    'name',
                    'like',
                    '%' . $request->search . '%'
                );
            }
        )
            ->latest()
            ->paginate(10);

        return view(
            'settings.category.index',
            compact('categories')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE PAGE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('settings.category.create');
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'active' => 'nullable',
            'sort_order' => 'nullable|integer'

        ]);

        LabCategory::create([

            'name' => $request->name,
            'icon' => $request->icon,
            'description' => $request->description,
            'active' => $request->has('active'),
            'sort_order' => $request->sort_order ?? 0

        ]);

        return redirect()
            ->route('lab-categories.index')
            ->with(
                'success',
                'Category created successfully'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT PAGE
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $category = LabCategory::findOrFail($id);

        return view(
            'settings.category.edit',
            compact('category')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([

            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer'

        ]);

        $category = LabCategory::findOrFail($id);

        $category->update([

            'name' => $request->name,
            'icon' => $request->icon,
            'description' => $request->description,
            'active' => $request->has('active'),
            'sort_order' => $request->sort_order ?? 0

        ]);

        return redirect()
            ->route('lab-categories.index')
            ->with(
                'success',
                'Category updated successfully'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $category = LabCategory::findOrFail($id);

        $category->delete();

        return back()->with(
            'success',
            'Category deleted successfully'
        );
    }
}
