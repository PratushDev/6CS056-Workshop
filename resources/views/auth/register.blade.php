@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>
        @if ($errors->any())
            <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Name</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700" for="email">Email</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700" for="password">Password</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="password" name="password" type="password" required autocomplete="new-password">
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-gray-700" for="password_confirmation">Confirm password</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                @error('password_confirmation')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <button class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" type="submit">Register</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-600">Already have an account? <a class="font-medium text-blue-600 hover:text-blue-800" href="{{ route('login') }}">Log in</a></p>
    </div>
@endsection
