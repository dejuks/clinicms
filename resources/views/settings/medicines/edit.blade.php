<x-layout>

    <div class="container py-4">

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white">
                <h4 class="fw-bold mb-0">💊 Edit Medicine</h4>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('medicines.update', $medicine->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Medicine Name *</label>
                            <input type="text" name="medicine_name" class="form-control"
                                   value="{{ old('medicine_name', $medicine->medicine_name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Generic Name</label>
                            <input type="text" name="generic_name" class="form-control"
                                   value="{{ old('generic_name', $medicine->generic_name) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">-- None --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $medicine->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" class="form-control"
                                   value="{{ old('barcode', $medicine->barcode) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Batch Number</label>
                            <input type="text" name="batch_number" class="form-control"
                                   value="{{ old('batch_number', $medicine->batch_number) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Buying Price</label>
                            <input type="number" step="0.01" min="0" name="buying_price" class="form-control"
                                   value="{{ old('buying_price', $medicine->buying_price) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Selling Price *</label>
                            <input type="number" step="0.01" min="0" name="selling_price" class="form-control"
                                   value="{{ old('selling_price', $medicine->selling_price) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Current Stock</label>
                            <input type="number" class="form-control" value="{{ $medicine->stock_quantity }}" disabled>
                            <small class="text-muted">Use "Adjust Stock" below to change quantity</small>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Minimum Stock (low-stock alert)</label>
                            <input type="number" min="0" name="minimum_stock" class="form-control"
                                   value="{{ old('minimum_stock', $medicine->minimum_stock) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control"
                                   value="{{ old('expiry_date', optional($medicine->expiry_date)->format('Y-m-d')) }}">
                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Medicine</button>
                    </div>

                </form>

            </div>

        </div>

        {{-- STOCK ADJUSTMENT --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">📦 Adjust Stock</h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('medicines.adjustStock', $medicine->id) }}">
                    @csrf

                    <div class="row g-3 align-items-end">

                        <div class="col-md-3">
                            <label class="form-label">Movement Type</label>
                            <select name="movement_type" class="form-control" required>
                                <option value="IN">Restock (IN)</option>
                                <option value="OUT">Remove (OUT)</option>
                                <option value="EXPIRED">Expired</option>
                                <option value="ADJUSTMENT">Correction</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" min="1" name="quantity" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Reference #</label>
                            <input type="text" name="reference_number" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Notes</label>
                            <input type="text" name="notes" class="form-control">
                        </div>

                        <div class="col-md-1">
                            <button class="btn btn-primary w-100">Save</button>
                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layout>
