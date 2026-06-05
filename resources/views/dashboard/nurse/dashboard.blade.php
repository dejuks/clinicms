{{-- resources/views/nurse/dashboard.blade.php --}}

<x-layout>

    <div class="content">

        <!-- Page Header -->
        <div class="row">
            <div class="col-sm-8">
                <h4 class="page-title">
                    Nurse Dashboard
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

            <!-- Assigned Patients -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg2">
                        <i class="fa fa-bed"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>85</h3>

                        <span class="widget-title2">
                            Assigned Patients
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Ward Patients -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg1">
                        <i class="fa fa-hospital-o"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>40</h3>

                        <span class="widget-title1">
                            Ward Patients
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Pending Care Tasks -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg3">
                        <i class="fa fa-heartbeat"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>22</h3>

                        <span class="widget-title3">
                            Pending Care Tasks
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Charts -->
        <div class="row">

            <!-- Patient Monitoring -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Patient Monitoring</h4>

                            <span class="float-right">
                                <i class="fa fa-caret-up"></i>
                                Stable vital records
                            </span>

                        </div>

                        <canvas id="linegraph"></canvas>

                    </div>

                </div>

            </div>

            <!-- Ward Activity -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Ward Activity</h4>

                            <div class="float-right">

                                <ul class="chat-user-total">
                                    <li>
                                        <i class="fa fa-circle current-users"></i>
                                        Active
                                    </li>

                                    <li>
                                        <i class="fa fa-circle old-users"></i>
                                        Resting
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
