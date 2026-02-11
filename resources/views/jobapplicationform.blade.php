@extends('layout')

@section('title')
    Application form
@endsection

@section('content')
    <div class="container-fluid bg-primary1 text-white h-100vh">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h3>Title : {{$job->job_title}}</h3>
                <p>Company Name : {{$job->company->company_name}}</p>
                <p>Location : {{$job->city}}</p>
                <h4>Fill-Form</h4>
                <form action="{{route('jobapply',$job->id)}}" method="Post" enctype="multipart/form-data">
                    @csrf
                    <input type="file" accept="application/pdf" class="form-control mb-3" name="resume" placeholder="Upload resume *">
                    @error('resume')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                    <input type="text" class="form-control mb-3" name="cover_letter" placeholder="Cover letter / Intro">
                    @error('cover_letter')
                        <div class="text-danger">{{$message}}</div>
                    @enderror

                    <button class="btn btn-primary">Apply</button>
                </form>
                <!-- {{$job}} -->
            </div>
        </div>
    </div>
@endsection