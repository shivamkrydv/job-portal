@extends('errors.layout')

@section('title', 'Page Not Found')

@section('content')
<div class="error-page-wrapper">
  <div class="error-container">
    <div class="error-content">

      <!-- Animated Error Icon -->
      <div class="error-icon-wrapper">
        <div class="error-circle">
          <div class="error-code">
            @yield('code')
          </div>
        </div>
        <div class="error-pulse"></div>
      </div>

      <!-- Error Message -->
      <div class="error-message">
        @yield('message')
      </div>

      <!-- Actions -->
      <div class="error-actions">
        <a href="{{ url('/') }}" class="btn-primary">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Go Home
        </a>

        <a href="javascript:history.back()" class="btn-secondary">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M10 19l-7-7m0 0l7-7m-7 7h18"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Go Back
        </a>
      </div>

      <!-- Footer -->
      <div class="error-footer">
        <p>
          If you believe this is a mistake,
          please <a href="{{ url('/contact') }}">contact support</a>
        </p>
      </div>

    </div>
  </div>
</div>

{{-- Your CSS remains EXACTLY the same --}}
@endsection
