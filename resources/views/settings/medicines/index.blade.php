<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-1">💊 Medicine Inventory</h4>
                        <small class="text-muted">Manage medicines, stock levels and pricing</small>
                    </div>
                    <a href="{{ route('medicines.create') }}" class="btn btn-primary">
                        + Add Medicine
                    </a>
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('medicines.index') }}">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control"
                                   placeholder="Search name, generic name, barcode..."
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="category_id" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="form-check mt-2">
                                <input type="checkbox" name="low_stock" value="1" class="form-check-input"
                                       id="lowStock" {{ request('low_stock') ? 'checked' : '' }}>
                                <label class="form-check-label" for="lowStock">Low stock only</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">Filter</button>
                        </div>
                        <div class="col-md-1">
                            <a href="{{ route('medicines.index') }}" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">

                @if(session('success'))
                    <div class="alert alert-success m-3">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger m-3">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Generic</th>
                                <th>Buying Price</th>
                                <th>Selling Price</th>
                                <th>Stock</th>
                                <th>Expiry</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicines as $medicine)
                                <tr>
                                    <td class="fw-semibold">{{ $medicine->medicine_name }}</td>
                                    <td>{{ optional($medicine->category)->name ?? '-' }}</td>
                                    <td>{{ $medicine->generic_name ?? '-' }}</td>
                                    <td>{{ number_format($medicine->buying_price, 2) }}</td>
                                    <td>{{ number_format($medicine->selling_price, 2) }} ETB</td>
                                    <td>
                                        {{ $medicine->stock_quantity }}
                                        @if($medicine->isLowStock())
                                            <span class="badge bg-warning text-dark">Low</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($medicine->expiry_date)
                                            {{ $medicine->expiry_date->format('d M Y') }}
                                            @if($medicine->isExpired())
                                                <span class="badge bg-danger">Expired</span>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('medicines.edit', $medicine->id) }}"
                                           class="btn btn-sm btn-warning">Edit</a>

                                        <form method="POST" action="{{ route('medicines.destroy', $medicine->id) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Delete this medicine?')"
                                                    class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">No medicines found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="card-footer">
                {{ $medicines->links() }}
            </div>

        </div>

    </div>

</x-layout>
