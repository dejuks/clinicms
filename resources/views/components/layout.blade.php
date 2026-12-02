<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <title>Niyana Medium Clinic</title>
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/font-awesome.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
    <script src="{{asset('assets/js/html5shiv.min.js')}}"></script>
    <script src="{{asset('assets/js/respond.min.js')}}"></script>
    <![endif]-->
    <style>
        .notification-item.unread {
            background-color: #e8f1ff;   /* light blue highlight */
            font-weight: 600;
            border-left: 4px solid #0d6efd;
        }

        .notification-item.read {
            background-color: #ffffff;
            opacity: 0.65;
            font-weight: 400;
        }
    </style>
</head>

<body>
<div class="main-wrapper">
    @include('components.header')
    @include('components.sidebar')
    <div class="page-wrapper">
        {{$slot}}

    </div>

</div>
<div class="sidebar-overlay" data-reff=""></div>
<script src="{{asset('assets/js/jquery-3.2.1.min.js')}}"></script>
<script src="{{asset('assets/js/popper.min.js')}}"></script>
<script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.slimscroll.js')}}"></script>
<script src="{{asset('assets/js/Chart.bundle.js')}}"></script>
<script src="{{asset('assets/js/chart.js')}}"></script>
<script src="{{asset('assets/js/app.js')}}"></script>
{{-- Bootstrap 5 served from this server (tabs, modals). Loading it from the internet failed on slow
     connections, which made the doctor tabs (Exam/History, Orders, Lab, Diagnosis) and Edit buttons dead. --}}
<script src="{{ asset('assets/js/bootstrap5.bundle.min.js') }}"></script>
<script>
    /* Stop double saving: after a form is submitted, its submit buttons are disabled
       (a double click created every order twice). Forms sent by JavaScript are not affected. */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        setTimeout(function () {
            if (e.defaultPrevented || form.hasAttribute('data-allow-resubmit')) return;
            form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]').forEach(function (b) {
                b.disabled = true;
                b.setAttribute('data-was-disabled', '1');
            });
            // re-enable after 8 s in case the page did not change (e.g. download)
            setTimeout(function () {
                form.querySelectorAll('[data-was-disabled]').forEach(function (b) { b.disabled = false; b.removeAttribute('data-was-disabled'); });
            }, 8000);
        }, 0);
    }, false);
</script>

@stack('scripts')
</body>


</html>
