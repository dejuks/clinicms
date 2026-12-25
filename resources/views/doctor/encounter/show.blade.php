<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header">

                <h4>

                    Encounter Summary

                </h4>

            </div>

            <div class="card-body">

                <h5>

                    Patient:

                    {{ $encounter->patient?->first_name }}

                    {{ $encounter->patient?->middle_name }} {{ $encounter->patient?->last_name }}

                </h5>

                <hr>

                <p>

                    Doctor:

                    Dr.

                    {{ $encounter->doctor?->first_name }}

                </p>

                <p>

                    Visit Date:

                    {{ $encounter->visit_date }}

                </p>

                <p>

                    Chief Complaint:

                    {{ $encounter->chief_complaint }}

                </p>

                @if(
                $encounter->history
                )

                    <hr>

                    <h5>

                        Patient History

                    </h5>

                    <p>

                        HPI:

                        {{ $encounter->history
                        ->history_present_illness }}

                    </p>

                @endif

            </div>

        </div>

    </div>

</x-layout>
