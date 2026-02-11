@extends('layout')
@section('title')
    Job Details: {{ $jobs->job_title }}
@endsection

@section('content')
<div class="container-fluid pt-2 bg-primary1">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="card shadow-sm border-0 mb-4 bg-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h1 class="display-5 fw-bold">{{ $jobs->job_title }}</h1>
                            <p class="lead mb-0"><i class="bi bi-briefcase"></i> {{ $jobs->role }}</p>
                        </div>
                            @auth
                            @if(auth()->user()->role !== 'user')
                            
                            <div class="text-md-end mt-3 mt-md-0">
                                <a class="btn btn-light btn-lg" href="{{ route('jobs.edit', $jobs->id) }}">
                                    <i class="bi bi-pencil-square"></i> Update Job
                                </a>
                            </div>
                            @endif
                            @endauth
                    </div>
                </div>
            </div>

            <div class="row gap-3 justify-content-center">
                <div class="col-md-7">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <h4 class="fw-bold border-bottom pb-2">Job Description</h4>
                            <p class="text-muted mt-3" style="line-height: 1.8;">
                                {{ $jobs->description }}
                            </p>
                            <h5>Job City</h5>
                            <p class="text-muted mt-3" style="line-height: 1.8;">
                                {{ $jobs->city }}
                            </p>
                            <small class="text-muted">Last Updated: {{ $jobs->updated_at->format('d M, Y h:i A') }}</small>
                        </div>
                            <div class="text-md-end mt-3 mt-md-0">
                                <a class="btn btn-primary btn-lg" href="{{ route('jobapplication', $jobs->id) }}">
                                    <i class="bi bi-pencil-square"></i> Apply Job
                                </a>
                            </div>
                    </div>
                </div>

                <div class="col-md-4 col-12">
                    <div class="card shadow-sm border-0 bg-light">
                        <div class="card-body p-4">
                            <h4 class="fw-bold border-bottom pb-2">About Company</h4>
                            
                            <div class="text-center my-3">
                                @if($jobs->company->logo)
                                    <img src="{{ asset('storage/' . $jobs->company->logo) }}" alt="Logo" class="img-fluid rounded shadow-sm" style="max-height: 100px;">
                                @else
                                    <div class="bg-secondary text-white py-4 rounded">No Logo</div>
                                @endif
                            </div>
                            
                            
                            <h5 class=""><a href="{{ route('company.show', $jobs->company->id) }}"
                                class="text-primary fw-bold mb-1 text-decoration-none">
                                {{ $jobs->company->company_name }}
                                
                                </a></h5>
                            
                            <ul class="list-unstyled mt-3 small">
                                <li class="mb-2"><strong><i class="bi bi-geo-alt"></i> Location:</strong><br> {{ $jobs->company->location }}</li>
                                <li class="mb-2"><strong><i class="bi bi-globe"></i> Website:</strong><br> <a href="https://{{ $jobs->company->website }}" target="_blank">{{ $jobs->company->website }}</a></li>
                                <li class="mb-2"><strong><i class="bi bi-info-circle"></i> About:</strong><br> {{ $jobs->company->description }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> </div>
    </div>
</div>
@endsection