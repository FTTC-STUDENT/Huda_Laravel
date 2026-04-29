<!-- Topbar Start -->
<div class="container-fluid bg-dark p-0 wow fadeIn" data-wow-delay="0.1s">
    <div class="row gx-0 d-none d-lg-flex">
        <div class="col-lg-7 px-5 text-start">
            <div class="h-100 d-inline-flex align-items-center py-3 me-3">
                <a class="text-white px-2" href="tel:+0123456789">
                    <i class="fa fa-phone-alt txt-primary me-2"></i>+012 345 6789
                </a>
                <a class="text-white px-2" href="mailto:info@example.com">
                    <i class="fa fa-envelope-open txt-primary me-2"></i>info@example.com
                </a>
            </div>
        </div>

        <div class="col-lg-5 px-5 text-end">
            <div class="h-100 d-inline-flex align-items-center">
                <a class="btn btn-sm-square btn-outline-body me-1" href="#"><i class="fab fa-facebook-f"></i></a>
                <a class="btn btn-sm-square btn-outline-body me-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                <a class="btn btn-sm-square btn-outline-body me-1" href="#"><i class="fab fa-twitter"></i></a>
                <a class="btn btn-sm-square btn-outline-body me-0" href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->


<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top py-lg-0 px-lg-5 wow fadeIn"
     data-wow-delay="0.1s">

    <a href="{{ url('/') }}" class="navbar-brand ms-4 ms-lg-0">
        <img class="me-3" src="{{ asset('img/logo.png') }}" alt="logo">
    </a>

    <button class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">

        <!-- SIMPLE MENU (NO DROPDOWN) -->
        <div class="navbar-nav ms-auto p-4 p-lg-0">

            <a href="{{ url('/') }}" class="nav-item nav-link">Home</a>
            <a href="{{ url('/about') }}" class="nav-item nav-link">About</a>
            <a href="{{ url('/service') }}" class="nav-item nav-link">Services</a>
            <a href="{{ url('/project') }}" class="nav-item nav-link">Projects</a>
    

        </div>

        <a href="{{ url('/contact') }}" class="btn btn-outline-body py-2 px-4">
            Contact
        </a>

    </div>
</nav>
<!-- Navbar End -->