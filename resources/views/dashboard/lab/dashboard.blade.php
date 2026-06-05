{{-- resources/views/lab/dashboard.blade.php --}}

<x-layout>

    <div class="content">

        <!-- Page Header -->
        <div class="row">
            <div class="col-sm-8">
                <h4 class="page-title">
                    Laboratory Dashboard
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

            <!-- Total Tests -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg2">
                        <i class="fa fa-flask"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>320</h3>

                        <span class="widget-title2">
                            Lab Tests
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Pending Tests -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg1">
                        <i class="fa fa-hourglass-half"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>58</h3>

                        <span class="widget-title1">
                            Pending Tests
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Completed Tests -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg3">
                        <i class="fa fa-check-circle"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>262</h3>

                        <span class="widget-title3">
                            Completed Tests
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Charts -->
        <div class="row">

            <!-- Test Trends -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Test Trends</h4>

                            <span class="float-right">
                                <i class="fa fa-caret-up"></i>
                                Increased lab activity
                            </span>

                        </div>

                        <canvas id="linegraph"></canvas>

                    </div>

                </div>

            </div>

            <!-- Test Status -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Test Status</h4>

                            <div class="float-right">

                                <ul class="chat-user-total">
                                    <li>
                                        <i class="fa fa-circle current-users"></i>
                                        Completed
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
