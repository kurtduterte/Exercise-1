@extends('layout.app')
@section('title', 'Home Page')
@section('content')
@include('partials.navbar')
    <h2>Welcome to Home</h2>
    <p>This is the Home content</p>
@include('partials.footer')
@endsection