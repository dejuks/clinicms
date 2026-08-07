<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $medicines = Medicine::with('category')

            ->when($request->search, function ($query) use ($request) {

                $query->where('medicine_name', 'like', '%' . $request->search . '%')
                    ->orWhere('generic_name', 'like', '%' . $request->search . '%')
                    ->orWhere('barcode', 'like', '%' . $request->search . '%');

            })

            ->when($request->category_id, function ($query) use ($request) {

                $query->where('category_id', $request->category_id);

            })

            ->when($request->low_stock, function ($query) {

                $query->whereColumn('stock_quantity', '<=', 'minimum_stock');

            })

            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = MedicineCategory::orderBy('name')->get();

        return view(
            'settings.medicines.index',
            compact(
                'medicines',
                'categories'
            )
        );
    }

    public function create()
    {
        $categories = MedicineCategory::orderBy('name')->get();

        return view(
            'settings.medicines.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'medicine_name' => 'required|string',
            'category_id' => 'nullable|exists:medicine_categories,id',
            'selling_price' => 'required|numeric|min:0',
            'buying_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'minimum_stock' => 'nullable|integer|min:0',

        ]);

        DB::beginTransaction();

        try {

            $medicine = Medicine::create([

                'category_id' => $request->category_id,
                'medicine_name' => $request->medicine_name,
                'generic_name' => $request->generic_name,
                'barcode' => $request->barcode,
                'batch_number' => $request->batch_number,
                'buying_price' => $request->buying_price ?? 0,
                'selling_price' => $request->selling_price,
                'stock_quantity' => $request->stock_quantity,
                'minimum_stock' => $request->minimum_stock ?? 0,
                'expiry_date' => $request->expiry_date,

            ]);

            if ($request->stock_quantity > 0) {

                StockMovement::create([

                    'medicine_id' => $medicine->id,
                    'movement_type' => 'IN',
                    'quantity' => $request->stock_quantity,
                    'reference_number' => 'INITIAL-STOCK',
                    'notes' => 'Initial stock on medicine creation.',
                    'created_by' => auth()->id(),

                ]);
            }

            DB::commit();

            return redirect()
                ->route('medicines.index')
                ->with(
                    'success',
                    'Medicine added successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            )->withInput();
        }
    }

    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);

        $categories = MedicineCategory::orderBy('name')->get();

        return view(
            'settings.medicines.edit',
            compact(
                'medicine',
                'categories'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $request->validate([

            'medicine_name' => 'required|string',
            'category_id' => 'nullable|exists:medicine_categories,id',
            'selling_price' => 'required|numeric|min:0',
            'buying_price' => 'nullable|numeric|min:0',
            'minimum_stock' => 'nullable|integer|min:0',

        ]);

        $medicine->update([

            'category_id' => $request->category_id,
            'medicine_name' => $request->medicine_name,
            'generic_name' => $request->generic_name,
            'barcode' => $request->barcode,
            'batch_number' => $request->batch_number,
            'buying_price' => $request->buying_price ?? 0,
            'selling_price' => $request->selling_price,
            'minimum_stock' => $request->minimum_stock ?? 0,
            'expiry_date' => $request->expiry_date,

        ]);

        return redirect()
            ->route('medicines.index')
            ->with(
                'success',
                'Medicine updated successfully.'
            );
    }

    public function destroy($id)
    {
        Medicine::findOrFail($id)->delete();

        return redirect()
            ->route('medicines.index')
            ->with(
                'success',
                'Medicine deleted successfully.'
            );
    }

    /**
     * Adjust stock (restock or manual correction) for a medicine.
     */
    public function adjustStock(Request $request, $id)
    {
        $request->validate([

            'movement_type' => 'required|in:IN,OUT,ADJUSTMENT,EXPIRED',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',

        ]);

        $medicine = Medicine::findOrFail($id);

        DB::beginTransaction();

        try {

            if (in_array($request->movement_type, ['OUT', 'EXPIRED'])) {

                if ($medicine->stock_quantity < $request->quantity) {

                    throw new \Exception('Not enough stock to remove that quantity.');

                }

                $medicine->decrement('stock_quantity', $request->quantity);

            } else {

                $medicine->increment('stock_quantity', $request->quantity);

            }

            StockMovement::create([

                'medicine_id' => $medicine->id,
                'movement_type' => $request->movement_type,
                'quantity' => $request->quantity,
                'reference_number' => $request->reference_number,
                'notes' => $request->notes,
                'created_by' => auth()->id(),

            ]);

            DB::commit();

            return back()->with(
                'success',
                'Stock updated successfully.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}
