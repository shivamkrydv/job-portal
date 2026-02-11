@extends('layout')

@section('title')
    Error
@endsection

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .error-page-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .error-container {
        max-width: 600px;
        width: 100%;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,.25);
        padding: 60px 40px;
        text-align: center;
    }

    .error-circle {
        width: 160px;
        height: 160px;
        margin: 0 auto 30px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .error-code {
        font-size: 64px;
        font-weight: 800;
        color: #fff;
    }

    .error-message h1 {
        font-size: 30px;
        color: #1a202c;
        margin-bottom: 12px;
    }

    .error-message p {
        font-size: 16px;
        color: #718096;
    }

    .error-actions {
        margin: 30px 0;
        display: flex;
        gap: 14px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn {
        padding: 14px 26px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        border: 2px solid transparent;
    }

    .btn-primary {
        background: #667eea;
        color: #fff;
    }

    .btn-secondary {
        background: #fff;
        color: #667eea;
        border-color: #667eea;
    }
</style>
@endpush

@section('content')
<div class="error-page-wrapper">
    <div class="error-container">

        <div class="error-circle">
            <div class="error-code">
                @yield('code', '---')
            </div>
        </div>

        <div class="error-message">
            @yield('message')
        </div>

        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn btn-primary">Go Home</a>
            <a href="{{ url()->previous() ?? url('/') }}" class="btn btn-secondary">Go Back</a>
        </div>

    </div>
</div>
@endsection
