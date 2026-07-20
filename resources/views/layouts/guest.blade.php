<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MyShop') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .myshop-bg {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            }
            .myshop-accent {
                color: #f43f5e;
            }
            .myshop-btn {
                background-color: #f43f5e;
            }
            .myshop-btn:hover {
                background-color: #e11d48;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 myshop-bg">

            <div class="mb-4">
                <a href="/" class="flex items-center gap-2 text-white text-2xl font-bold">
                    <span class="text-3xl">🛍️</span>
                    <span>My<span class="myshop-accent">Shop</span></span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-8 py-8 bg-white shadow-xl overflow-hidden sm:rounded-2xl border border-gray-100">
                {{ $slot }}
            </div>

            <p class="mt-6 text-sm text-gray-400">
                &copy; {{ date('Y') }} MyShop — Pakistan Ka Best Online Store
            </p>
        </div>
    </body>
</html>