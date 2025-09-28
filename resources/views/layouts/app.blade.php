<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900  min-h-screen flex flex-col">
    
    <!-- Include Navbar Component -->
    <x-navbar />

    <!-- Page Content -->
    <main class="flex-1 w-full mx-auto">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>
