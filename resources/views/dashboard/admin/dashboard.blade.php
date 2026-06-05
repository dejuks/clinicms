{{-- resources/views/admin/dashboard.blade.php --}}

<x-layout>
        <div class="content">

            <!-- Page Header -->
            <div class="row">
                <div class="col-sm-8">
                    <h4 class="page-title">
                        Admin Dashboard
                    </h4>
                </div>

                <div class="col-sm-4 text-right">
                    <h5>
                        Welcome,
                        {{ auth()->user()->username }}
                    </h5>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="row">

                <!-- Total Patients -->
                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                    <div class="dash-widget">

                        <span class="dash-widget-bg2">
                            <i class="fa fa-wheelchair"></i>
                        </span>

                        <div class="dash-widget-info text-right">

                            <h3>1,250</h3>

                            <span class="widget-title2">
                                Patients
                                <i class="fa fa-check"></i>
                            </span>

                        </div>

                    </div>

                </div>

                <!-- Doctors -->
                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                    <div class="dash-widget">

                        <span class="dash-widget-bg1">
                            <i class="fa fa-user-md"></i>
                        </span>

                        <div class="dash-widget-info text-right">

                            <h3>32</h3>

                            <span class="widget-title1">
                                Doctors
                                <i class="fa fa-check"></i>
                            </span>

                        </div>

                    </div>

                </div>

                <!-- Appointments -->
                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                    <div class="dash-widget">

                        <span class="dash-widget-bg3">
                            <i class="fa fa-calendar"></i>
                        </span>

                        <div class="dash-widget-info text-right">

                            <h3>86</h3>

                            <span class="widget-title3">
                                Appointments
                                <i class="fa fa-check"></i>
                            </span>

                        </div>

                    </div>

                </div>


            </div>

            <!-- Charts -->
            <div class="row">

                <!-- Patient Statistics -->
                <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                    <div class="card">

                        <div class="card-body">

                            <div class="chart-title">

                                <h4>Patient Statistics</h4>

                                <span class="float-right">
                                    <i class="fa fa-caret-up"></i>
                                    15% Higher than Last Month
                                </span>

                            </div>

                            <canvas id="linegraph"></canvas>

                        </div>

                    </div>

                </div>

                <!-- Department Statistics -->
                <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                    <div class="card">

                        <div class="card-body">

                            <div class="chart-title">

                                <h4>Department Statistics</h4>

                                <div class="float-right">

                                    <ul class="chat-user-total">
                                        <li>
                                            <i class="fa fa-circle current-users"></i>
                                            OPD
                                        </li>

                                        <li>
                                            <i class="fa fa-circle old-users"></i>
                                            IPD
                                        </li>
                                    </ul>

                                </div>

                            </div>

                            <canvas id="bargraph"></canvas>

                        </div>

                    </div>

                </div>

            </div>

        </div>

</x-layout>
