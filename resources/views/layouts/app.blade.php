<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        <title>{{ config('app.name', 'Portfolio Yalink') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
        
        <!-- TailwindCSS (plus fiable que les CSS locaux) -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <!-- Navigation CSS -->
        <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
        
        <!-- Configuration Tailwind -->
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            primary: '#0066cc',
                            secondary: '#17a2b8'
                        }
                    }
                }
            }
        </script>

        <!-- CSS intégré pour éviter les problèmes de chargement -->
        <style>
            /* Variables CSS */
            :root {
                --primary-color: #0066cc;
                --secondary-color: #17a2b8;
                --text-dark: #343a40;
                --text-light: #f8f9fa;
                --bg-light: #f8f9fa;
            }

            /* Base styles */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;
                line-height: 1.6;
                color: var(--text-dark);
                background-color: var(--bg-light);
                transition: all 0.3s ease;
            }

            /* Dark mode */
            [data-theme="dark"] {
                --text-dark: #f8f9fa;
                --bg-light: #1a1a1a;
            }

            .dark {
                background-color: #1a1a1a;
                color: #f8f9fa;
            }

            .dark .bg-white {
                background-color: #2d2d2d !important;
                color: #f8f9fa !important;
            }

            .dark .text-gray-900 {
                color: #f8f9fa !important;
            }

            .dark .text-gray-600 {
                color: #cbd5e1 !important;
            }

            .dark .border-gray-200 {
                border-color: #404040 !important;
            }

            /* Animations */
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }

            .animate-fadeIn {
                animation: fadeIn 0.6s ease-out;
            }

            .animate-float {
                animation: float 3s ease-in-out infinite;
            }

            /* Hover effects */
            .hover-scale:hover {
                transform: scale(1.05);
                transition: transform 0.3s ease;
            }

            .hover-shadow:hover {
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                transition: box-shadow 0.3s ease;
            }

            /* Custom gradients */
            .gradient-blue {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .gradient-green {
                background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
            }

            .gradient-purple {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            /* Buttons */
            .btn-primary {
                background: linear-gradient(135deg, var(--primary-color) 0%, #004499 100%);
                color: white;
                padding: 12px 24px;
                border-radius: 8px;
                border: none;
                font-weight: 600;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(0, 102, 204, 0.3);
                color: white;
                text-decoration: none;
            }

            /* Navigation */
            .nav-link {
                color: var(--text-dark);
                text-decoration: none;
                padding: 8px 16px;
                border-radius: 6px;
                transition: all 0.3s ease;
                font-weight: 500;
            }

            .nav-link:hover {
                background-color: rgba(0, 102, 204, 0.1);
                color: var(--primary-color);
                text-decoration: none;
            }

            .nav-link.active {
                background-color: var(--primary-color);
                color: white;
            }

            /* Cards */
            .card {
                background: white;
                border-radius: 16px;
                padding: 24px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
                transition: all 0.3s ease;
                border: 1px solid #e5e7eb;
            }

            .card:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            }

            /* Responsive */
            @media (max-width: 768px) {
                .container {
                    padding: 0 16px;
                }
                
                h1 {
                    font-size: 2rem !important;
                }
                
                h2 {
                    font-size: 1.75rem !important;
                }
            }

            /* Utilities */
            .text-gradient {
                background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .glass-effect {
                background: rgba(255, 255, 255, 0.25);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.18);
            }

            /* Loading states */
            .loading {
                opacity: 0.7;
                pointer-events: none;
            }

            .loading::after {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 20px;
                height: 20px;
                margin: -10px 0 0 -10px;
                border: 2px solid #ccc;
                border-top-color: var(--primary-color);
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to { transform: rotate(360deg); }
            }

            /* WhatsApp button */
            .whatsapp-btn {
                background: #25D366;
                color: white;
                padding: 12px 24px;
                border-radius: 25px;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
            }

            .whatsapp-btn:hover {
                background: #20b358;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
                color: white;
                text-decoration: none;
            }

            /* Consultation buttons */
            .consultation-express {
                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            }

            .consultation-standard {
                background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            }

            .consultation-premium {
                background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            }

            /* Image optimizations */
            img {
                max-width: 100%;
                height: auto;
                loading: lazy;
            }

            /* Error states */
            .error {
                color: #dc2626;
                background-color: #fef2f2;
                border: 1px solid #fecaca;
                padding: 12px;
                border-radius: 8px;
                margin: 16px 0;
            }

            .success {
                color: #059669;
                background-color: #f0fdf4;
                border: 1px solid #bbf7d0;
                padding: 12px;
                border-radius: 8px;
                margin: 16px 0;
            }

            /* Print styles */
            @media print {
                .no-print {
                    display: none !important;
                }
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow transition-colors duration-300">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="py-6">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Scripts de fin de page -->
        <script>
            // Gestion du thème sombre
            function toggleTheme() {
                const html = document.documentElement;
                const isDark = html.classList.contains('dark');
                
                if (isDark) {
                    html.classList.remove('dark');
                    html.setAttribute('data-theme', 'light');
                    localStorage.setItem('theme', 'light');
                } else {
                    html.classList.add('dark');
                    html.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                }
            }

            // Appliquer le thème au chargement
            document.addEventListener('DOMContentLoaded', function() {
                const theme = localStorage.getItem('theme') || 'light';
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            });

            // Animation au scroll
            const observeElements = () => {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('animate-fadeIn');
                        }
                    });
                });

                document.querySelectorAll('.card, .animate-on-scroll').forEach(el => {
                    observer.observe(el);
                });
            };

            // Initialiser les animations
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', observeElements);
            } else {
                observeElements();
            }

            // Gestion des erreurs d'images
            document.addEventListener('DOMContentLoaded', function() {
                const images = document.querySelectorAll('img');
                images.forEach(img => {
                    img.onerror = function() {
                        this.style.display = 'none';
                        console.warn('Failed to load image:', this.src);
                    };
                });
            });

            // Performance monitoring
            window.addEventListener('load', function() {
                const loadTime = performance.now();
                console.log('Page loaded in', Math.round(loadTime), 'ms');
            });
        </script>
    </body>
</html>
