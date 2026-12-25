<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::when($request->search, function ($query) use ($request) {

            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('category', 'like', '%' . $request->search . '%');

        })
            ->latest()
            ->paginate(10);

        return view(
            'settings.services.index',
            compact('services')
        );
    }


    public function create()
    {
        return view('settings.services.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'served_by' => 'nullable|in:nurse,laboratory',
        ]);

        Service::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'served_by' => $request->category === 'quick_service'
                ? ($request->served_by ?: Service::guessServedBy($request->name))
                : null,
            'is_active' => $request->is_active ? 1 : 0
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', 'Service created successfully');
    }


    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return view(
            'settings.services.edit',
            compact('service')
        );
    }


    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'served_by' => 'nullable|in:nurse,laboratory',
        ]);

        $service->update([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'served_by' => $request->category === 'quick_service'
                ? ($request->served_by ?: Service::guessServedBy($request->name))
                : null,
            'is_active' => $request->is_active ? 1 : 0
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', 'Service updated');
    }


    public function destroy($id)
    {
        Service::findOrFail($id)->delete();

        return redirect()
            ->route('settings.services.index')
            ->with('success', 'Service deleted');
    }
}
