<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use App\Models\Service;
use App\Models\LabCategory;
use Illuminate\Http\Request;

class LabTestController extends Controller
{
    public function index(Request $request)
    {
        $tests = LabTest::with([

            'category',
            'service'

        ])
            ->when($request->search, function ($query) use ($request) {

                $query->where('name', 'like', '%' . $request->search . '%');

            })
            ->latest()
            ->paginate(10);

        return view(
            'settings.lab-tests.index',
            compact('tests')
        );
    }


    public function create()
    {
        $categories = LabCategory::where(
            'active',
            true
        )->get();

        $services = Service::where(
            'is_active',
            true
        )->get();

        return view(
            'settings.lab-tests.create',
            compact(
                'categories',
                'services'
            )
        );
    }


    public function store(Request $request)
    {
        $request->validate([

            'lab_category_id' => 'required',
            'service_id' => 'required',
            'name' => 'required'

        ]);

        LabTest::create([

            'lab_category_id' => $request->lab_category_id,
            'service_id' => $request->service_id,
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->active ? 1 : 0,
            'sort_order' => $request->sort_order ?? 0

        ]);

        return redirect()
            ->route('lab-tests.index')
            ->with(
                'success',
                'Created successfully'
            );
    }


    public function edit($id)
    {
        $test = LabTest::findOrFail($id);

        $categories = LabCategory::where(
            'active',
            true
        )->get();

        $services = Service::where(
            'is_active',
            true
        )->get();

        return view(
            'lab-tests.edit',
            compact(
                'test',
                'categories',
                'services'
            )
        );
    }


    public function update(Request $request, $id)
    {
        $test = LabTest::findOrFail($id);

        $test->update([

            'lab_category_id' => $request->lab_category_id,
            'service_id' => $request->service_id,
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->active ? 1 : 0,
            'sort_order' => $request->sort_order

        ]);

        return redirect()
            ->route('lab-tests.index')
            ->with(
                'success',
                'Updated successfully'
            );
    }


    public function destroy($id)
    {
        LabTest::findOrFail($id)->delete();

        return redirect()
            ->route('lab-tests.index')
            ->with(
                'success',
                'Deleted successfully'
            );
    }
}
