@extends('dashboard.dblayout')

@section('dbtitle')
Applied Jobs
@endsection

@section('dbcontent')
<div class="container">
    <div class="row g-4 justify-content-center">
    @foreach($applied as $apply)
    
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
            
            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                @php
                    $statusClass = [
                        'pending' => 'bg-warning text-dark',
                        'approved' => 'bg-success text-white',
                        'rejected' => 'bg-danger text-white',
                    ][$apply->status] ?? 'bg-secondary text-white';
                @endphp
                
                <span class="badge {{ $statusClass }} p-2 text-uppercase fw-bold">
                    {{ $apply->status }}
                </span>
                
                <small class="text-muted">ID: {{ $apply->id }}</small>
            </div>

            <div class="card-body">
                @if($apply->job)
                    <h5 class="card-title text-primary mb-1">{{ $apply->job->job_title }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">
                        <i class="fas fa-building me-1"></i> {{ $apply->job->company->company_name }}
                    </h6>
                    <p class="card-text">
                        <i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $apply->job->city }} ({{ $apply->job->role }})
                        <!-- {{$apply->job->company}} -->
                    </p>
                @else
                    <h5 class="card-title text-danger">Job Not Found / Deleted</h5>
                @endif
                
                <hr>

                <p class="mb-1 small">
                    <strong>Applied On:</strong> 
                    {{ \Carbon\Carbon::parse($apply->created_at)->format('d M Y \a\t h:i A') }}
                </p>
                
                <div class="mt-2">
                    <span class="d-block small">
                        <i class="fas fa-file-alt me-1 text-success"></i> 
                        Resume: {{ $apply->resume ? 'Submitted' : 'Missing' }}
                    </span>
                    <span class="d-block small">
                        <i class="fas fa-envelope-open-text me-1 text-info"></i> 
                        Cover Letter: 
                        @if($apply->cover_letter)
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#coverLetterModal-{{ $apply->id }}">
                                View Detail
                            </button>
                        @else
                            Not Provided
                        @endif
                    </span>
                </div>
            </div>
            
            <div class="card-footer bg-light border-top text-end">
                <a href="{{ route('jobs.show', $apply->job_id) }}" class="btn btn-sm btn-outline-secondary me-2">View Job</a>
                @if($apply->status == 'pending')
                    <a href="#" class="btn btn-sm btn-outline-danger">Withdraw</a>
                @endif
            </div>
        </div>
    </div>
    
    @if($apply->cover_letter)
        <div class="modal fade" id="coverLetterModal-{{ $apply->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Cover Letter for Job: {{ $apply->job->job_title ?? 'N/A' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p style="white-space: pre-wrap;">{{ $apply->cover_letter }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    @endforeach
</div>
</div>
@endsection