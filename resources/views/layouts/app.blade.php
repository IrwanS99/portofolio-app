<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Portfolio') }} - @yield('title', 'Welcome')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN (fallback) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Figtree', 'ui-sans-serif', 'system-ui'],
                    }
                }
            }
        }
    </script>

    <!-- Fallback CSS untuk basic styling -->
    <link href="{{ asset('css/fallback.css') }}" rel="stylesheet">

    <!-- Custom styles to ensure proper loading -->
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
    </style>

    <!-- Scripts -->
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Fallback CSS jika Vite build tidak tersedia -->
        <link href="{{ asset('resources/css/app.css') }}" rel="stylesheet">
        <script src="{{ asset('resources/js/app.js') }}"></script>
    @endif
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">
                        Portfolio
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Home</a>
                    <a href="{{ route('skills') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Skills</a>
                    <a href="{{ route('projects') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Projects</a>
                    <a href="{{ route('experience') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Experience</a>
                    <a href="{{ route('education') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Education</a>
                    <a href="{{ route('certifications') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Certifications</a>
                    <a href="{{ route('testimonials') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Testimonials</a>
                    <a href="{{ route('contact') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Contact</a>

                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Admin Login</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button class="text-gray-600 hover:text-gray-900" id="mobile-menu-button">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Home</a>
                <a href="{{ route('skills') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Skills</a>
                <a href="{{ route('projects') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Projects</a>
                <a href="{{ route('experience') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Experience</a>
                <a href="{{ route('education') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Education</a>
                <a href="{{ route('certifications') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Certifications</a>
                <a href="{{ route('testimonials') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Testimonials</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-600 hover:text-gray-900">Contact</a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-green-600 hover:text-green-900">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="block px-3 py-2">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-900">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-blue-600 hover:text-blue-900">Admin Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Portfolio</h3>
                    <p class="text-gray-300">Building amazing web experiences with modern technologies.</p>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <div class="space-y-2">
                        <a href="{{ route('projects') }}" class="block text-gray-300 hover:text-white transition-colors">Projects</a>
                        <a href="{{ route('skills') }}" class="block text-gray-300 hover:text-white transition-colors">Skills</a>
                        <a href="{{ route('contact') }}" class="block text-gray-300 hover:text-white transition-colors">Contact</a>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Connect</h3>
                    <div class="flex space-x-4">
                        <!-- Social links will be populated dynamically -->
                        @if(isset($socialLinks))
                            @foreach($socialLinks as $social)
                                <a href="{{ $social->url }}" target="_blank" class="text-gray-300 hover:text-white transition-colors">
                                    {{ $social->platform }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">&copy; {{ date('Y') }} Irwan Sanjaya. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @livewireScripts

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
