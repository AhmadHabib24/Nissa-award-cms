@extends('errors.layout')

@section('title', 'Something went wrong')

@section('content')
    <div class="icon" aria-hidden="true">⚠️</div>
    <h1>We’re fixing something</h1>
    <p>
        Nissa Awards is temporarily unavailable. Our team has been notified.
        Please try again in a few minutes.
    </p>
    <a href="{{ url('/') }}" class="btn">Back to home</a>
    <p class="code">Error 500</p>
@endsection