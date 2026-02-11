@extends('layout')
@section('title')
Dashboard | @yield('dbtitle')
@endsection

@section('content')
<div class="container-fluid p-4 bg-primary1 m-auto">
    <div class="row">

        <!-- LEFT COLUMN -->
        <div class="col-md-4 col-lg-3">
            <!-- Profile Card -->
            <div class="card text-center p-3 mb-3">
                <div class="profile_img d-flex flex-column">
                    <img src="{{asset('storage/'.auth()->user()->profile_img)}}"
                        class="border border-1 border-dark rounded-circle mx-auto object-fit-cover" width="150px"
                        height="150px">
                
                    <button class="btn btn-none p-0 mx-auto" title="Edit Profile Picture" data-bs-toggle="modal"
                        data-bs-target="#profileImgModal-{{ auth()->id() }}">
                        <i class="bi bi-pencil-square"></i>
                    </button>

                </div>
                <h5 class="mt-3">{{ auth()->user()->name }}</h5>
                <button class="btn btn-secondary m-auto" disabled>{{ auth()->user()->role }}</button>
                <div class="modal fade" id="profileImgModal-{{ auth()->id() }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Image update</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <img id="profile_img_prev" src="{{asset('storage/'.auth()->user()->profile_img)}}"
                                    class="border border-1 border-dark rounded-circle mx-auto object-fit-cover"
                                    width="200px" height="200px">
                                <form action="{{route('update.profile',auth()->id())}}" enctype="multipart/form-data"
                                    method="post">
                                    @csrf

                                    <input type="file" accept="image/*" name="profile_img"
                                        onchange="document.querySelector('#profile_img_prev').src=window.URL.createObjectURL(this.files[0])">
                                    <button class="btn btn-warning">update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sidebar Menu -->
            <div class="list-group shadow-sm">
                <a class="list-group-item list-group-item-action" href="{{route('dashboard')}}">Account Settings</a>
                @auth
                @if(auth()->user()->role !== 'user')
                    @if(auth()->user()->company)
                    <!-- Company exists: show dropdown -->
                    <div class="dropdown">
                        <a class="list-group-item list-group-item-action dropdown-toggle" href="#" role="button"
                            id="companyDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Company Actions
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="companyDropdown">
                            <li><a class="dropdown-item" href="{{ route('company.show',auth()->user()->company) }}">View
                                    Company</a></li>
                            <li><a class="dropdown-item" href="{{ route('company.edit', auth()->user()->company->id)}}">Edit
                                    Company</a></li>
                            <li><a class="dropdown-item" href="{{ route('jobs.create') }}">Post Job</a></li>
                            <li><a class="dropdown-item" href="{{ route('my.job') }}">My Jobs</a></li>
                        </ul>
                    </div>
                    @else
                    <!-- No company yet: show create link -->
                    <a href="{{ route('company.create') }}" class="list-group-item list-group-item-action">
                        Create Company
                    </a>
                    @endif

                @endif
                @if(auth()->user()->role !== 'employer')
                    <a href="{{route('jobapplied')}}" class="list-group-item list-group-item-action">Jobs Applied</a>
                    <!-- <a href="#" class="list-group-item list-group-item-action">Saved Jobs</a> -->
                @endif
                @endauth
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-md-8 col-lg-9">
            @yield('dbcontent')
        </div>


    </div>
</div>
@endsection