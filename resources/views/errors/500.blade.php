@extends('errors.layout')

@section('title', 'Server Error')

@section('code', '500')

@section('message')
  <h1>Something Went Wrong</h1>
  <p>We're experiencing technical difficulties. Please try again later.</p>
@endsection