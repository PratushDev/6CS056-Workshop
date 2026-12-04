<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Training Institute'))</title>
    <style>
        body { font-family: system-ui, sans-serif; line-height: 1.5; margin: 0; color: #20242a; }
        nav, main { max-width: 1000px; margin: 0 auto; padding: 1rem; }
        nav { display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid #ddd; }
        nav form { margin-left: auto; }
        main { padding-top: 2rem; }
        a { color: #1456a0; }
        .button, button { display: inline-block; padding: .5rem .8rem; border: 1px solid #777; border-radius: 4px; background: #f7f7f7; color: inherit; cursor: pointer; text-decoration: none; font: inherit; }
        .inline { display: inline; }
        .field { margin: 1rem 0; }
        label { display: block; font-weight: 600; }
        input, textarea, select { box-sizing: border-box; max-width: 100%; width: 28rem; padding: .5rem; }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { border: 1px solid #ddd; padding: .6rem; text-align: left; }
        .notice { padding: .75rem; background: #eef8ee; }
        .error { color: #a11; }
        .actions { display: flex; gap: .5rem; align-items: center; }
    </style>
</head>
<body>
    @include('components.navbar')
    <main>
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
