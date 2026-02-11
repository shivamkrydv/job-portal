@extends('errors.layout')

@section('title', 'Service Unavailable')

@section('code', '503')

@section('message')
  <h1>Service Unavailable</h1>
  <p>We are currently performing maintenance. Please try again in a few minutes.</p>
@endsection
