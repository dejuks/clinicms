<x-layout>

    <div class="container py-4">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white">
                <h4 class="fw-bold mb-0">💊 Add Medicine</h4>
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

                <form method="POST" action="{{ route('medicines.store') }}">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Medicine Name *</label>
                            <input type="text" name="medicine_name" class="form-control"
                                   value="{{ old('medicine_name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Generic Name</label>
                            <input type="text" name="generic_name" class="form-control"
                                   value="{{ old('generic_name') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">-- None --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Batch Number</label>
                            <input type="text" name="batch_number" class="form-control" value="{{ old('batch_number') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Buying Price</label>
                            <input type="number" step="0.01" min="0" name="buying_price" class="form-control"
                                   value="{{ old('buying_price', 0) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Selling Price *</label>
                            <input type="number" step="0.01" min="0" name="selling_price" class="form-control"
                                   value="{{ old('selling_price') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Opening Stock Quantity *</label>
                            <input type="number" min="0" name="stock_quantity" class="form-control"
                                   value="{{ old('stock_quantity', 0) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Minimum Stock (low-stock alert)</label>
                            <input type="number" min="0" name="minimum_stock" class="form-control"
                                   value="{{ old('minimum_stock', 0) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Medicine</button>
                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layout>
