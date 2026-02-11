@extends('dashboard.dblayout')

@section('title')
Dashboard
@endsection
@section('dbcontent')
<div class="container-fluid bg-primary1 text-white">
    <div class="d-flex justify-content-between">
        <h1 class="title">Welcome Dashboard</h1>
        @if(session('success'))
            <div class="text-success">{{session('success')}}</div>
        @endif
    </div>
    <div class="row">
        <div class="shadow-sm p-3 mb-5 bg-body-tertiary rounded text-dark">
            <p>My profile</p>
            
            <form action="{{route('userupdate',Auth::user()->id)}}" method="post">
                @csrf
                <div class="mb-3">
                    <input type="text" class="form-control" value="{{ Auth::user()->name }}" name="name" placeholder="Name*">
                    @error('name')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" value="{{ Auth::user()->email}}" name="email" placeholder="Email*">
                    @error('email')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" value="{{ Auth::user()->designation}}" name="designation" placeholder="Designation*">
                    @error('designation')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" value="{{ Auth::user()->mobile }}" name="mobile" placeholder="Mobile*">
                    @error('mobile')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <button class="btn btn-outline-primary">Submit</button>
            </form>

        </div>
        <div class="shadow-sm p-3 bg-body-tertiary rounded text-dark">
            
            @if(session('oldpassword'))
                <div class="text-danger">{{session('oldpassword')}}</div>
            @endif
            <p>Change Password</p>

            <form action="{{route('changepass',Auth::user()->id)}}" method="POST">
                @csrf

                <div class="mb-3">
                    <input type="text" class="form-control" name="oldpassword" placeholder="Old password*">
                    @error('oldpassword')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="New Password*">
                    @error('password')
                        <div class="text-danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password*">
                </div>
                <button class="btn btn-outline-primary">Submit</button>
            </form>

        </div>
    </div>

</div>


@endsection