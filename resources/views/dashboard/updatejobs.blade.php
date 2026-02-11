@extends('layout')

@section('title')
    Update Jobs
@endsection
@section('content')
<div class="container-fluid bg-primary1">
    
    <div class="row text-white justify-content-center">
        <div class="col-md-8 py-5">
            <!-- @foreach($jobs as $job) if data through where condition then require loop -->
             <!-- by findorfail not simple var->name fetch data -->
            <form action="{{ route('jobs.update',$job->id) }}" method="POST">
                @csrf
                @method('PUT')
                <h2>Job Update</h2>
                <div class="mb-3">
                    <label for="" class="form-label">Job Title</label>
                    <input type="text" class="form-control" name="job_title" value="{{$job->job_title}}">
                    @foreach($errors->get('job_title') as $error)
                    <div class="text-danger">{{$error}}</div>
                    @endforeach
                </div>

                <!-- company name field remove -->
                
                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <input type="text" class="form-control" name="city"  value="{{$job->city}}">
                    @error('city')
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <textarea rows="4" cols="" class="form-control" name="desc"
                        placeholder="Description About Job">{{$job->description}}</textarea>
                    @error('city')
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Role</label>
                    <select name="typejob" id="" class="form-control" value="{{$job->type}}">
                        <option value="full-time">Full time</option>
                        <option value="freelance">Freelance</option>
                        <option value="part-time">Part time</option>
                    </select>
                    @error('typejob')
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Job-type</label>
                    <select name="category" id="" class="form-control">
                        <option value="other">Other</option>
                        <option value="developer">Developer</option>
                        <option value="finance">Finance</option>
                        <option value="technology">Technology</option>
                        <option value="government">Government</option>
                        <option value="education">Education</option>
                    </select>
                    @error('category')
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                    
                </div>
                <button class="btn-primary btn" type="submit">Submit</button>
        </div>

        @endforeach
        </form>
    </div>
</div>
</div>
@endsection