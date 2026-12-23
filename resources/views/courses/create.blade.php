@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Create Course</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('courses.store') }}" method="POST">
                @csrf
                @include('courses._form', ['submitLabel' => 'Create Course'])
            </form>
        </div>
    </div>
@endsection
