@extends('layout')

@section('title')
Home
@endsection

@section('content')

<style>
    
</style>

<!-- Hero Section Carousel -->
<div class="hero-section-wrapper position-relative">

    <!-- BACKGROUND CAROUSEL -->
    <div id="herosectionCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="{{ asset('assets/bgimg1.jpg') }}" class="d-block w-100 hero-img h-100vh"
                    alt="Find Your Dream Job">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('assets/bgimg2.jpg') }}" class="d-block w-100 hero-img h-100vh"
                    alt="Career Opportunities">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('assets/bgimg3.jpg') }}" class="d-block w-100 hero-img h-100vh"
                    alt="Professional Growth">
            </div>

        </div>

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#herosectionCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#herosectionCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>

        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#herosectionCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
            <button type="button" data-bs-target="#herosectionCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#herosectionCarousel" data-bs-slide-to="2"></button>
        </div>
    </div>

    <!-- SEARCH OVERLAY -->
    <div class="hero-overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-xl-8 col-12">

                    <div class="search-card">
                        <h1 class="text-center search-title">
                            Find Your Dream Job Today
                        </h1>
                        <p class="text-center search-subtitle">
                            <i class="ri-briefcase-line"></i> Thousands of jobs waiting for you
                        </p>

                        <form action="{{ route('search.job') }}" method="get" class="search-form">
                            <div class="row g-3 align-items-center">

                                <!-- Job Search Input -->
                                <div class="col-md-5">
                                    <div class="form-group-hero">
                                        <i class="ri-search-line input-icon-hero"></i>
                                        <input type="text"
                                            name="search"
                                            value="{{ @$search }}"
                                            class="form-control form-control-hero"
                                            placeholder="Job title, keyword..."
                                            required>
                                    </div>
                                </div>

                                <!-- City Search Input -->
                                <div class="col-md-4">
                                    <div class="form-group-hero">
                                        <i class="ri-map-pin-line input-icon-hero"></i>
                                        <input type="text"
                                            name="city"
                                            value="{{ @$city }}"
                                            class="form-control form-control-hero"
                                            placeholder="City, location..."
                                            required>
                                    </div>
                                </div>

                                <!-- Search Button -->
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-search-hero w-100">
                                        <i class="ri-search-2-line"></i>
                                        <span>Search</span>
                                    </button>
                                </div>

                            </div>
                        </form>

                        
                    </div>

                </div>
            </div>
        </div>
    </div>

    

</div>

@include('comp.popularcate')

@endsection