@extends('dashboard.dblayout')
@section('dbtitle')
Job Entry
@endsection

@section('dbcontent')
<div class="container-fluid bg-primary1">
    @if(isset($success))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        {{$success}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <div class="row text-white justify-content-center mt-3">
        <div class="col-md-10">
            <form action="{{ route('jobs.store') }}" method="POST">
                @csrf
                <h2>Job Entry</h2>

                <div class="mb-3">
                    <label for="" class="form-label">Job Title</label>
                    <input type="text" class="form-control" name="job_title">
                    @foreach($errors->get('job_title') as $error)
                    <div class="text-danger">{{$error}}</div>
                    @endforeach
                </div>

                <!-- company field is not required -->

                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <input type="text" class="form-control" name="city">
                    @error('city')
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <textarea rows="4" cols="" class="form-control" name="desc"
                    placeholder="Description About Job"></textarea>
                    @error('city')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Role</label>
                    <select name="role" id="" class="form-control">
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

        </form>
    </div>
</div>
</div>
@endsection