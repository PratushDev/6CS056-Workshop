@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <h1>{{ $student->name }}</h1>
    <dl>
        <dt>Email</dt><dd>{{ $student->email }}</dd>
        <dt>Phone</dt><dd>{{ $student->phone }}</dd>
        <dt>Address</dt><dd>{{ $student->address ?: 'No address' }}</dd>
        <dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</dd>
    </dl>
    <p><a class="button" href="{{ route('students.edit', $student) }}">Edit Student</a></p>
@endsection
