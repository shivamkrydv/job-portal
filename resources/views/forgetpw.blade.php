@extends('layout')
@section('title')
    Reset-Password
@endsection

@section('content')
    <div class="container-fluid bg-primary1 h-100vh">
        <div class="row">
            <div class="col-10 col-md-6 m-auto bg-secondary-subtle">
                <div class="display-5 text-center mb-3">Reset Account</div>
                
                @error('credentials')
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{$message}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                @endError
                <form action="{{ route('forgetpw') }}" method="post" class="mb-3 d-flex flex-column">
                    @csrf

                    <div class="mb-3">
                        <input type="email" name="email" placeholder="email login email" class="form-control" value="{{old('email')}}">
                        @error('email')
                            <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <p>if you have account <a class="text-decoration-none" href="{{ route('login') }}">login</a></p>
                    </div>
                    <button class="btn btn-primary m-auto">send otp</button>

                </form>
            </div>
        </div>
    </div>
@endsection