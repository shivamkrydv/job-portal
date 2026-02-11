@extends('layout')


@section('title')
    OTP Verification
@endsection

@section('content')
    <div class="container-fluid bg-primary1 ">
        <div class="row h-100vh d-flex w-100vw justify-content-center align-items-center">
            <div class="col-10 col-md-6 bg-secondary-subtle d-flex flex-column gap-5">
                <h1>Otp Verify</h1>
                <!-- go in verifyOtp methods in user controller -->
                 @if(session('register_data'))
                @php
                    $email = session('register_data')['email'];
                    [$name,$domain] = explode('@',$email);

                    $visible = substr($name,0,5);
                    $masked = str_repeat('*',max(strlen($name)-5,0));
                    
                @endphp
                    {{ $visible . $masked . '@' . $domain}}
                @endif
                <form action="{{ route('verify.user') }}" method="post" class="">  
                    <div class="d-flex mb-2 gap-3">
                        @csrf
                        @error('error')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <label for="otp" class="form-label">Enter Otp</label>
                        <input type="text" name="otp" placeholder="Enter Otp*" required class="form-control">
                        <button class="btn btn-primary">Verify</button>

                    </div>
                    <div>
                        
                    </div>
                </form>    
                <form action="{{ route('resend.otp') }}" method="get">
                    @csrf
                    <p id="otp-timer">--</p>
                    <button id="resendbtn" disabled class="btn btn-primary">Resend OTP</button>
                </form>

                @error('otp')
                    <small class="text-danger">
                        {{$message}}
                    </small>
                @enderror
            </div>
        </div>
    </div>
    
@endsection