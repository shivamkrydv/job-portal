@extends('errors.layout')

@section('title', 'Access Forbidden')

@section('code', '403')

@section('message')
  <h1>Access Denied</h1>
  <p>You don't have permission to access this resource.</p>
@endsection