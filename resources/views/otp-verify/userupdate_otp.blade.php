@extends('dashboard.dblayout')

@section('dbtitle')
    Otp-verify
@endsection

@section('dbcontent')
    <div class="container-fluid bg-primary1 my-3">
        <div class="row d-flex w-100vw justify-content-center">
            <div class="col-md-10 bg-secondary-subtle d-flex flex-column gap-2 p-3">
                <h1>Otp Verify</h1>
                @if(session('success'))
                    <div class="text-success">{{ session('success') }}</div>
                @endif
                <!-- go in verifyOtp methods in user controller -->
                @if ($errors->any())
                    <div class="text-danger">
                        {{ implode('', $errors->all(':message')) }}
                    </div>
                @endif
                @if(session('update_userData'))
                @php
                    $email = session('update_userData')['email'];
                    [$name,$domain] = explode('@',$email);

                    $visible = substr($name,0,5);
                    $masked = str_repeat('*',max(strlen($name)-5,0));
                    
                @endphp
                    {{ $visible . $masked . '@' . $domain}}
                @endif
                <div class="d-flex mb-2 gap-3">
                        <form method="POST" action="{{ route('userupdate.otpverify') }}" class="d-flex gap-2">
                            @csrf
                            <input type="text" name="otp" class="form-control">
                            <button class="btn btn-primary" type="submit">Verify</button>
                        </form>
                    </div>
                    <form action="{{ route('resend.otp') }}" method="get">
                        @csrf
                        <p id="otp-timer">--</p>
                        <button id="resendbtn" disabled class="btn btn-primary">Resend OTP</button>
                    </form>
                    <div>
                        
                    </div>
            </div>
        </div>
    </div>
@endsection