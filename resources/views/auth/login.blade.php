@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>
    @if ($errors->any())
        <div class="error" role="alert">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <button type="submit">Log in</button>
    </form>
@endsection
