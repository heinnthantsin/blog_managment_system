<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }} - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>
<body>
    @include('partials._nav')
    <div class="font-bold text-start text-3xl sticky top-15 bg-white p-6">
        <div class="max-w-5/7 mx-auto flex justify-between">
            <div> @yield('PageTitle')</div>
            <div>Welcome to {{ config('app.name') }}!</div> 
        </div>
    </div>
    <section class="max-w-full">
         @yield('content')
    </section>
    
    @include('partials._footer')

    @livewireScripts
</body>
</html>