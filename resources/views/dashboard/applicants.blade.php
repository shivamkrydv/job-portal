@extends('dashboard.dblayout')

@section('dbtitle')
Applications
@endsection

@section('dbcontent')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            
            <div class="card shadow-lg border-0 mb-4">
                
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Applicants for: {{ $applicants->pluck('job.job_title')->first() ?? 'no there'}}</h4> 
                    
                    <span class="badge bg-light text-primary fs-6 fw-bold p-2">
                        {{ $applicants->count() ?? 0 }} Total Applicants
                    </span>
                </div>

                <div class="card-body p-3">
                    @php
                        $processingApp = $applicants->where('status','processing'); 
                        $rejectedApp = $applicants->where('status','rejected');
                        $acceptedApp = $applicants->where('status','accepted');
                    @endphp
                    @if($processingApp->isEmpty() || $applicants->isEmpty())
                        <div class="alert alert-info text-center my-4" role="alert">
                            <i class="fas fa-info-circle me-2"></i> No active applicants found for this job yet.
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mt-0 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Applicant Info</th>
                                    <th>Status</th>
                                    <th>Applied On</th>
                                    <th>Documents</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach($processingApp as $applicant)
                                    <tr>
                                        <td class="align-middle text-nowrap">
                                            <strong>{{ $applicant->user->name ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-envelope me-1"></i> {{ $applicant->user->email ?? 'N/A' }}
                                            </small>
                                            @if($applicant->user->mobile)
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-phone me-1"></i> {{ $applicant->user->mobile }}
                                            </small>
                                            @endif
                                        </td>

                                        <td class="align-middle">
                                            @php
                                            $statusClass = [
                                                'pending' => 'bg-warning text-dark',
                                                'shortlisted' => 'bg-info text-white',
                                                'rejected' => 'bg-danger text-white',
                                            ][$applicant->status] ?? 'bg-secondary text-white';
                                            @endphp
                                            <span class="badge {{ $statusClass }} text-uppercase">{{ $applicant->status }}</span>
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            {{ \Carbon\Carbon::parse($applicant->created_at)->format('d M Y') }}
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            <button type="button"
                                                    class="btn btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#resumeModal{{ $applicant->id }}">
                                                    Resume
                                                </button>

                                                <div class="modal fade"
                                                    id="resumeModal{{ $applicant->id }}"
                                                    tabindex="-1"
                                                    aria-labelledby="resumeModalLabel{{ $applicant->id }}"
                                                    aria-hidden="true">

                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">

                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="resumeModalLabel{{ $applicant->id }}">
                                                                    Resume of {{ $applicant->user->name }}
                                                                </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <iframe 
                                                                    src="{{ asset('storage/'.$applicant->resume) }}"
                                                                    width="100%"
                                                                    height="500px"
                                                                    frameborder="0">
                                                                </iframe>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                    Close
                                                                </button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                            @if($applicant->cover_letter)
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                                data-bs-target="#coverLetterModal-{{ $applicant->id }}" title="View Cover Letter">
                                                <i class="fas fa-envelope-open-text"></i>
                                            </button>
                                            @endif
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            <form action="{{ route('action.application',$applicant->id) }}" method="Post" class="" title="Accept Applicant">
                                                @csrf
                                                <input type="hidden" name="status" value="accepted">
                                                <button class="btn btn-sm btn-success me-1">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                                <!-- {{$applicant->id}} -->
                                            <form action="{{ route('action.application',$applicant->id) }}" method="Post" class="" title="Reject Applicant">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{-- End Empty State Check --}}
                            @if($rejectedApp->isNotEmpty())
                            <a class="btn btn-danger" data-bs-toggle="collapse" href="#reject_app">Rejected <i class="ri-arrow-down-s-line"></i></a>
                            <br>
                            <table id="reject_app" class="collapse table table-hover table-striped mt-0 mb-0">
                                <tbody>
                                    @foreach($rejectedApp as $applicant)
                                    <tr>
                                        <td class="align-middle text-nowrap">
                                            <strong>{{ $applicant->user->name ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-envelope me-1"></i> {{ $applicant->user->email ?? 'N/A' }}
                                            </small>
                                            @if($applicant->user->mobile)
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-phone me-1"></i> {{ $applicant->user->mobile }}
                                            </small>
                                            @endif
                                        </td>

                                        <td class="align-middle">
                                            @php
                                            $statusClass = [
                                                'pending' => 'bg-warning text-dark',
                                                'shortlisted' => 'bg-info text-white',
                                                'rejected' => 'bg-danger text-white',
                                            ][$applicant->status] ?? 'bg-secondary text-white';
                                            @endphp
                                            <span class="badge {{ $statusClass }} text-uppercase">{{ $applicant->status }}</span>
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            {{ \Carbon\Carbon::parse($applicant->created_at)->format('d M Y') }}
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            <button type="button"
                                                class="btn btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#resumeModal{{ $applicant->id }}">
                                                Resume
                                            </button>

                                            <div class="modal fade"
                                                id="resumeModal{{ $applicant->id }}"
                                                tabindex="-1"
                                                aria-labelledby="resumeModalLabel{{ $applicant->id }}"
                                                aria-hidden="true">

                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="resumeModalLabel{{ $applicant->id }}">
                                                                Resume of {{ $applicant->user->name }}
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <iframe 
                                                                src="{{ asset('storage/'.$applicant->resume) }}"
                                                                width="100%"
                                                                height="500px"
                                                                frameborder="0">
                                                            </iframe>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            @if($applicant->cover_letter)
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                                data-bs-target="#coverLetterModal-{{ $applicant->id }}" title="View Cover Letter">
                                                <i class="fas fa-envelope-open-text"></i>
                                            </button>
                                            @endif
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            <form action="{{ route('action.application',$applicant->id) }}" method="Post" class="" title="Shortlist Applicant">
                                                @csrf
                                                <input type="hidden" name="status" value="accepted">
                                                <button class="btn btn-sm btn-success me-1">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                                <!-- {{$applicant->id}} -->
                                            <form action="{{ route('action.application',$applicant->id) }}" method="Post" class="" title="Reject Applicant">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @endif
                            @if($acceptedApp->isNotEmpty())
                            <a class="btn btn-success" data-bs-toggle="collapse" href="#accept_app">accepted <i class="ri-arrow-down-s-line"></i></a>
                            <table id="accept_app" class="collapse table table-hover table-striped mt-0 mb-0">
                                <tbody>
                                    @foreach($acceptedApp as $applicant)
                                    <tr>
                                        <td class="align-middle text-nowrap">
                                            <strong>{{ $applicant->user->name ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-envelope me-1"></i> {{ $applicant->user->email ?? 'N/A' }}
                                            </small>
                                            @if($applicant->user->mobile)
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-phone me-1"></i> {{ $applicant->user->mobile }}
                                            </small>
                                            @endif
                                        </td>

                                        <td class="align-middle">
                                            @php
                                            $statusClass = [
                                                'pending' => 'bg-warning text-dark',
                                                'shortlisted' => 'bg-info text-white',
                                                'rejected' => 'bg-danger text-white',
                                            ][$applicant->status] ?? 'bg-secondary text-white';
                                            @endphp
                                            <span class="badge {{ $statusClass }} text-uppercase">{{ $applicant->status }}</span>
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            {{ \Carbon\Carbon::parse($applicant->created_at)->format('d M Y') }}
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            
                                            <button type="button"
                                                class="btn btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#resumeModal{{ $applicant->id }}">
                                                Resume
                                            </button>

                                            <div class="modal fade"
                                                id="resumeModal{{ $applicant->id }}"
                                                tabindex="-1"
                                                aria-labelledby="resumeModalLabel{{ $applicant->id }}"
                                                aria-hidden="true">

                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="resumeModalLabel{{ $applicant->id }}">
                                                                Resume of {{ $applicant->user->name }}
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <iframe 
                                                                src="{{ asset('storage/'.$applicant->resume) }}"
                                                                width="100%"
                                                                height="500px"
                                                                frameborder="0">
                                                            </iframe>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            @if($applicant->cover_letter)
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                                data-bs-target="#coverLetterModal-{{ $applicant->id }}" title="View Cover Letter">
                                                <i class="fas fa-envelope-open-text"></i>
                                            </button>
                                            @endif
                                        </td>

                                        <td class="align-middle text-nowrap">
                                            <form action="{{ route('action.application',$applicant->id) }}" method="Post" class="" title="Shortlist Applicant">
                                                @csrf
                                                <input type="hidden" name="status" value="accepted">
                                                <button class="btn btn-sm btn-success me-1">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                                <!-- {{$applicant->id}} -->
                                            <form action="{{ route('action.application',$applicant->id) }}" method="Post" class="" title="Reject Applicant">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @endif
                        </div>

                    @if(isset($applicants) && method_exists($applicants, 'links'))
                        <div class="d-flex justify-content-center mt-4">
                            {{ $applicants->links() }}
                        </div>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</div>

@foreach($applicants as $applicant)
    @if($applicant->cover_letter)
        <div class="modal fade" id="coverLetterModal-{{ $applicant->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Cover Letter by {{ $applicant->user->name ?? 'Applicant' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p style="white-space: pre-wrap;">{{ $applicant->cover_letter }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

@endsection