@extends('layout')

@section('title')
Jobs
@endsection
@section('content')
<div class="container-fluid bg-dark-subtle py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-12">

            <div class="p-3 mb-4 rounded shadow-sm bg-white">
                <h4 class="text-center text-primary mb-3">Find Your Next Job</h4>

                <div class="search-option m-0 d-flex justify-content-center">
                    <form action="{{ route('search.job') }}" method="get"
                        class="d-flex flex-wrap align-items-center gap-2 justify-content-end">
                        @csrf
                        <input type="text" value="{{ @$search }}" name="search" class="form-control"
                            placeholder="Search job name">
                        <input type="text" value="{{ @$city }}" name="city" class="form-control"
                            placeholder="Search city name">
                        <button class="btn btn-primary">Go</button>
                    </form>
                </div>
            </div>
            @if(session('success'))
            <div class="d-flex justify-content-center mb-4">
                <div class="alert alert-success alert-dismissible fade show w-100 w-md-50" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close p-1" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
            @endif
            <h5 class="mb-3 text-secondary">Available Jobs</h5>

            <div class="row g-4 mb-5">
                @foreach($jobs as $job)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">

                        <div class="card-body">
                            <h5 class="card-title text-primary mb-1">{{ $job->job_title }}</h5>

                            <h6 class="card-subtitle mb-2 text-muted">
                                <i class="fas fa-building me-1"></i> 
                                <a href="{{ route('company.show', $job->company->id) }}"
                                class="fw-semibold text-decoration-none text-dark">
                                {{ $job->company->company_name }}
                                
                                </a>
                            </h6>
                            <p class="card-text">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $job->city }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-secondary">
                                    Last Updated:
                                    @if($job->updated_at->gt(now()->subWeek()))
                                    <span class="badge bg-info text-dark">New!
                                        ({{ $job->updated_at->diffForHumans() }})</span>
                                    @else
                                    {{ $job->updated_at->format('d-M-y') }}
                                    @endif
                                </small>
                            </div>
                        </div>

                        <div class="card-footer bg-light border-top d-flex justify-content-between">
                            <a class="btn btn-sm btn-outline-success" href="{{ route('jobs.show', $job->id) }}">
                                View Details
                            </a>
                            <a class="btn btn-sm btn-primary" href="{{ route('jobapplication', $job->id) }}">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection