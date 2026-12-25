<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header
bg-success text-white">

                <h4>

                    Lab Request Details

                </h4>

            </div>

            <div class="card-body">

                <h5>

                    Patient:

                    {{ $labRequest->patient?->first_name }}

                    {{ $labRequest->patient?->middle_name }} {{ $labRequest->patient?->last_name }}

                </h5>

                <hr>

                <h6>

                    Requested Tests

                </h6>

                <ul>

                    @foreach(
                    $labRequest->items
                    as $item
                    )

                        <li>

                            {{ $item->labTest?->name }}

                        </li>

                    @endforeach

                </ul>

                <hr>

                <h6>

                    Results

                </h6>

                @if(
                $labRequest->results->count()
                )

                    @foreach(
                    $labRequest->results
                    as $result
                    )

                        <div
                            class="alert alert-light"
                        >

                            <strong>

                                Result:

                            </strong>

                            {{ $result->result }}

                            <br>

                            Unit:

                            {{ $result->unit }}

                            <br>

                            Range:

                            {{ $result->reference_range }}

                        </div>

                    @endforeach

                @else

                    <p>

                        No results yet.

                    </p>

                @endif

            </div>

        </div>

    </div>

</x-layout>
