<x-layout>

    <div class="container-fluid mt-3">

        <!-- ========================= -->
        <!-- HEADER -->
        <!-- ========================= -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Patients</h4>
                <small class="text-muted">Manage registered patients</small>
            </div>

            <a href="{{ route('patients.create') }}" class="btn btn-primary">
                Add Patient
            </a>

        </div>

        <!-- ========================= -->
        <!-- TABLE -->
        <!-- ========================= -->
        <div class="card">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-striped table-hover mb-0">

                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th style="width: 160px;">Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        @forelse($patients as $p)

                            <tr>
                                <td>{{
    $loop->iteration
}}</td>

                                <td>{{ $p->patient_code }}</td>

                                <td>
                                    {{ $p->first_name }} {{ $p->last_name }}
                                </td>

                                <td>{{ $p->gender }}</td>

                                <td>{{ $p->phone }}</td>

                                <td>

                                    <a href="{{ route('patients.show', $p->id) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="View">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    <a href="{{ route('patients.edit', $p->id) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('patients.destroy', $p->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete"
                                                onclick="return confirm('Delete this patient?')">

                                            <i class="fa fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    No patients found
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- ========================= -->
        <!-- PAGINATION (BOOTSTRAP ONLY) -->
        <!-- ========================= -->
        @if($patients->hasPages())

            <div class="d-flex justify-content-between align-items-center mt-3">

                <div class="text-muted small">
                    Showing {{ $patients->firstItem() }}
                    to {{ $patients->lastItem() }}
                    of {{ $patients->total() }} patients
                </div>

                <div>
                    {{ $patients->links('pagination::bootstrap-5') }}
                </div>

            </div>

        @endif

    </div>

</x-layout>
