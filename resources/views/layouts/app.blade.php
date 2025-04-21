<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        <title>{{ config('app.name', 'Yalink | Portfolio') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <!-- Custom CSS -->
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
        <link rel="stylesheet" href="{{ asset('css/background-styles.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .app-container {
                min-height: calc(100vh - 100px);
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
            
            <!-- Footer -->
            <footer class="bg-gray-900 mt-12">
                <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        <div class="col-span-1">
                            <div class="text-white font-bold text-2xl mb-4">Yalink</div>
                            <p class="text-gray-400">Experts en développement mobile et web</p>
                            <div class="flex space-x-4 mt-4">
                                <a href="#" class="text-gray-400 hover:text-white transition">
                                    <i class="ri-facebook-fill text-xl"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-white transition">
                                    <i class="ri-twitter-fill text-xl"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-white transition">
                                    <i class="ri-linkedin-fill text-xl"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-white transition">
                                    <i class="ri-instagram-fill text-xl"></i>
                                </a>
                            </div>
                        </div>
                        <div class="col-span-1">
                            <h3 class="text-white font-semibold mb-4">Services</h3>
                            <ul class="space-y-2">
                                <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Applications mobiles</a></li>
                                <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Développement web</a></li>
                                <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">E-commerce</a></li>
                                <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Maintenance</a></li>
                            </ul>
                        </div>
                        <div class="col-span-1">
                            <h3 class="text-white font-semibold mb-4">Plan du site</h3>
                            <ul class="space-y-2">
                                <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">Accueil</a></li>
                                <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos</a></li>
                                <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Nos services</a></li>
                                <li><a href="{{ route('portfolio') }}" class="text-gray-400 hover:text-white transition">Réalisations</a></li>
                                <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
                            </ul>
                        </div>
                        <div class="col-span-1">
                            <h3 class="text-white font-semibold mb-4">Contact</h3>
                            <ul class="space-y-2">
                                <li class="flex items-start">
                                    <i class="ri-map-pin-line text-gray-400 mt-1 mr-2"></i>
                                    <span class="text-gray-400">123 Avenue de l'Innovation, 75000 Paris</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="ri-phone-line text-gray-400 mr-2"></i>
                                    <span class="text-gray-400">+33 (0)1 23 45 67 89</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="ri-mail-line text-gray-400 mr-2"></i>
                                    <span class="text-gray-400">contact@yalink.com</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-8 pt-8 border-t border-gray-700 text-center">
                        <p class="text-gray-400">&copy; 2025 Yalink. Tous droits réservés.</p>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Scripts Bootstrap -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
