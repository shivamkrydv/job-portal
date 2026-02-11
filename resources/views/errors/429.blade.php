@extends('errors.layout')

@section('title', 'Too Many Requests')

@section('code', '429')

@section('message')
  <h1>Too Many Requests</h1>
  <p>You have made too many requests in a short period. Please slow down and try again later.</p>
@endsection
