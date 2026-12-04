@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <h1>{{ $course->name }}</h1>
    <dl>
        <dt>Description</dt><dd>{{ $course->description ?: 'No description' }}</dd>
        <dt>Duration</dt><dd>{{ $course->duration }} hours</dd>
        <dt>Fee</dt><dd>Rs. {{ number_format((float) $course->fee, 2) }}</dd>
        <dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd>
        <dt>Status</dt><dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
    </dl>
    <p><a class="button" href="{{ route('courses.edit', $course) }}">Edit Course</a></p>
@endsection
