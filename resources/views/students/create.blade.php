@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <h1>Create Student</h1>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('students._form', ['submitLabel' => 'Create Student'])
    </form>
@endsection
