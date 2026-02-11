@extends('layout')

@section('title')
    About Job Portal
@endsection

@section('content')
<div class="container mt-5 mb-5">
    
    {{-- Hero Section --}}
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">About Our Job Portal</h1>
        <p class="lead text-muted">Connecting Talent with Opportunity</p>
    </div>

    {{-- Main Content Card --}}
    <div class="card shadow-sm mb-5">
        <div class="card-body p-4 p-md-5">
            <p class="fs-5 text-secondary mb-4">
                This job portal is a comprehensive online platform designed to connect job seekers with employers 
                in an efficient and transparent manner. The system allows users to create profiles, upload resumes, 
                and apply for jobs based on their skills and preferences.
            </p>
            
            <p class="fs-5 text-secondary mb-4">
                Employers can register their companies, post job vacancies, and manage applications through a 
                dedicated dashboard. The portal supports role-based access, ensuring separate functionalities 
                for administrators, employers, and job seekers.
            </p>

            <p class="fs-5 text-secondary">
                Features such as job application tracking, applicant shortlisting and rejection, resume viewing, 
                and secure authentication enhance usability and reliability. The platform is built with a focus 
                on performance, security, and responsive design, making it accessible across all devices.
            </p>
        </div>
    </div>

    {{-- Key Features Section --}}
    <div class="mb-5">
        <h2 class="text-center mb-4 fw-bold">Key Features</h2>
        <div class="row g-4">
            
            {{-- For Job Seekers --}}
            <div class="col-md-4">
                <div class="card h-100 border-primary shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-person-circle fs-1 text-primary"></i>
                        </div>
                        <h5 class="card-title fw-bold">For Job Seekers</h5>
                        <ul class="list-unstyled text-start mt-3">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Create Professional Profiles</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Upload & Manage Resumes</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Apply Based on Skills</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Track Applications</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- For Employers --}}
            <div class="col-md-4">
                <div class="card h-100 border-success shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-building fs-1 text-success"></i>
                        </div>
                        <h5 class="card-title fw-bold">For Employers</h5>
                        <ul class="list-unstyled text-start mt-3">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Register Companies</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Post Job Vacancies</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Manage Applications</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Shortlist & Reject Applicants</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- System Features --}}
            <div class="col-md-4">
                <div class="card h-100 border-info shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-gear-fill fs-1 text-info"></i>
                        </div>
                        <h5 class="card-title fw-bold">System Features</h5>
                        <ul class="list-unstyled text-start mt-3">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Role-Based Access</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Secure Authentication</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Responsive Design</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>High Performance</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Mission Statement --}}
    <div class="card bg-primary text-white shadow-sm">
        <div class="card-body p-4 p-md-5 text-center">
            <h3 class="fw-bold mb-3">Our Mission</h3>
            <p class="fs-5 mb-0">
                Overall, this job portal simplifies the hiring process by providing a centralized system 
                for job management and recruitment, making it easier for talented individuals to find their 
                dream jobs and for companies to discover exceptional candidates.
            </p>
        </div>
    </div>

</div>
@endsection