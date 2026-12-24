@extends('errors.layout')

@section('title', 'Page not found')

@section('content')
    <div class="icon" aria-hidden="true">🔍</div>
    <h1>Page not found</h1>
    <p>The page you’re looking for doesn’t exist or was moved.</p>
    <a href="{{ url('/') }}" class="btn">Back to home</a>
    <p class="code">Error 404</p>
@endsection