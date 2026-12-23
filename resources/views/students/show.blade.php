@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">{{ $student->name }}</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div><dt class="text-sm font-medium text-gray-500">Email</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->email }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">Phone</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">Address</dt><dd class="mt-1 text-gray-900">{{ $student->address ?: 'No address' }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">Date of birth</dt><dd class="mt-1 text-gray-900">{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</dd></div>
            </dl>
            <div class="mt-6 flex flex-wrap gap-3">
                <a class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700" href="{{ route('students.edit', $student) }}">Edit Student</a>
                <a class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2.5 font-medium text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Back to Students</a>
            </div>
        </div>
    </div>
@endsection
