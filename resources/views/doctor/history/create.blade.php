<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-info text-white">

                <h4>

                    History & Physical Examination

                </h4>

                <small>

                    {{ $encounter->patient->first_name }}

                    {{ $encounter->patient->last_name }}

                </small>

            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="{{ route(

'doctor.history.store',

$encounter->id

) }}"
                >

                    @csrf

                    <table class="table table-bordered">

                        <tr>

                            <th width="30%">

                                History Notes

                            </th>

                            <td>

<textarea
    name="history_notes"
    rows="6"
    class="form-control"
>

{{ old(

'history_notes',

optional(
$encounter->history
)->history_notes

) }}

</textarea>

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Allergies

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="allergies"
                                    class="form-control"
                                    value="{{ old(

'allergies',

optional(
$encounter->history
)->allergies

) }}"
                                >

                            </td>

                        </tr>

                        <tr class="table-light">

                            <th colspan="2">

                                Physical Examination

                            </th>

                        </tr>

                        <tr>

                            <th>

                                General Appearance

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="general_appearance"
                                    class="form-control"
                                    value="{{ optional(
$encounter->history
)->general_appearance }}"
                                >

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Lymphoglandular System

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="lymphoglandular_system"
                                    class="form-control"
                                    value="{{ optional(
$encounter->history
)->lymphoglandular_system }}"
                                >

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Respiratory System

                            </th>

                            <td>

<textarea
    name="respiratory_system"
    class="form-control"
    rows="2"
>{{ optional(
$encounter->history
)->respiratory_system }}</textarea>

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Cardiovascular System

                            </th>

                            <td>

<textarea
    name="cardiovascular_system"
    class="form-control"
    rows="2"
>{{ optional(
$encounter->history
)->cardiovascular_system }}</textarea>

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Abdomen & Pelvis

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="abdomen_pelvis"
                                    class="form-control"
                                    value="{{ optional(
$encounter->history
)->abdomen_pelvis }}"
                                >

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Genitourinary System

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="genitourinary_system"
                                    class="form-control"
                                    value="{{ optional(
$encounter->history
)->genitourinary_system }}"
                                >

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Musculoskeletal System

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="musculoskeletal_system"
                                    class="form-control"
                                    value="{{ optional(
$encounter->history
)->musculoskeletal_system }}"
                                >

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Integumentary System

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="integumentary_system"
                                    class="form-control"
                                    value="{{ optional(
$encounter->history
)->integumentary_system }}"
                                >

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Nervous System

                            </th>

                            <td>

                                <input
                                    type="text"
                                    name="nervous_system"
                                    class="form-control"
                                    value="{{ optional(
$encounter->history
)->nervous_system }}"
                                >

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Plan

                            </th>

                            <td>

<textarea
    name="plan"
    rows="4"
    class="form-control"
>{{ optional(
$encounter->history
)->plan }}</textarea>

                            </td>

                        </tr>

                    </table>

                    <div class="text-end">

                        <button
                            class="btn btn-success"
                        >

                            Save Examination

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layout>
