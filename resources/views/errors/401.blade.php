@extends('errors.layout')

@section('title', 'Unauthorized')

@section('code', '401')

@section('message')
  <h1>Unauthorized</h1>
  <p>You must be logged in to access this resource.</p>
@endsection
