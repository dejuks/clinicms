<li class="active">
    <a href="{{ url('/dashboard') }}">
        <i class="fa fa-dashboard"></i> <span>Dashboard</span>
    </a>
</li>

<!-- ================= PATIENT REGISTRATION + CASHIER ================= -->
<li class="menu-title">REGISTRATION & PAYMENT</li>

<li>
    <a href="{{ url('/patients/register') }}">
        <i class="fa fa-wheelchair"></i> <span>Patient Registration</span>
    </a>
</li>

<li>
    <a href="{{ url('/patients/checkin') }}">
        <i class="fa fa-sign-in"></i> <span>Reception / Check-In</span>
    </a>
</li>

<li>
    <a href="{{ url('/payments/registration') }}">
        <i class="fa fa-money"></i> <span>Registration Payment</span>
    </a>
</li>

<li>
    <a href="{{ url('/payments/service') }}">
        <i class="fa fa-credit-card"></i> <span>Service Payments</span>
    </a>
</li>

<li>
    <a href="{{ url('/receipts') }}">
        <i class="fa fa-file-text-o"></i> <span>Receipts</span>
    </a>
</li>
