<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <div class="min-h-screen flex flex-col">
        @include('layouts.partials.header')

        <main class="flex-grow py-8">

            <div class="container w-auto mx-auto px-4">
                <h1 class="text-2xl font-bold mb-4">{{ $title ?? '' }}</h1>
                @include('layouts.partials.flash')
                @yield('content')
            </div>
        </main>

        @include('layouts.partials.footer')
    </div>

    @stack('scripts')
</body>

</html>
