<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UTeM Micro-Credential Application and Management System">

    <title>MAMC | UTeM Micro-Credential</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>

        /* ========================================
           GLOBAL STYLES
        ======================================== */

        :root {
            --primary: #214a85;
            --navy: #173762;
            --dark-navy: #122b4d;
            --gold: #e8c77e;
            --light: #f3f6fb;
            --white: #ffffff;
            --text: #243247;
            --muted: #64748b;
            --border: #dce3ed;

            /* Micro-Credential Category Colours */
            --umc-color: #2563eb;
            --umc-light: #eff6ff;

            --samc-color: #059669;
            --samc-light: #ecfdf5;

            --mce-color: #d97706;
            --mce-light: #fffbeb;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background-color: var(--white);
            margin: 0;
            line-height: 1.7;
        }

        .section-padding {
            padding: 80px 0;
        }

        .section-title {
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 20px;
        }

        .section-subtitle {
            color: var(--muted);
            max-width: 750px;
            margin: 0 auto 40px;
        }

        .section-label {
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* ========================================
           NAVIGATION BAR
        ======================================== */

        .navbar {
            padding: 15px 0;
            background-color: var(--white);
        }

        .navbar-brand {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-name {
            color: var(--primary);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .navbar .nav-link {
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
        }

        .navbar .nav-link:hover {
            color: var(--primary);
        }

        /* ========================================
           BUTTONS
        ======================================== */

        .btn {
            border-radius: 7px;
            font-weight: 600;
            padding: 10px 22px;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--navy);
            border-color: var(--navy);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: var(--white);
        }

        .btn-gold {
            background-color: var(--gold);
            border-color: var(--gold);
            color: var(--navy);
            font-weight: 600;
        }

        .btn-gold:hover {
            background-color: #d9b66c;
            border-color: #d9b66c;
            color: var(--navy);
        }

        /* ========================================
           HERO SECTION
        ======================================== */

        .hero {
            background: linear-gradient(
                135deg,
                var(--dark-navy),
                var(--primary)
            );

            color: var(--white);
            padding: 110px 20px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
            top: -150px;
            right: -100px;
            pointer-events: none;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
            bottom: -180px;
            left: -100px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            color: var(--gold);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .hero-title {
            font-size: clamp(32px, 5vw, 54px);
            font-weight: 800;
            line-height: 1.2;
            max-width: 950px;
            margin: 25px auto;
        }

        .hero-description {
            color: #dbe6f5;
            font-size: 18px;
            max-width: 750px;
            margin: 0 auto 35px;
        }

        /* ========================================
           ABOUT SECTION
        ======================================== */

        .about-description {
            color: var(--muted);
            font-size: 17px;
            max-width: 850px;
            margin: 0 auto 20px;
        }

        .feature-card {
            padding: 25px 15px;
            height: 100%;
        }

        .feature-icon {
            width: 65px;
            height: 65px;
            background-color: #eaf0f8;
            color: var(--primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
        }

        .feature-card h5 {
            color: var(--navy);
            font-weight: 700;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* ========================================
           MICRO-CREDENTIAL CATEGORY SECTION
        ======================================== */

        .categories-section {
            background-color: var(--light);
        }

        /* UMC - Royal Blue */
        .umc-card {
            --mc-color: var(--umc-color);
            --mc-light: var(--umc-light);
            --mc-shadow: rgba(37, 99, 235, 0.15);
        }

        /* SAMC - Emerald Green */
        .samc-card {
            --mc-color: var(--samc-color);
            --mc-light: var(--samc-light);
            --mc-shadow: rgba(5, 150, 105, 0.15);
        }

        /* MCE - Amber Gold */
        .mce-card {
            --mc-color: var(--mce-color);
            --mc-light: var(--mce-light);
            --mc-shadow: rgba(217, 119, 6, 0.15);
        }

        .mc-card {
            background-color: var(--white);
            border: 1px solid var(--border);
            border-top: 5px solid var(--mc-color, var(--primary));
            border-radius: 12px;
            height: 100%;
            transition: transform 0.25s,
                        box-shadow 0.25s;
        }

        .mc-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px
                        var(--mc-shadow, rgba(23, 55, 98, 0.10));
        }

        .mc-card .card-body {
            padding: 30px;
        }

        .mc-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background-color: var(--mc-light, #eaf0f8);
            color: var(--mc-color, var(--primary));
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .mc-code {
            font-size: 32px;
            font-weight: 800;
            color: var(--mc-color, var(--primary));
            margin-bottom: 8px;
        }

        .mc-name {
            color: var(--navy);
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .mc-description {
            color: var(--muted);
            font-size: 15px;
        }

        .mc-details {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .mc-details li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 14px;
        }

        .mc-details i {
            color: var(--mc-color, var(--primary));
            flex-shrink: 0;
        }

        .mc-card hr {
            border-color: var(--mc-color, var(--primary));
            opacity: 0.2;
        }

        /* ========================================
           COMPARISON TABLE
        ======================================== */

        .comparison-wrapper {
            background-color: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .comparison-table {
            margin-bottom: 0;
            min-width: 750px;
        }

        .comparison-table thead th {
            background-color: var(--navy);
            color: var(--white);
            padding: 18px;
            border: none;
            font-size: 15px;
        }

        .comparison-table tbody th {
            background-color: #f3f6fb;
            color: var(--navy);
            font-weight: 600;
            min-width: 180px;
        }

        .comparison-table td,
        .comparison-table tbody th {
            padding: 18px;
            vertical-align: middle;
            font-size: 14px;
            border-color: var(--border);
        }

        /* UMC Comparison Column */
        .comparison-table thead th:nth-child(2) {
            background-color: var(--umc-color);
        }

        .comparison-table tbody td:nth-child(2) {
            background-color: var(--umc-light);
        }

        /* SAMC Comparison Column */
        .comparison-table thead th:nth-child(3) {
            background-color: var(--samc-color);
            color: #ffffff;
        }

        .comparison-table tbody td:nth-child(3) {
            background-color: var(--samc-light);
        }

        /* MCE Comparison Column */
        .comparison-table thead th:nth-child(4) {
            background-color: var(--mce-color);
            color: #172033;
        }

        .comparison-table tbody td:nth-child(4) {
            background-color: var(--mce-light);
        }

        .information-note {
            background-color: #edf3fb;
            border-left: 4px solid var(--primary);
            border-radius: 5px;
            padding: 20px;
            color: var(--navy);
            font-size: 14px;
        }

        /* ========================================
           APPLICATION PROCESS
        ======================================== */

        .process-section {
            background-color: var(--light);
        }

        .process-card {
            text-align: center;
            padding: 25px 15px;
            height: 100%;
        }

        .step-number {
            width: 32px;
            height: 32px;
            background-color: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            margin: 0 auto 15px;
        }

        .process-icon {
            font-size: 38px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .process-card h5 {
            color: var(--navy);
            font-weight: 700;
        }

        .process-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* ========================================
           RESOURCES SECTION
        ======================================== */

        .resource-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 30px;
            background-color: var(--white);
            height: 100%;
        }

        .resource-icon {
            font-size: 35px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .resource-card h5 {
            color: var(--navy);
            font-weight: 700;
        }

        .resource-card p {
            color: var(--muted);
            font-size: 15px;
        }

        /* ========================================
           CALL TO ACTION
        ======================================== */

        .cta-section {
            background: linear-gradient(
                135deg,
                var(--navy),
                var(--primary)
            );

            color: var(--white);
            padding: 65px 20px;
        }

        .cta-section p {
            color: #dbe6f5;
            max-width: 650px;
            margin: 15px auto 25px;
        }

        /* ========================================
           FOOTER
        ======================================== */

        footer {
            background-color: var(--dark-navy);
            color: #c6d4e6;
            padding: 50px 0 20px;
        }

        .footer-brand {
            font-size: 28px;
            font-weight: 800;
            color: var(--white);
        }

        .footer-heading {
            color: var(--white);
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer-description {
            font-size: 14px;
            max-width: 400px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #c6d4e6;
            text-decoration: none;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.2);
            margin: 30px 0 20px;
        }

        .copyright {
            font-size: 13px;
            color: #aabbd0;
        }

        /* ========================================
           RESPONSIVE DESIGN
        ======================================== */

        @media (max-width: 991px) {

            .navbar-collapse {
                padding-top: 20px;
            }

            .navbar-nav {
                align-items: stretch !important;
            }

            .navbar-nav .btn {
                width: 100%;
            }
        }

        @media (max-width: 767px) {

            .hero {
                padding: 75px 15px;
            }

            .hero-description {
                font-size: 16px;
            }

            .section-padding {
                padding: 50px 0;
            }

            .mc-card .card-body {
                padding: 25px;
            }

            .brand-subtitle {
                font-size: 9px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            html {
                scroll-behavior: auto;
            }

            .mc-card {
                transition: none;
            }

            .mc-card:hover {
                transform: none;
            }
        }

    </style>

</head>

<body>

    <!-- ========================================
         NAVIGATION BAR
    ========================================= -->

    <nav class="navbar navbar-expand-lg shadow-sm sticky-top">

        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">

                <span class="brand-name">MAMC</span>

                <span class="brand-subtitle">
                    Universiti Teknikal Malaysia Melaka
                </span>

            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-3">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#categories">
                            MC Categories
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#process">
                            Application Process
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#resources">
                            Resources
                        </a>
                    </li>

                    @auth

                        <li class="nav-item">

                            <a href="{{ route('dashboard') }}"
                               class="btn btn-primary">

                                <i class="bi bi-grid me-1"></i>
                                Dashboard

                            </a>

                        </li>

                    @else

                        <li class="nav-item">

                            <a href="{{ route('login') }}"
                               class="btn btn-outline-primary">

                                Login

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('register') }}"
                               class="btn btn-primary">

                                Register

                            </a>

                        </li>

                    @endauth

                </ul>

            </div>

        </div>

    </nav>

    <main>

        <!-- ========================================
             HERO SECTION
        ========================================= -->

        <section class="hero text-center">

            <div class="container hero-content">

                <span class="hero-label">
                    Welcome to MAMC
                </span>

                <h1 class="hero-title">

                    UTeM Micro-Credential Application
                    &amp; Management System

                </h1>

                <p class="hero-description">

                    A centralised platform designed to streamline
                    the development, submission, review and
                    management of Micro-Credential applications
                    at Universiti Teknikal Malaysia Melaka.

                </p>

                <div class="d-flex flex-wrap justify-content-center gap-3">

                    @auth

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-gold btn-lg">

                            Go to Dashboard
                            <i class="bi bi-arrow-right ms-2"></i>

                        </a>

                    @else

                        <a href="{{ route('register') }}"
                           class="btn btn-gold btn-lg">

                            Get Started
                            <i class="bi bi-arrow-right ms-2"></i>

                        </a>

                    @endauth

                    <a href="#about"
                       class="btn btn-outline-light btn-lg">

                        Learn More

                    </a>

                </div>

            </div>

        </section>

        <!-- ========================================
             ABOUT MICRO-CREDENTIAL
        ========================================= -->

        <section id="about" class="section-padding">

            <div class="container text-center">

                <span class="section-label">
                    Introduction
                </span>

                <h2 class="section-title mt-2">
                    What is a Micro-Credential?
                </h2>

                <p class="about-description">

                    A Micro-Credential (MC) recognises the
                    achievement of specific knowledge, skills
                    or competencies through focused learning
                    experiences supported by defined learning
                    outcomes, learning activities and
                    appropriate assessments.

                </p>

                <p class="about-description">

                    Micro-Credentials at UTeM provide flexible
                    learning opportunities for students,
                    graduates, professionals, industry and
                    the wider community, supporting lifelong
                    learning and competency development.

                </p>

                <div class="row g-4 mt-4">

                    <!-- Flexible Learning -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>

                            <h5>Flexible Learning</h5>

                            <p>
                                Focused learning opportunities
                                that address specific learning needs.
                            </p>

                        </div>

                    </div>

                    <!-- Lifelong Learning -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="bi bi-book"></i>
                            </div>

                            <h5>Lifelong Learning</h5>

                            <p>
                                Continuous acquisition of knowledge
                                and competencies throughout life.
                            </p>

                        </div>

                    </div>

                    <!-- Upskilling and Reskilling -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>

                            <h5>Upskilling &amp; Reskilling</h5>

                            <p>
                                Development of new skills and
                                enhancement of existing competencies.
                            </p>

                        </div>

                    </div>

                    <!-- Professional Development -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="bi bi-briefcase"></i>
                            </div>

                            <h5>Professional Development</h5>

                            <p>
                                Learning aligned with professional,
                                career and industry requirements.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ========================================
             MICRO-CREDENTIAL CATEGORIES
        ========================================= -->

        <section id="categories"
                 class="categories-section section-padding">

            <div class="container">

                <div class="text-center">

                    <span class="section-label">
                        Explore the Categories
                    </span>

                    <h2 class="section-title mt-2">
                        Micro-Credential Categories
                    </h2>

                    <p class="section-subtitle">

                        UTeM classifies Micro-Credentials into
                        three categories based on their origin,
                        learning structure, academic relationship
                        and intended recognition.

                    </p>

                </div>

                <div class="row g-4">

                    <!-- ============================
                         UMC CARD - ROYAL BLUE
                    ============================= -->

                    <div class="col-md-6 col-lg-4">

                        <div class="card mc-card umc-card">

                            <div class="card-body">

                                <div class="mc-icon">
                                    <i class="bi bi-mortarboard"></i>
                                </div>

                                <h3 class="mc-code">UMC</h3>

                                <h4 class="mc-name">
                                    Unbundled Micro-Credential
                                </h4>

                                <p class="mc-description">

                                    Micro-Credentials derived from
                                    credit-bearing courses within
                                    UTeM academic programmes that
                                    meet the required accreditation
                                    status.

                                </p>

                                <hr>

                                <ul class="mc-details">

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Derived from credit-bearing
                                            academic courses.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Maintains a relationship
                                            with the parent course
                                            and programme.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Learning outcomes aligned
                                            with the parent course.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Student Learning Time based
                                            on the unbundling model
                                            and parent course.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Potential academic credit
                                            recognition, subject to
                                            applicable requirements.
                                        </span>
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                    <!-- ============================
                         SAMC CARD - EMERALD GREEN
                    ============================= -->

                    <div class="col-md-6 col-lg-4">

                        <div class="card mc-card samc-card">

                            <div class="card-body">

                                <div class="mc-icon">
                                    <i class="bi bi-journal-bookmark"></i>
                                </div>

                                <h3 class="mc-code">SAMC</h3>

                                <h4 class="mc-name">
                                    Stand-alone Micro-Credential
                                </h4>

                                <p class="mc-description">

                                    Independently developed learning
                                    offerings that are not official
                                    components of accredited UTeM
                                    academic programmes.

                                </p>

                                <hr>

                                <ul class="mc-details">

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Developed as an independent
                                            learning offering.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Minimum 40 hours of Student
                                            Learning Time (SLT).
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Independent learning outcomes,
                                            content and assessments.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Supports academic, professional
                                            and industry competency
                                            development.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Quality Verification (QV) is
                                            required when academic credit
                                            and MQF level recognition
                                            are sought.
                                        </span>
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                    <!-- ============================
                         MCE CARD - AMBER GOLD
                    ============================= -->

                    <div class="col-md-6 col-lg-4">

                        <div class="card mc-card mce-card">

                            <div class="card-body">

                                <div class="mc-icon">
                                    <i class="bi bi-briefcase"></i>
                                </div>

                                <h3 class="mc-code">MCE</h3>

                                <h4 class="mc-name">
                                    Executive Micro-Credential
                                </h4>

                                <p class="mc-description">

                                    Short-term, non-credit learning
                                    focused on professional development,
                                    upskilling, reskilling, industry
                                    competencies and personal development.

                                </p>

                                <hr>

                                <ul class="mc-details">

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Short-term learning opportunities.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Less than 40 hours of Student
                                            Learning Time (SLT).
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Focused on specific professional
                                            or personal competencies.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Subject to UTeM internal
                                            quality assurance.
                                        </span>
                                    </li>

                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>
                                            Does not carry academic credit.
                                        </span>
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ========================================
             CATEGORY COMPARISON TABLE
        ========================================= -->

        <section id="comparison" class="section-padding">

            <div class="container">

                <div class="text-center">

                    <span class="section-label">
                        Understanding the Differences
                    </span>

                    <h2 class="section-title mt-2">
                        Micro-Credential Category Comparison
                    </h2>

                    <p class="section-subtitle">

                        Compare the main characteristics of
                        UMC, SAMC and MCE to understand the
                        appropriate category for a proposed
                        Micro-Credential.

                    </p>

                </div>

                <div class="comparison-wrapper shadow-sm">

                    <div class="table-responsive">

                        <table class="table comparison-table">

                            <thead>

                                <tr>
                                    <th scope="col">Criteria</th>
                                    <th scope="col">UMC</th>
                                    <th scope="col">SAMC</th>
                                    <th scope="col">MCE</th>
                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <th scope="row">Origin</th>

                                    <td>
                                        Credit-bearing academic course
                                    </td>

                                    <td>
                                        Independent learning offering
                                    </td>

                                    <td>
                                        Short-term independent learning
                                    </td>

                                </tr>

                                <tr>

                                    <th scope="row">
                                        Academic Programme Relationship
                                    </th>

                                    <td>
                                        Official component of
                                        the parent programme
                                    </td>

                                    <td>
                                        Not an official programme component
                                    </td>

                                    <td>
                                        No programme relationship required
                                    </td>

                                </tr>

                                <tr>

                                    <th scope="row">
                                        Student Learning Time (SLT)
                                    </th>

                                    <td>
                                        Based on the unbundling
                                        model and parent course
                                    </td>

                                    <td>At least 40 hours</td>

                                    <td>Less than 40 hours</td>

                                </tr>

                                <tr>

                                    <th scope="row">
                                        Academic Status
                                    </th>

                                    <td>
                                        Related to a credit-bearing course
                                    </td>

                                    <td>
                                        Subject to relevant recognition
                                        and QV requirements
                                    </td>

                                    <td>Non-credit</td>

                                </tr>

                                <tr>

                                    <th scope="row">
                                        Quality Assurance
                                    </th>

                                    <td>
                                        Parent programme quality assurance
                                    </td>

                                    <td>
                                        Quality assurance and
                                        QV where applicable
                                    </td>

                                    <td>
                                        UTeM internal quality assurance
                                    </td>

                                </tr>

                                <tr>

                                    <th scope="row">
                                        Quality Verification (QV)
                                    </th>

                                    <td>Not applicable</td>

                                    <td>
                                        Required when academic credit
                                        and MQF level recognition
                                        are sought
                                    </td>

                                    <td>Not applicable</td>

                                </tr>

                                <tr>

                                    <th scope="row">
                                        Academic Credit Potential
                                    </th>

                                    <td>
                                        Subject to applicable requirements
                                    </td>

                                    <td>
                                        Subject to QV and
                                        applicable requirements
                                    </td>

                                    <td>No academic credit</td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

                <div class="information-note mt-4">

                    <div class="d-flex gap-3">

                        <i class="bi bi-info-circle-fill fs-5"></i>

                        <div>

                            <strong>Important Information</strong>

                            <p class="mb-0 mt-1">

                                Completion of a Micro-Credential
                                does not automatically confer
                                academic credit, MQF level
                                recognition or eligibility for
                                credit transfer. Recognition is
                                subject to the relevant requirements
                                and approval processes.

                            </p>

                        </div>

                    </div>

                </div>

                <p class="text-muted small text-center mt-4">

                    Reference: UTeM Micro-Credential Guidelines,
                    Version 1.0, 18 September 2026.

                </p>

            </div>

        </section>

        <!-- ========================================
             APPLICATION PROCESS
        ========================================= -->

        <section id="process"
                 class="process-section section-padding">

            <div class="container">

                <div class="text-center">

                    <span class="section-label">
                        Getting Started
                    </span>

                    <h2 class="section-title mt-2">
                        How MAMC Works
                    </h2>

                    <p class="section-subtitle">

                        A centralised application management
                        platform for Micro-Credential Developers
                        and CODL administrators.

                    </p>

                </div>

                <div class="row g-4">

                    <!-- STEP 1 -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="process-card">

                            <div class="step-number">1</div>

                            <div class="process-icon">
                                <i class="bi bi-person-plus"></i>
                            </div>

                            <h5>Create an Account</h5>

                            <p>
                                Register as a Developer to access
                                the application management system.
                            </p>

                        </div>

                    </div>

                    <!-- STEP 2 -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="process-card">

                            <div class="step-number">2</div>

                            <div class="process-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <h5>Submit Application</h5>

                            <p>
                                Select the appropriate Micro-Credential
                                category and complete the required
                                application information.
                            </p>

                        </div>

                    </div>

                    <!-- STEP 3 -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="process-card">

                            <div class="step-number">3</div>

                            <div class="process-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>

                            <h5>CODL Review</h5>

                            <p>
                                Submitted applications undergo
                                the relevant review and
                                approval processes.
                            </p>

                        </div>

                    </div>

                    <!-- STEP 4 -->

                    <div class="col-sm-6 col-lg-3">

                        <div class="process-card">

                            <div class="step-number">4</div>

                            <div class="process-icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>

                            <h5>Track Application</h5>

                            <p>
                                Monitor application progress,
                                review feedback and application status.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ========================================
             USEFUL RESOURCES
        ========================================= -->

        <section id="resources" class="section-padding">

            <div class="container">

                <div class="text-center">

                    <span class="section-label">
                        Further Information
                    </span>

                    <h2 class="section-title mt-2">
                        Useful Resources
                    </h2>

                    <p class="section-subtitle">

                        Explore relevant information and resources
                        related to Micro-Credentials at UTeM.

                    </p>

                </div>

                <div class="row g-4 justify-content-center">

                    <!-- UTeM WEBSITE -->

                    <div class="col-md-6">

                        <div class="resource-card">

                            <div class="resource-icon">
                                <i class="bi bi-buildings"></i>
                            </div>

                            <h5>Official UTeM Website</h5>

                            <p>
                                Access university information,
                                academic programmes and
                                institutional resources.
                            </p>

                            <a href="https://www.utem.edu.my/"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-outline-primary">

                                Visit Website
                                <i class="bi bi-box-arrow-up-right ms-2"></i>

                            </a>

                        </div>

                    </div>

                    <!-- MICRO-CREDENTIAL CATALOGUE -->

                    <div class="col-md-6">

                        <div class="resource-card">

                            <div class="resource-icon">
                                <i class="bi bi-collection"></i>
                            </div>

                            <h5>UTeM Micro-Credential Catalogue</h5>

                            <p>
                                Explore available Micro-Credential
                                learning offerings through the
                                UTeM uCreds platform.
                            </p>

                            <a href="https://ucreds.utem.edu.my/catalog/"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-outline-primary">

                                Explore Catalogue
                                <i class="bi bi-box-arrow-up-right ms-2"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ========================================
             CALL TO ACTION
        ========================================= -->

        <section class="cta-section text-center">

            <div class="container">

                @auth

                    <h2 class="fw-bold">
                        Welcome Back to MAMC
                    </h2>

                    <p>
                        Access your dashboard to manage
                        your Micro-Credential activities.
                    </p>

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-gold btn-lg">

                        Go to Dashboard
                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                @else

                    <h2 class="fw-bold">
                        Ready to Develop a Micro-Credential?
                    </h2>

                    <p>
                        Create an account to access MAMC
                        and begin managing your
                        Micro-Credential applications.
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">

                        <a href="{{ route('register') }}"
                           class="btn btn-gold btn-lg">

                            Create an Account

                        </a>

                        <a href="{{ route('login') }}"
                           class="btn btn-outline-light btn-lg">

                            Login

                        </a>

                    </div>

                @endauth

            </div>

        </section>

    </main>

    <!-- ========================================
         FOOTER
    ========================================= -->

    <footer>

        <div class="container">

            <div class="row g-4">

                <!-- SYSTEM INFORMATION -->

                <div class="col-lg-5">

                    <h3 class="footer-brand">MAMC</h3>

                    <p class="footer-description">

                        UTeM Micro-Credential Application
                        &amp; Management System

                    </p>

                    <p class="footer-description">

                        A centralised platform supporting
                        the development and management of
                        Micro-Credential applications at
                        Universiti Teknikal Malaysia Melaka.

                    </p>

                </div>

                <!-- QUICK LINKS -->

                <div class="col-6 col-lg-3">

                    <h5 class="footer-heading">
                        Quick Links
                    </h5>

                    <ul class="footer-links">

                        <li>
                            <a href="{{ route('home') }}">
                                Home
                            </a>
                        </li>

                        <li>
                            <a href="#about">
                                About Micro-Credentials
                            </a>
                        </li>

                        <li>
                            <a href="#categories">
                                MC Categories
                            </a>
                        </li>

                        <li>
                            <a href="#comparison">
                                Category Comparison
                            </a>
                        </li>

                        <li>
                            <a href="#process">
                                Application Process
                            </a>
                        </li>

                        @auth

                            <li>
                                <a href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                        @else

                            <li>
                                <a href="{{ route('login') }}">
                                    Login
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('register') }}">
                                    Register
                                </a>
                            </li>

                        @endauth

                    </ul>

                </div>

                <!-- ORGANISATION INFORMATION -->

                <div class="col-6 col-lg-4">

                    <h5 class="footer-heading">
                        Managed By
                    </h5>

                    <p class="footer-description mb-2">

                        Centre for Open and Distance Learning
                        (CODL)

                    </p>

                    <p class="footer-description mb-3">

                        Universiti Teknikal Malaysia Melaka
                        (UTeM)

                    </p>

                    <ul class="footer-links">

                        <li>

                            <a href="https://www.utem.edu.my/"
                               target="_blank"
                               rel="noopener noreferrer">

                                <i class="bi bi-globe me-2"></i>
                                Official UTeM Website

                            </a>

                        </li>

                        <li>

                            <a href="https://ucreds.utem.edu.my/catalog/"
                               target="_blank"
                               rel="noopener noreferrer">

                                <i class="bi bi-journal-bookmark me-2"></i>
                                Micro-Credential Catalogue

                            </a>

                        </li>

                    </ul>

                </div>

            </div>

            <hr class="footer-divider">

            <div class="text-center copyright">

                &copy; {{ date('Y') }}
                Universiti Teknikal Malaysia Melaka.
                All rights reserved.

            </div>

        </div>

    </footer>

    <!-- Bootstrap JavaScript -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>