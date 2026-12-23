@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <div class="mx-auto max-w-3xl py-8 text-center sm:py-12">
        <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">Training Institute</h1>
        <p class="mt-3 text-lg text-gray-600">Manage courses and student records.</p>
        @auth
            <p class="mt-8"><a class="inline-flex cursor-pointer rounded-md bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700" href="{{ route('courses.index') }}">Open Courses</a></p>
        @else
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a class="inline-flex cursor-pointer justify-center rounded-md bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700" href="{{ route('register') }}">Create an account</a>
                <a class="inline-flex cursor-pointer justify-center rounded-md border border-gray-300 bg-white px-5 py-3 font-medium text-gray-700 hover:bg-gray-50" href="{{ route('login') }}">Log in</a>
            </div>
        @endauth
    </div>
@endsection
