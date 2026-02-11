@extends('layout')
@section('title')
    Otp verification
@endsection
@section('content')
    <div class="container-fluid bg-primary1 h-100vh">
        <div class="row">
            <div class="col-10 col-md-6 m-auto bg-secondary-subtle">
                <div class="display-5 text-center mb-3">
                    New password
                </div>
                @if(session('success'))
                    <div class="text-success">{{session('success')}}</div>
                @endif
                <form action="{{ route('forgetpwotp') }}" method="POST" class="d-flex flex-column gap-2 py-3">
                    @csrf
                    
                    <input type="text" name="password" placeholder="New Password" class="form-control">
                    <input type="text" name="otp" placeholder="OTP" class="form-control">
                    @error('otp')
                        <div class="text-danger">
                            {{$message}}
                        </div>    
                    @enderror
                    @error('password')
                        <div class="text-danger">
                            {{$message}}
                        </div>
                    @enderror
                    
                    <button class="btn btn-primary m-auto">Submit</button>
                </form>
                <form action="{{ route('resend.otp') }}" method="get">
                    @csrf
                    <p id="otp-timer">--</p>
                    <button id="resendbtn" disabled class="btn btn-primary">Resend OTP</button>
                </form>
            </div>
        </div>
    </div>
@endsection