@extends('layout')
@section('title')
Registration
@endsection
@section('content')
<div class="container-fluid bg-primary1 h-100vh">
    <div class="row">
        <div class="col-10 col-md-6 m-auto bg-secondary-subtle">
            <div class="display-5 text-center mb-2">Register Account</div>
            <form action="{{ route('register.save') }}" class="d-flex mb-2 flex-column" method="POST">
                @csrf
                <div class="mb-2">
                    <input type="text" name="name" class="form-control" placeholder="Name" value="{{old('name')}}">
                    @foreach($errors->get('name') as $error)
                        <div class="text-danger">{{$error}}</div>
                    @endforeach
                </div>
                <div class="mb-2">
                    <input type="text" name="email" class="form-control" placeholder="Email" value="{{old('email')}}">
                    @foreach($errors->get('email') as $error)
                    <div class="text-danger">{{$error}}</div>
                    @endforeach
                </div>
                <div class="mb-2">
                    <input type="password" name="password" class="form-control" placeholder="Password" value="{{old('password')}}">
                    @foreach($errors->get('password') as $error)
                    <div class="text-danger">{{$error}}</div>
                    @endforeach
                </div>
                <div class="mb-2">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" value="{{old('password_confirmation')}}">
                    @foreach($errors->get('password_confirmation') as $error)
                    <div class="text-danger">{{$error}}</div>
                    @endforeach
                </div>
                    <select name="role" class="form-select">
                        <option value="user">User</option>
                        <option value="employer" title="Employer">Employer</option>
                    </select>
                    <small class="text-muted text-center my-3">
                        👤 <strong>User</strong>: Find jobs, apply, and track applications <br>
                        🏢 <strong>Employer</strong>: Post jobs, view applicants, and hire talent
                    </small>

                <p>if you have account <a class="text-decoration-none" href="/login">login</a></p>
                


                <button class="btn btn-primary w-50 m-auto">Register</button>
            </form>
        </div>
    </div>
</div>
@endsection