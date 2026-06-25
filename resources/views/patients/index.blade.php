<x-layout>

    <div class="container-fluid mt-3">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Patients</h4>
                <small class="text-muted">Manage registered patients</small>
            </div>

            <a href="{{ route('patients.create') }}" class="btn btn-primary">
                Add Patient
            </a>

        </div>


        <!-- SEARCH + FILTER -->

        <div class="card mb-3 shadow-sm">

            <div class="card-body">

                <form method="GET" action="{{ route('patients.index') }}">

                    <div class="row">

                        <!-- Search -->

                        <div class="col-md-4">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search name, code, phone..."
                                value="{{ request('search') }}"
                            >

                        </div>


                        <!-- Gender -->

                        <div class="col-md-3">

                            <select name="gender" class="form-control">

                                <option value="">All Gender</option>

                                <option value="Male"
                                    {{ request('gender') == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>

                                <option value="Female"
                                    {{ request('gender') == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>

                            </select>

                        </div>


                        <!-- Search button -->

                        <div class="col-md-2">

                            <button class="btn btn-primary w-100">

                                <i class="fa fa-search"></i>

                                Search

                            </button>

                        </div>


                        <!-- Reset -->

                        <div class="col-md-2">

                            <a href="{{ route('patients.index') }}"
                               class="btn btn-secondary w-100">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>



        <!-- TABLE -->

        <div class="card shadow">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-striped table-hover mb-0 table-bordered">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Registered Date</th>
                            <th>Activation Status</th>
                            <th style="width: 160px;">Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($patients as $p)

                            <tr>

                                <!-- Pagination serial number -->

                                <td>

                                    {{
                                        ($patients->currentPage() - 1) * $patients->perPage()
                                        + $loop->iteration
                                    }}

                                </td>

                                <td>

                                    {{ $p->patient_code }}

                                </td>

                                <td>

                                    {{ $p->first_name }}
                                    {{ $p->middle_name }}
                                    {{ $p->last_name }}

                                </td>

                                <td>

                                    {{ $p->gender }}

                                </td>

                                <td>

                                    {{ $p->phone }}

                                </td>

                                <td>

                                    {{ $p->created_at->format('d M Y') }}

                                </td>
                                <td>

                                    @php
                                        $currentActivation = $p->currentActivation;

                                        $days = $p->last_activation_date
                                            ? \Carbon\Carbon::parse($p->last_activation_date)->diffInDays(now())
                                            : 0;
                                    @endphp


                                    {{-- PATIENT ALREADY ACTIVATED / WAITING IN QUEUE --}}
                                    @if($currentActivation)

                                        <span class="badge bg-primary">

            In Queue #{{ $currentActivation->queue_number }}

        </span>


                                        {{-- NO CURRENT ACTIVE QUEUE --}}
                                    @else

                                        {{-- FREE ACTIVATION --}}
                                        @if($days <= 15)

                                            <a href="{{ route('patients.activate.form',$p->id) }}"
                                               class="btn btn-success btn-sm">

                                                Activate

                                            </a>

                                            {{-- PAID REACTIVATION --}}
                                        @else

                                            <a href="{{ route('patients.reactivate.form',$p->id) }}"
                                               class="btn btn-warning btn-sm">

                                                Reactivate

                                            </a>

                                        @endif

                                    @endif


                                    {{-- HISTORY BUTTON ALWAYS --}}
                                    <a href="{{ route('patients.history',$p->id) }}"
                                       class="btn btn-info btn-sm mt-1">

                                        History

                                    </a>

                                </td>

                                <td>

                                    <!-- View -->

                                    <a href="{{ route('patients.show', $p->id) }}"
                                       class="btn btn-sm btn-outline-info">

                                        <i class="fa fa-eye"></i>

                                    </a>


                                    <!-- Edit -->

                                    <a href="{{ route('patients.edit', $p->id) }}"
                                       class="btn btn-sm btn-outline-secondary">

                                        <i class="fa fa-edit"></i>

                                    </a>


                                    <!-- Delete -->

                                    <form action="{{ route('patients.destroy', $p->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this patient?')"
                                        >

                                            <i class="fa fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center py-4 text-muted">

                                    No patients found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>



        <!-- PAGINATION -->

        @if($patients->hasPages())

            <div class="d-flex justify-content-between align-items-center mt-3">

                <div class="text-muted small">

                    Showing

                    {{ $patients->firstItem() }}

                    to

                    {{ $patients->lastItem() }}

                    of

                    {{ $patients->total() }}

                    patients

                </div>

                <div>

                    {{ $patients->links('pagination::bootstrap-5') }}

                </div>

            </div>

        @endif


    </div>

</x-layout>
