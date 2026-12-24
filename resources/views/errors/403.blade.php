@extends('errors.layout')

@section('title', 'Access denied')

@section('content')
    <div class="icon" aria-hidden="true">🚫</div>
    <h1>Access denied</h1>
    <p>You don’t have permission to view this page.</p>
    <a href="{{ url('/') }}" class="btn">Back to home</a>
    <p class="code">Error 403</p>
@endsection