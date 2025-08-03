<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TFN Music Platform') }} - @yield('title', 'Welcome')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        html {
            scroll-behavior: smooth;
        }

        .scroll-container {
            scroll-snap-type: x mandatory;
        }

        .scroll-item {
            scroll-snap-align: center;
        }

        .php-dynamic {
            border: 2px dashed #8b5cf6;
            position: relative;
        }

        .php-dynamic::after {
            content: "PHP";
            position: absolute;
            top: -10px;
            right: -10px;
            background: #8b5cf6;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            z-index: 10;
        }

        .pb-3\/4 {
            padding-bottom: 75%;
            position: relative;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 0.6;
            }
            50% {
                opacity: 0.3;
            }
        }

        .skeleton {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>

    @stack('styles')
</head>
<body
    class="bg-gray-50"
    x-data="{
        darkMode: localStorage.getItem('darkMode') === 'true',
        toggleDarkMode() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('darkMode', this.darkMode);
            this.updateTheme();
        },
        updateTheme() {
            if (this.darkMode) {
                document.body.classList.add('dark-theme');
                document.body.style.backgroundColor = '#1f2937';
                document.body.style.color = '#f9fafb';
            } else {
                document.body.classList.remove('dark-theme');
                document.body.style.backgroundColor = '#f9fafb';
                document.body.style.color = '#1f2937';
            }
        }
    }"
    x-init="updateTheme()"
>
{{-- Navigation--}}
@include('layouts.navigation')

{{-- Page Heading --}}
<!-- Page Heading -->
@if (isset($header))
    <header class="bg-white dark:bg-gray-800 shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            {{ $header }}
        </div>
    </header>
@endif

{{-- Notifications--}}
<x-notifications/>

{{-- Page Content --}}
<main class="container mx-auto px-4 py-8">
    @yield('content')
</main>

{{-- Footer--}}
@include('layouts.footer')

@stack('scripts')
</body>
</html>


