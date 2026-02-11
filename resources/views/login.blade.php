@extends('layout')

@section('title')
Login Account
@endsection

@section('content')
    <div class="container-fluid bg-primary1 h-100vh">
        <div class="row">
            <div class="col-10 col-md-6 m-auto bg-secondary-subtle">
                <div class="display-5 text-center mb-3">Login Account</div>
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>   
                @endif
                @error('credentials')
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{$message}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                @endError
                <form action="{{ route('loginCheck') }}" method="post" class="mb-3 d-flex flex-column">
                    @csrf

                    <div class="mb-3">
                        <input type="email" name="email" placeholder="email" class="form-control" value="{{old('email')}}">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" placeholder="password" class="form-control">
                        
                    </div>
                    <div class="d-flex justify-content-between">
                        <p>New User <a class="text-decoration-none" href="/register">register</a></p>
                        <a class="text-decoration-none" href="{{ route('resetpw') }}">Forget Password?</a>
                    </div>
                    <button class="btn btn-primary m-auto">Login</button>

                </form>
            </div>
        </div>
    </div>
@endsection