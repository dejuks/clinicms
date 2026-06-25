<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niyana Medium Clinic</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/logo-dark.jpg') }}">
    <link rel="stylesheet" href="{{ asset('niyana_web/last/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('niyana_web/last/css/flexslider.css') }}">
    <link rel="stylesheet" href="{{ asset('niyana_web/last/css/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('niyana_web/last/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('niyana_web/last/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('niyana_web/last/css/font-icon.css') }}">
    <link rel="stylesheet" href="{{ asset('niyana_web/last/css/animate.min.css') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">

<style>
    #header{
        position:fixed;
        top:0;
        left:0;
        width:100%;
        z-index:1000;
        padding:18px 0;
        background:rgba(255,255,255,.92);
        backdrop-filter:blur(14px);
        box-shadow:0 5px 20px rgba(0,0,0,.06);
    }

    .navbar-wrapper{
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    /* LOGO */

    .logo{
        display:flex;
        align-items:center;
        gap:12px;
        text-decoration:none;
    }

    .logo img{
        width:55px;
        height:55px;
        border-radius:12px;
        object-fit:cover;
    }

    .logo-text{
        display:flex;
        flex-direction:column;
    }

    .logo-text span{
        font-size:22px;
        font-weight:800;
        color:#dc2626;
        line-height:1;
    }

    .logo-text small{
        color:#64748b;
        font-size:13px;
    }

    /* NAVIGATION */

    .primary-nav{
        display:flex;
        align-items:center;
        gap:35px;
        margin:0;
        padding:0;
        list-style:none;
    }

    .primary-nav li a{
        text-decoration:none;
        color:#1e293b;
        font-weight:600;
        font-size:15px;
        position:relative;
        transition:.3s;
    }

    /* hover underline */

    .primary-nav li a::after{
        content:"";
        position:absolute;
        left:0;
        bottom:-6px;
        width:0%;
        height:2px;
        background:#dc2626;
        transition:.3s;
    }

    .primary-nav li a:hover{
        color:#dc2626;
    }

    .primary-nav li a:hover::after{
        width:100%;
    }

    /* LOGIN BUTTON */

    .login-btn{
        background:linear-gradient(135deg,#dc2626,#ef4444);
        color:white !important;
        padding:11px 22px;
        border-radius:40px;
        box-shadow:0 5px 15px rgba(220,38,38,.3);
    }

    .login-btn::after{
        display:none !important;
    }

    .login-btn:hover{
        transform:translateY(-2px);
        color:white !important;
    }

    /* MOBILE */

    @media(max-width:768px){

        .navbar-wrapper{
            flex-direction:column;
            gap:20px;
        }

        .primary-nav{
            flex-wrap:wrap;
            justify-content:center;
            gap:18px;
        }

        .logo-text span{
            font-size:18px;
        }

    }
    .services-section{
        padding:100px 0;
        background:#f4f8fc;
    }

    .section-title{
        text-align:center;
        margin-bottom:60px;
    }

    .section-title span{
        color:#0d6efd;
        font-weight:700;
        letter-spacing:2px;
    }

    .section-title h2{
        font-size:42px;
        font-weight:800;
        margin:12px 0;
        color:#1f2937;
    }

    .section-title p{
        color:#6b7280;
        max-width:600px;
        margin:auto;
    }

    .services-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
        gap:25px;
    }

    .service-card{
        padding:35px 30px;
        border-radius:22px;
        color:white;
        transition:.35s ease;
        min-height:230px;
        box-shadow:0 10px 30px rgba(0,0,0,.08);
    }

    .service-card:hover{
        transform:translateY(-10px);
    }

    .service-card .icon{
        width:65px;
        height:65px;
        background:rgba(255,255,255,.18);
        border-radius:18px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:30px;
        margin-bottom:20px;
    }

    .service-card h4{
        font-size:22px;
        font-weight:700;
        margin-bottom:15px;
        color:#fff;
    }

    .service-card p{
        color:rgba(255,255,255,.92);
        line-height:1.7;
        font-size:15px;
    }

    /* Better background colors */

    .blue{
        background:#2563eb;
    }

    .red{
        background:#ef4444;
    }

    .purple{
        background:#7c3aed;
    }

    .green{
        background:#16a34a;
    }

    .orange{
        background:#ea580c;
    }

    .darkblue{
        background:#1d4ed8;
    }

    .pink{
        background:#db2777;
    }

    .cyan{
        background:#0891b2;
    }

    .violet{
        background:#6d28d9;
    }

    @media(max-width:768px){
        .section-title h2{
            font-size:32px;
        }
    }

    .gallery-section{
        padding:100px 0;
        background:#f8fafc;
    }

    .section-title{
        text-align:center;
        margin-bottom:60px;
    }

    .section-title span{
        color:#dc2626;
        font-weight:700;
        letter-spacing:2px;
        font-size:14px;
    }

    .section-title h2{
        font-size:42px;
        font-weight:800;
        margin:15px 0;
        color:#1f2937;
    }

    .section-title p{
        max-width:600px;
        margin:auto;
        color:#64748b;
        line-height:1.7;
    }

    .gallery-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
        gap:25px;
    }

    .gallery-card{
        position:relative;
        overflow:hidden;
        border-radius:20px;
        box-shadow:0 10px 30px rgba(0,0,0,.08);
        cursor:pointer;
    }

    .gallery-card img{
        width:100%;
        height:320px;
        object-fit:cover;
        transition:all .5s ease;
        display:block;
    }

    .gallery-card:hover img{
        transform:scale(1.1);
    }

    .overlay{
        position:absolute;
        inset:0;
        background:linear-gradient(
            to top,
            rgba(0,0,0,.75),
            rgba(0,0,0,.15)
        );
        display:flex;
        align-items:flex-end;
        padding:25px;
        opacity:0;
        transition:.4s;
    }

    .gallery-card:hover .overlay{
        opacity:1;
    }

    .overlay h5{
        color:white;
        font-size:20px;
        font-weight:700;
        margin:0;
    }

    /* mobile */

    @media(max-width:768px){

        .section-title h2{
            font-size:32px;
        }

        .gallery-card img{
            height:250px;
        }

    }
    .team-section{
        padding:100px 0;
        background:linear-gradient(to right,#f8fafc,#eef6ff);
    }

    .section-title{
        text-align:center;
        margin-bottom:60px;
    }

    .section-title span{
        color:#dc2626;
        font-weight:700;
        letter-spacing:2px;
        font-size:14px;
    }

    .section-title h2{
        font-size:42px;
        font-weight:800;
        color:#1f2937;
        margin:12px 0;
    }

    .section-title p{
        max-width:650px;
        margin:auto;
        color:#64748b;
        line-height:1.7;
    }

    .team-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
        gap:30px;
    }

    .team-card{
        background:white;
        border-radius:25px;
        padding:35px 25px;
        text-align:center;
        box-shadow:0 12px 35px rgba(0,0,0,.08);
        transition:.35s ease;
    }

    .team-card:hover{
        transform:translateY(-12px);
    }

    .team-image{
        width:130px;
        height:130px;
        margin:auto;
        margin-bottom:20px;
        border-radius:50%;
        overflow:hidden;
        border:5px solid #f1f5f9;
    }

    .team-image img{
        width:100%;
        height:100%;
        object-fit:cover;
    }

    .team-content h4{
        font-size:22px;
        font-weight:700;
        color:#1e293b;
        margin-bottom:12px;
    }

    .role{
        padding:8px 18px;
        border-radius:30px;
        color:white;
        font-size:14px;
        font-weight:600;
        display:inline-block;
    }

    /* Different colors */

    .doctor{
        background:#2563eb;
    }

    .manager{
        background:#7c3aed;
    }

    .cashier{
        background:#dc2626;
    }

    .lab{
        background:#16a34a;
    }

    /* mobile */

    @media(max-width:768px){

        .section-title h2{
            font-size:32px;
        }

        .team-card{
            padding:25px 20px;
        }

    }
    /* ========================= */
    /* FOOTER */
    /* ========================= */

    .clinic-footer{
        background: linear-gradient(135deg,#0d2f4f,#0b5ed7);
        color: white;
        padding-top: 70px;
        margin-top: 80px;
    }

    .footer-box{
        margin-bottom: 30px;
    }

    .footer-box h3{
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
    }

    .footer-box h3::after{
        content:"";
        width:50px;
        height:3px;
        background:#ffcc00;
        color: white;
        position:absolute;
        left:0;
        bottom:-8px;

    }

    .footer-box p{
        color:#e9f2ff;
        line-height: 1.8;
        font-size:15px;
    }

    /* Links */

    .footer-links{
        list-style:none;
        padding:0;
    }

    .footer-links li{
        margin-bottom:12px;
    }

    .footer-links a{
        color:white;
        text-decoration:none;
        transition:0.3s;
        font-size:15px;
    }

    .footer-links a:hover{
        color:#ffcc00;
        padding-left:6px;
    }

    /* Developer */

    .developer-name{
        color:#ffcc00;
        font-weight:700;
        margin-top:15px;
        margin-bottom:10px;
    }

    /* Social */

    .social-links{
        margin-top:20px;
    }

    .social-links a{
        width:40px;
        height:40px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        background:rgba(255,255,255,0.15);
        border-radius:50%;
        margin-right:10px;
        color:white;
        text-decoration:none;
        transition:0.3s;
    }

    .social-links a:hover{
        background:#ffcc00;
        color:#222;
        transform:translateY(-3px);
    }

    /* Bottom */

    .footer-bottom{
        margin-top:40px;
        border-top:1px solid rgba(255,255,255,0.15);
        padding:20px 0;
        text-align:center;
        background:rgba(0,0,0,0.15);
    }

    .footer-bottom p{
        margin:5px 0;
        font-size:14px;
    }

    .footer-bottom span{
        color:#ffcc00;
        font-weight:700;
    }


    /* Mobile */

    @media(max-width:768px){

        .footer-box{
            text-align:center;
        }

        .footer-box h3::after{
            left:50%;
            transform:translateX(-50%);
        }
    }

    .call-center-section{
        padding:100px 0;
        background:linear-gradient(
            135deg,
            #0f4c81,
            #0d6efd
        );
        color:white;
    }

    .call-content h2{
        font-size:48px;
        font-weight:800;
        line-height:1.2;
        margin-bottom:20px;
    }

    .call-content h2 span{
        color:#ffd54f;
    }

    .call-content p{
        font-size:17px;
        line-height:1.8;
        opacity:.95;
    }

    .section-badge{
        display:inline-block;
        background:#ffffff20;
        padding:10px 20px;
        border-radius:30px;
        margin-bottom:20px;
        font-weight:600;
    }

    .working-hours{
        margin-top:25px;
        font-size:18px;
        font-weight:700;
        color:#ffd54f;
    }

    .call-box{
        background:#fff;
        border-radius:25px;
        padding:40px;
        box-shadow:0 15px 40px rgba(0,0,0,.2);
    }

    .call-header{
        text-align:center;
        color:#0d6efd;
        font-size:26px;
        font-weight:800;
        margin-bottom:25px;
    }

    .call-header i{
        margin-right:10px;
    }

    .call-number{
        display:block;
        background:#f8fafc;
        color:#0f172a;
        text-decoration:none;
        text-align:center;
        font-size:24px;
        font-weight:700;
        padding:18px;
        border-radius:15px;
        margin-bottom:15px;
        transition:.3s;
        border-left:5px solid #0d6efd;
    }

    .call-number:hover{
        background:#0d6efd;
        color:white;
        transform:translateY(-3px);
    }

    .call-note{
        text-align:center;
        margin-top:20px;
        color:#64748b;
        line-height:1.7;
    }

    @media(max-width:768px){

        .call-content{
            text-align:center;
            margin-bottom:40px;
        }

        .call-content h2{
            font-size:34px;
        }

        .call-number{
            font-size:20px;
        }

    }

    .why-choose-section{
        padding:100px 0;
        background:#f8fafc;
    }

    .section-header{
        text-align:center;
        margin-bottom:60px;
    }

    .section-header span{
        color:#dc2626;
        font-weight:700;
        letter-spacing:2px;
    }

    .section-header h2{
        font-size:42px;
        font-weight:800;
        color:#1f2937;
        margin:15px 0;
    }

    .section-header p{
        max-width:700px;
        margin:auto;
        color:#64748b;
    }

    .why-card{
        background:white;
        padding:35px 25px;
        border-radius:20px;
        text-align:center;
        margin-bottom:30px;
        box-shadow:0 10px 30px rgba(0,0,0,.08);
        transition:.3s;
        height:100%;
    }

    .why-card:hover{
        transform:translateY(-10px);
    }

    .why-card .icon{
        font-size:50px;
        margin-bottom:15px;
    }

    .why-card h4{
        font-weight:700;
        color:#0d6efd;
        margin-bottom:15px;
    }

    .why-card p{
        color:#64748b;
        line-height:1.7;
    }

    .clinic-info{
        margin-top:70px;
    }

    .clinic-info h3{
        font-size:32px;
        font-weight:800;
        margin-bottom:20px;
        color:#1f2937;
    }

    .clinic-info p{
        color:#64748b;
        line-height:1.8;
    }

    .clinic-info ul{
        list-style:none;
        padding:0;
    }

    .clinic-info ul li{
        padding:8px 0;
        font-weight:600;
        color:#334155;
    }
    .clinic-info img{
        width:100%;
        height:500px; /* adjust as needed */
        object-fit:cover;
        border-radius:20px;
    }
    @media(max-width:768px){

        .section-header h2{
            font-size:32px;
        }

        .clinic-info{
            text-align:center;
        }
    }
</style>
</head>
<body>
<header id="header">

    <div class="container">

        <div class="navbar-wrapper">

            <!-- LOGO -->
            <a class="logo" href="/">

                <img src="{{ asset('logo.jpg') }}">

                <div class="logo-text">
                    <span>Niyana</span>
                    <small>Medium Clinic</small>
                </div>

            </a>


            <!-- NAVIGATION -->
            <nav class="navigation">

                <ul class="primary-nav">

                    <li><a href="#banner">Home</a></li>

                    <li><a href="#services">Services</a></li>

                    <li><a href="#about">About</a></li>

                    <li><a href="#gallery">Gallery</a></li>

                    <li><a href="#teams">Team</a></li>

                    <li>
                        <a href="{{ route('login') }}" class="login-btn">
                            Login
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </div>

</header>
<section id="banner">
    <div class="slider-banner">
        <div data-lazy-background="{{ asset('niyana_web/last/images/slides/services.png') }}">
        </div>
        <div data-lazy-background="{{ asset('niyana_web/last/images/slides/dr-yusuf.png') }}">
            <h3>Our Services</h3>
        </div>
        <div data-lazy-background="{{ asset('niyana_web/last/images/slides/2.jpg') }}">
            <h3>Niyana Medium Clinic</h3>
        </div>
    </div>
</section>
<section id="intro" class="call-center-section">
    <div class="container">

        <div class="row align-items-center">

            <!-- Left -->
            <div class="col-lg-6">

                <div class="call-content">

                    <span class="section-badge">
                        24/7 Healthcare Support
                    </span>

                    <h2 style="color:white">
                        Welcome to
                        <span style="color:white">Niyana Medium Clinic</span>
                    </h2>

                    <p style="color:white">
                        We provide quality healthcare services with experienced
                        doctors, modern facilities, and emergency medical support.
                        Our call center is available 24 hours a day to assist
                        patients and families.
                    </p>

                    <div class="working-hours">
                        <i class="fa fa-clock-o"></i>
                        Open 24 Hours • 7 Days a Week
                    </div>

                </div>

            </div>

            <!-- Right -->
            <div class="col-lg-6">

                <div class="call-box">

                    <div class="call-header">
                        <i class="fa fa-phone"></i>
                        Emergency & Call Center
                    </div>

                    <a href="tel:+251912304620" class="call-number">
                        +251 912 304 620
                    </a>

                    <a href="tel:+251799127799" class="call-number">
                        +251 799 127 799
                    </a>

                    <a href="tel:0222128586" class="call-number">
                        0222 12 85 86
                    </a>

                    <div class="call-note">
                        Call us anytime for appointments,
                        emergency consultation and medical support.
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<section class="services-section">

    <div class="container">

        <div class="section-title">
            <span>OUR SERVICES</span>
            <h2>Healthcare Services We Provide</h2>
            <p>
                Trusted healthcare solutions with experienced specialists and modern technology.
            </p>
        </div>

        <div class="services-grid">

            <div class="service-card blue">
                <div class="icon">🩺</div>
                <h4>Internal Medicine</h4>
                <p>Diagnosis and treatment for adult medical conditions.</p>
            </div>

            <div class="service-card red">
                <div class="icon">👶</div>
                <h4>Pediatric Care</h4>
                <p>Special healthcare support for infants and children.</p>
            </div>

            <div class="service-card purple">
                <div class="icon">🤰</div>
                <h4>Gynecology</h4>
                <p>Women health and pregnancy monitoring services.</p>
            </div>

            <div class="service-card green">
                <div class="icon">🏥</div>
                <h4>Minor Surgery</h4>
                <p>Safe outpatient procedures by skilled professionals.</p>
            </div>

            <div class="service-card orange">
                <div class="icon">👂</div>
                <h4>ENT Treatment</h4>
                <p>Complete ear, nose and throat medical services.</p>
            </div>

            <div class="service-card darkblue">
                <div class="icon">🦷</div>
                <h4>Dental Care</h4>
                <p>Dental treatment, checkup and oral health support.</p>
            </div>

            <div class="service-card pink">
                <div class="icon">❤️</div>
                <h4>ANC Follow-Up</h4>
                <p>Professional prenatal care for healthy pregnancy.</p>
            </div>

            <div class="service-card cyan">
                <div class="icon">🧪</div>
                <h4>Laboratory Tests</h4>
                <p>Accurate modern laboratory investigations.</p>
            </div>

            <div class="service-card violet">
                <div class="icon">📡</div>
                <h4>Ultrasound Scan</h4>
                <p>Advanced imaging for diagnosis and monitoring.</p>
            </div>

        </div>

    </div>

</section>

<section id="about" class="why-choose-section">

    <div class="container">

        <div class="section-header">
            <span>WHY CHOOSE US</span>
            <h2>Why Choose Niyana Medium Clinic?</h2>
            <p>
                Delivering trusted, accessible, and patient-centered healthcare
                services in Adama, Oromia, Ethiopia.
            </p>
        </div>

        <div class="row">

            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="icon">🏥</div>
                    <h4>Comprehensive Care</h4>
                    <p>
                        Multiple healthcare services under one roof,
                        from consultation to diagnosis and treatment.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="icon">👨‍⚕️</div>
                    <h4>Experienced Team</h4>
                    <p>
                        Skilled doctors and healthcare professionals
                        committed to quality patient care.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="icon">⏰</div>
                    <h4>Open 24/7</h4>
                    <p>
                        Emergency and medical services available
                        around the clock every day.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="icon">🩺</div>
                    <h4>Modern Diagnostics</h4>
                    <p>
                        Advanced laboratory investigations and
                        ultrasound examinations.
                    </p>
                </div>
            </div>

        </div>

        <div class="clinic-info">

            <div class="row align-items-center">

                <div class="col-lg-6">
                    <img src="{{ asset('niyana_web/images/nimage/all_banner.jpg') }}"
                         class="img-fluid rounded shadow">
                </div>

                <div class="col-lg-6">

                    <h3>Your Trusted Healthcare Partner</h3>

                    <p>
                        Niyana Medium Clinic is dedicated to providing
                        affordable, accessible, and high-quality healthcare
                        services to the people of Adama and surrounding areas.
                    </p>

                    <ul>
                        <li>✓ Internal Medicine</li>
                        <li>✓ Pediatric Care</li>
                        <li>✓ Gynecology & ANC Follow-Up</li>
                        <li>✓ Dental Treatment</li>
                        <li>✓ Laboratory Investigation</li>
                        <li>✓ Ultrasound Examination</li>
                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>

<section id="gallery" class="gallery-section">

    <div class="container">

        <div class="section-title">
            <span>OUR GALLERY</span>
            <h2>Inside Niyana Clinic</h2>
            <p>
                Explore our modern facilities, professional environment,
                and healthcare excellence.
            </p>
        </div>

        <div class="gallery-grid">

            <div class="gallery-card">
                <img src="{{ asset('niyana_web/images/nimage/all_banner.jpg') }}">
                <div class="overlay">
                    <h5>Clinic Building</h5>
                </div>
            </div>

            <div class="gallery-card">
                <img src="{{ asset('niyana_web/images/nimage/banner.jpg') }}">
                <div class="overlay">
                    <h5>Reception Area</h5>
                </div>
            </div>

            <div class="gallery-card">
                <img src="{{ asset('niyana_web/images/nimage/dr.jpg') }}">
                <div class="overlay">
                    <h5>Professional Doctors</h5>
                </div>
            </div>

            <div class="gallery-card">
                <img src="{{ asset('niyana_web/images/nimage/banner2.jpg') }}">
                <div class="overlay">
                    <h5>Modern Equipment</h5>
                </div>
            </div>

        </div>

    </div>

</section>

<section id="teams" class="team-section">

    <div class="container">

        <div class="section-title">
            <span>OUR TEAM</span>
            <h2>Meet Our Medical Experts</h2>
            <p>
                Dedicated professionals committed to delivering exceptional healthcare services.
            </p>
        </div>

        <div class="team-grid">

{{--            <div class="team-card">--}}
{{--                <div class="team-image">--}}
{{--                    <img src="{{ asset('niyana_web/images/profile.png') }}">--}}
{{--                </div>--}}

{{--                <div class="team-content">--}}
{{--                    <h4>Dr Yusuf Abdela</h4>--}}
{{--                    <span class="role doctor">Doctor</span>--}}
{{--                </div>--}}
{{--            </div>--}}

            <div class="team-card">
                <div class="team-image">
                    <img src="{{ asset('niyana_web/images/nimage/manager.jpg') }}">
                </div>

                <div class="team-content">
                    <h4>Dr Muhaba Ibrahim</h4>
                    <span class="role manager">Manager</span>
                </div>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="{{ asset('niyana_web/last/images/casher.png') }}">
                </div>

                <div class="team-content">
                    <h4>Sister Amina Jemal</h4>
                    <span class="role cashier">Cashier</span>
                </div>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="{{ asset('niyana_web/last/images/team-1.jpg') }}">
                </div>

                <div class="team-content">
                    <h4>Enat Abera</h4>
                    <span class="role lab">Lab Technician</span>
                </div>
            </div>

        </div>

    </div>

</section>

<footer id="footer" class="clinic-footer">

    <div class="container">

        <div class="row">

            <!-- Clinic Info -->
            <div class="col-md-6 footer-box">

                <h3 style="color: white">Niyana Medium Clinic (NMC)</h3>

                <p>
                    Providing trusted healthcare services with professional
                    doctors, modern laboratory facilities, and quality patient care.
                </p>

                <div class="footer-contact">
                    <p>📍 Adama Oromia , Ethiopia</p>
                    <p>📞 +251 912304620</p>
                    <p>✉ info@niyanaclinic.com</p>
                </div>

            </div>


            <!-- Quick Links -->
            <div class="col-md-6 footer-box">

                <h3 style="color: white">Quick Links</h3>

                <ul class="footer-links">

                    <li><a href="#banner">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#teams">Our Team</a></li>
                    <li><a href="{{ route('login') }}">Login</a></li>

                </ul>

            </div>


            <!-- Developer -->


        </div>

    </div>


    <!-- Bottom Footer -->

    <div class="footer-bottom">

        <div class="container">

            <p style="color: white">
                © {{ date('Y') }} Niyana Medium Clinic (NMC). All Rights Reserved.
            </p>

            <p >
                Developed by
                <span>Future Software Solutions</span>
            </p>

        </div>

    </div>

</footer>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>

<script src="{{ asset('niyana_web/last/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('niyana_web/last/js/jquery.flexslider-min.js') }}"></script>
<script src="{{ asset('niyana_web/last/js/jquery.fancybox.pack.js') }}"></script>
<script src="{{ asset('niyana_web/last/js/modernizr.js') }}"></script>
<script src="{{ asset('niyana_web/last/js/main.js') }}"></script>
<script src="{{ asset('niyana_web/last/js/jquery.contact.js') }}"></script>
<script src="{{ asset('niyana_web/last/js/jquery.devrama.slider.min-0.9.4.js') }}"></script>

<script>
    $(function () {
        $('.slider-banner').DrSlider({
            transition: 'fade',
            showNavigation: false,
            progressColor: "#03A9F4"
        });
    });
</script>

</body>
</html>
