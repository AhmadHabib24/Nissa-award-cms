@extends('errors.layout')

@section('title', 'Down for maintenance')

@section('content')
    <div class="icon" aria-hidden="true">🔧</div>
    <h1>We’ll be back soon</h1>
    <p>
        Nissa Awards is down for a short maintenance break.
        Thank you for your patience.
    </p>
    <a href="{{ url('/') }}" class="btn">Try again</a>
    <p class="code">Error 503</p>
@endsection