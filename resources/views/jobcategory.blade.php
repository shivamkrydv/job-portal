@extends('layout')

@section('title')
    Jobs in {{ ucfirst($category) }}
@endsection   

@section('content')

<div class="container py-4">

    <h3 class="mb-4">
        Jobs in {{ ucfirst($category) }}
    </h3>

    @if($jobs->count())
        <div class="row">
            @foreach($jobs as $job)
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $job->job_title }}
                            </h5>

                            <p class="mb-1 text-muted">
                                <i class="bi bi-geo-alt"></i>
                                {{ ucfirst($job->city) }}
                            </p>

                            <p class="mb-1">
                                <strong>Role:</strong> {{ ucfirst($job->role) }}
                            </p>

                            <p class="mb-2 text-muted">
                                {{ Str::limit($job->description, 80) }}
                            </p>

                            <a href="{{ route('jobs.show', $job->id) }}"
                               class="btn btn-sm btn-primary">
                                View Job
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No jobs found in this category.</p>
    @endif

</div>

@endsection
