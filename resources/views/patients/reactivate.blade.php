<x-layout>

    <div class="container py-4">

        <div class="card">

            <div class="card-header bg-warning">

                <h4>Patient Reactivation Payment</h4>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('patients.reactivate.submit',$patient->id) }}">

                    @csrf

                    <div class="mb-3">

                        <label>Amount</label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               required>

                    </div>

                    <button class="btn btn-primary">

                        Pay & Reactivate

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
