@extends('layout')

@section('title')
    {{ $company->company_name }}
@endsection

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Company Logo and Name --}}
            <div class="text-center mb-4">
                <img id="output" 
                     src="{{ asset('storage/'.$company->logo) }}" 
                     width="100" 
                     class="border border-1 border-dark rounded-circle mx-auto mb-3">
                <h4>{{ $company->company_name }}</h4>
            </div>

            {{-- Company Details Table --}}
            <table class="table table-borderless">
                <tr>
                    <th width="150">Website</th>
                    <td>{{ $company->website ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Location</th>
                    <td>{{ $company->location ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $company->description ?? 'N/A' }}</td>
                </tr>
            </table>
            @auth
            @if(auth()->user()->role == 'admin' || auth()->user()->id == $company->user_id)
            <a href="{{ route('company.edit', $company->id) }}"
               class="btn btn-primary btn-sm mb-4">
                Edit Company
            </a>
            @endif
            @endauth
        </div>
    </div>

    {{-- Tabs Section --}}
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="companyTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" 
                            id="jobs-tab" 
                            data-bs-toggle="tab" 
                            data-bs-target="#jobs" 
                            type="button" 
                            role="tab" 
                            aria-controls="jobs" 
                            aria-selected="true">
                        Jobs ({{ $company->jobs->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" 
                            id="owner-tab" 
                            data-bs-toggle="tab" 
                            data-bs-target="#owner" 
                            type="button" 
                            role="tab" 
                            aria-controls="owner" 
                            aria-selected="false">
                        Company Owner
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body">
            <div class="tab-content" id="companyTabsContent">
                
                {{-- Jobs Tab --}}
                <div class="tab-pane fade show active" 
                     id="jobs" 
                     role="tabpanel" 
                     aria-labelledby="jobs-tab">
                    
                    @if($company->jobs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Posted Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($company->jobs as $job)
                                        <tr>
                                            <td>{{ $job->job_title }}</td>
                                            <td>{{ $job->city ?? 'N/A' }}</td>
                                            <td>{{ $job->role ?? 'N/A' }}</td>
                                            <td>{{ $job->created_at ? $job->created_at->format('M d, Y') : 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('jobs.show', $job->id) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            No jobs posted yet.
                        </div>
                    @endif
                </div>

                {{-- Company Owner Tab --}}
                <div class="tab-pane fade" 
                     id="owner" 
                     role="tabpanel" 
                     aria-labelledby="owner-tab">
                    
                    @if($company->user)
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Name</th>
                                        <td>{{ $company->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $company->user->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Member Since</th>
                                        <td>{{ $company->user->created_at ? $company->user->created_at->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                    @if(isset($company->user->phone))
                                    <tr>
                                        <th>Phone</th>
                                        <td>{{ $company->user->phone ?? 'N/A' }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            Owner information not available.
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

</div>
@endsection