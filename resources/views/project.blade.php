@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- Carousel Start -->
<section>
  <div class="container-fluid p-0 pb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="owl-carousel header-carousel position-relative">

      <div class="owl-carousel-item position-relative"
           data-dot="<img src='{{ asset('img/carousel-1.jpg') }}'>">
        <img class="img-fluid" src="{{ asset('img/carousel-1.jpg') }}" alt="Carousel 1">
        <div class="owl-carousel-inner">
          <div class="container">
            <div class="row justify-content-start">
              <div class="col-10 col-lg-10">
                <h2 class="display-4 text-white animated slideInDown">
                  Inspiring Architecture & Interiors
                </h2>
                <p class="fs-5 fw-medium text-white mb-4 pb-3">
                  Redefining spaces with modern architecture and elegant interiors tailored to your vision.
                </p>
                <a href="#" class="btn btn-inline-body py-3 px-5 animated slideInLeft">Read More</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="owl-carousel-item position-relative"
           data-dot="<img src='{{ asset('img/carousel-2.jpg') }}'>">
        <img class="img-fluid" src="{{ asset('img/carousel-2.jpg') }}" alt="Carousel 2">
        <div class="owl-carousel-inner">
          <div class="container">
            <div class="row justify-content-start">
              <div class="col-10 col-lg-10">
                <h2 class="display-4 text-white animated slideInDown">
                  Elevate Your Living Spaces
                </h2>
                <p class="fs-5 fw-medium text-white mb-4 pb-3">
                  Stylish and functional designs that transform homes and workplaces with creativity.
                </p>
                <a href="#" class="btn btn-inline-body py-3 px-5 animated slideInLeft">Read More</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="owl-carousel-item position-relative"
           data-dot="<img src='{{ asset('img/carousel-3.jpg') }}'>">
        <img class="img-fluid" src="{{ asset('img/carousel-3.jpg') }}" alt="Carousel 3">
        <div class="owl-carousel-inner">
          <div class="container">
            <div class="row justify-content-start">
              <div class="col-10 col-lg-10">
                <h2 class="display-4 text-white animated slideInDown">
                  Creative and Functional Designs
                </h2>
                <p class="fs-5 fw-medium text-white mb-4 pb-3">
                  Designs that combine beauty and practicality, creating timeless spaces.
                </p>
                <a href="#" class="btn btn-inline-body py-3 px-5 animated slideInLeft">Read More</a>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- Carousel End -->


<!-- Facts Start -->
<section>
  <div class="container-xxl py-5">
    <div class="container pt-5">
      <div class="row g-4">

        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="fact-item text-center bg-light h-100 px-3 py-5 pt-0">
            <div class="fact-icon mb-4">
              <i class="fa-solid fa-pencil-ruler fa-3x"></i>
            </div>
            <h3 class="mb-3">Design Approach</h3>
            <p>We focus on user-centric design.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
          <div class="fact-item text-center bg-light h-100 px-3 py-5 pt-0">
            <div class="fact-icon mb-4">
              <i class="fa-solid fa-lightbulb fa-3x"></i>
            </div>
            <h3 class="mb-3">Innovative Solutions</h3>
            <p>Modern creative solutions.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
          <div class="fact-item text-center bg-light h-100 px-3 py-5 pt-0">
            <div class="fact-icon mb-4">
              <i class="fa-solid fa-chart-line fa-3x"></i>
            </div>
            <h3 class="mb-3">Project Management</h3>
            <p>We deliver on time.</p>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- Facts End -->


<!-- About Start -->
<section>
  <div class="container-xxl py-5">
    <div class="container">
      <div class="row g-5">

        <div class="col-lg-7 wow fadeIn">
          <div class="section-title">
            <h6>About Us</h6>
            <h2 class="mb-4">Creative Architecture Agency</h2>
          </div>
          <p>
            We design modern, functional, and beautiful spaces.
          </p>
        </div>

        <div class="col-lg-5 wow fadeIn">
          <img class="img-fluid rounded" src="{{ asset('img/about.jpg') }}" alt="">
        </div>

      </div>
    </div>
  </div>
</section>
<!-- About End -->


<!-- Service Start -->
<section>
  <div class="container-xxl py-5">
    <div class="container">

      <div class="text-center mb-5 wow fadeInUp">
        <div class="section-title">
          <h6>Our Services</h6>
          <h2>Modern Architecture & Design</h2>
        </div>
      </div>

      <div class="row g-4">

        <div class="col-lg-4 col-md-6">
          <div class="service-item text-center h-100">
            <img class="img-fluid mb-3" src="{{ asset('img/service-1.jpg') }}">
            <h3>Architecture</h3>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="service-item text-center h-100">
            <img class="img-fluid mb-3" src="{{ asset('img/service-2.jpg') }}">
            <h3>3D Animation</h3>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="service-item text-center h-100">
            <img class="img-fluid mb-3" src="{{ asset('img/service-3.jpg') }}">
            <h3>Interior Design</h3>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>
<!-- Service End -->


<!-- Blog Start -->
<section>
  <div class="container-xxl py-5">
    <div class="container">

      <div class="text-center mb-5">
        <h6>Blog</h6>
        <h2>Latest Articles</h2>
      </div>

      <div class="row g-4">

        <div class="col-lg-4">
          <div class="blog-item">
            <img class="img-fluid" src="{{ asset('img/carousel-1.jpg') }}">
            <h3 class="mt-3">Modern Design Trends</h3>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="blog-item">
            <img class="img-fluid" src="{{ asset('img/carousel-2.jpg') }}">
            <h3 class="mt-3">AI in Design</h3>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="blog-item">
            <img class="img-fluid" src="{{ asset('img/carousel-3.jpg') }}">
            <h3 class="mt-3">Budget Renovation Tips</h3>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>
<!-- Blog End -->

@endsection