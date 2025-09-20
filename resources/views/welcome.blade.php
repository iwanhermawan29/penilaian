<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Evaluasi Kinerja</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: url('https://img.freepik.com/free-photo/business-team-evaluation-performance-concept_53876-97582.jpg?size=626&ext=jpg') no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col justify-center">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white">Evaluasi Kinerja Perusahaan</h1>
            <p class="mt-2 text-lg text-gray-200">Sistem Penilaian Kinerja Karyawan</p>
        </div>
        @if (Route::has('login'))
            <div class="flex justify-center space-x-4">
                @auth
                    <x-nav-link :href="route('dashboard')"
                        class="bg-white text-gray-800 px-4 py-2 rounded-lg shadow hover:bg-gray-100">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                @else
                    <x-nav-link :href="route('login')"
                        class="bg-white text-gray-800 px-4 py-2 rounded-lg shadow hover:bg-gray-100">
                        {{ __('Start') }}
                    </x-nav-link>

                @endauth
            </div>
        @endif
    </div>
</body>

</html>
