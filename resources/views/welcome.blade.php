@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <h1>Training Institute</h1>
    <p>Manage courses and student records.</p>
    @auth
        <p><a class="button" href="{{ route('courses.index') }}">Open Courses</a></p>
    @else
        <p><a class="button" href="{{ route('register') }}">Create an account</a>
            <a class="button" href="{{ route('login') }}">Log in</a></p>
    @endauth
@endsection
