{{-- resources/views/pharmacy/dashboard.blade.php --}}

<x-layout>

    <div class="content">

        <!-- Page Header -->
        <div class="row">
            <div class="col-sm-8">
                <h4 class="page-title">
                    Pharmacy Dashboard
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

            <!-- Total Medicines -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg2">
                        <i class="fa fa-medkit"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>540</h3>

                        <span class="widget-title2">
                            Medicines
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Issued Prescriptions -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg1">
                        <i class="fa fa-file-text"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>210</h3>

                        <span class="widget-title1">
                            Prescriptions
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Pending Dispensing -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg3">
                        <i class="fa fa-hourglass-half"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>35</h3>

                        <span class="widget-title3">
                            Pending Dispensing
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Charts -->
        <div class="row">

            <!-- Medicine Stock Trends -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Stock Trends</h4>

                            <span class="float-right">
                                <i class="fa fa-caret-up"></i>
                                Inventory updates
                            </span>

                        </div>

                        <canvas id="linegraph"></canvas>

                    </div>

                </div>

            </div>

            <!-- Pharmacy Activity -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Dispensing Status</h4>

                            <div class="float-right">

                                <ul class="chat-user-total">
                                    <li>
                                        <i class="fa fa-circle current-users"></i>
                                        Dispensed
                                    </li>

                                    <li>
                                        <i class="fa fa-circle old-users"></i>
                                        Pending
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
