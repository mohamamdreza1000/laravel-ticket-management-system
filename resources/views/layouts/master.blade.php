<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="{{ asset('app.css') }}?v={{ filemtime(public_path('app.css')) }}">
        <script src="{{ asset('app.js') }}?v={{ filemtime(public_path('app.js')) }}" defer></script>
    </head>
    <body class="is-flex is-flex-direction-column is-laca-fullheight">
        <header>
            @include('layouts.header')
            @include('layouts.navigation')
        </header>
        <main class="py-3 is-flex-grow-1">
            @include('layouts.alert')
            <div class="container px-3">
                @yield('content')
            </div>
        </main>
        @include('layouts.footer')
    </body>
</html>
