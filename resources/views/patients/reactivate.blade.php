<x-layout>
    <div class="container py-4">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Patient Reactivation Payment</h4>
            </div>

            <div class="card-body">

                <table class="table table-sm table-bordered mb-4">
                    <tr>
                        <th style="width: 200px;">Patient</th>
                        <td>{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</td>
                    </tr>
                    <tr>
                        <th>Code</th>
                        <td>{{ $patient->patient_code }}</td>
                    </tr>
                    <tr>
                        <th>Gender / Age</th>
                        <td>{{ $patient->gender }} / {{ $patient->age ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $patient->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Last visit</th>
                        <td>
                            @if($lastVisit)
                                {{ $lastVisit->format('d M Y') }}
                                ({{ $lastVisit->diffForHumans() }})
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </table>

                <form method="POST"
                      action="{{ route('patients.reactivate.submit',$patient->id) }}">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Reactivation fee</label>
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="amount"
                               class="form-control"
                               value="{{ old('amount', $service->price ?? '') }}"
                               required>
                        <small class="text-muted">
                            An invoice is created and you are taken to the payment page.
                        </small>
                    </div>

                    <button class="btn btn-primary">
                        Pay &amp; Reactivate
                    </button>

                    <a href="{{ route('patients.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>
            </div>
        </div>
    </div>
</x-layout>
