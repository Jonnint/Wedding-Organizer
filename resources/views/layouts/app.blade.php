<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AURALITE')</title>
    
    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-cream font-inter antialiased">
    <!-- Navbar with Glassmorphism -->
    <header id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
        <nav class="container mx-auto px-6 lg:px-20 py-6">
            <div class="flex items-center justify-between">
                <!-- Left Menu -->
                <ul class="hidden lg:flex items-center gap-10 font-montserrat text-sm tracking-wider">
                    <li>
                        <a href="{{ route('home') }}" class="text-cream hover:text-gold transition-colors duration-300 relative group">
                            BERANDA
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gold group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-cream hover:text-gold transition-colors duration-300 relative group">
                            TENTANG KAMI
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gold group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('layanan') }}" class="text-cream hover:text-gold transition-colors duration-300 relative group">
                            PRICELIST
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gold group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>
                </ul>

                <!-- Center Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="block">
                        <img src="{{ asset('images/logo.png') }}" alt="Auralite Logo" class="h-12 lg:h-14 transition-transform duration-300 hover:scale-110">
                    </a>
                </div>

                <!-- Right Menu -->
                <ul class="hidden lg:flex items-center gap-10 font-montserrat text-sm tracking-wider">
                    <li>
                        <a href="#" class="text-cream hover:text-gold transition-colors duration-300 relative group">
                            GALERI
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gold group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-cream hover:text-gold transition-colors duration-300 relative group">
                            LAYANAN
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gold group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kontak') }}" class="text-cream hover:text-gold transition-colors duration-300 relative group">
                            KONTAK
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gold group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>
                </ul>

                <!-- Auth Buttons -->
                <div class="hidden lg:flex items-center gap-4 ml-8">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" 
                               class="px-6 py-2.5 bg-gold/10 backdrop-blur-sm border border-gold/30 text-gold font-montserrat text-xs tracking-wider rounded-full hover:bg-gold hover:text-maroon transition-all duration-300">
                                DASHBOARD ADMIN
                            </a>
                        @else
                            <a href="{{ route('pesanan.index') }}" 
                               class="px-6 py-2.5 bg-gold/10 backdrop-blur-sm border border-gold/30 text-gold font-montserrat text-xs tracking-wider rounded-full hover:bg-gold hover:text-maroon transition-all duration-300">
                                PESANAN SAYA
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="px-6 py-2.5 border border-cream/30 text-cream font-montserrat text-xs tracking-wider rounded-full hover:bg-cream hover:text-maroon transition-all duration-300">
                                LOGOUT
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" 
                           class="px-8 py-3 bg-gold text-maroon font-montserrat text-xs tracking-wider rounded-full hover:bg-gold-light hover:shadow-lg hover:shadow-gold/30 transition-all duration-300">
                            DAFTAR / LOGIN
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden text-cream">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="fixed top-24 right-6 z-50 bg-green-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-lg shadow-xl animate-slide-down">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="font-inter">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="fixed top-24 right-6 z-50 bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-lg shadow-xl animate-slide-down">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="font-inter">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer - Minimalist with Gold Accent -->
    <footer class="relative bg-gradient-to-b from-maroon to-maroon-dark overflow-hidden">
        <!-- Decorative Top Line -->
        <div class="w-full h-px bg-gradient-to-r from-transparent via-gold to-transparent"></div>
        
        <div class="container mx-auto px-6 lg:px-20 py-20">
            <div class="max-w-7xl mx-auto">
                <div class="grid md:grid-cols-3 gap-12 lg:gap-16">
                    <!-- Logo Section -->
                    <div class="space-y-6">
                        <img src="{{ asset('images/logo2.png') }}" alt="Auralite Logo" class="h-16 opacity-90 hover:opacity-100 transition-opacity duration-300" />
                        <p class="font-inter text-cream/60 text-sm leading-relaxed max-w-xs">
                            Menciptakan momen pernikahan yang tak terlupakan dengan sentuhan kemewahan dan profesionalisme.
                        </p>
                        <!-- Social Media Icons -->
                        <div class="flex gap-4">
                            <a href="#" class="w-10 h-10 rounded-full border border-gold/30 flex items-center justify-center text-gold hover:bg-gold hover:text-maroon transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full border border-gold/30 flex items-center justify-center text-gold hover:bg-gold hover:text-maroon transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/><path d="M12 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full border border-gold/30 flex items-center justify-center text-gold hover:bg-gold hover:text-maroon transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Office Info -->
                    <div class="space-y-6">
                        <h4 class="font-playfair text-xl font-semibold text-gold">KANTOR</h4>
                        <div class="space-y-2 font-inter text-cream/70 text-sm leading-relaxed">
                            <p class="text-cream/90 font-medium">PT. Auralite Nusantara</p>
                            <p>Jalan Mawar No. 12A</p>
                            <p>Jakarta Selatan, DKI Jakarta</p>
                            <p>Kode Pos 12345</p>
                        </div>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="space-y-6">
                        <h4 class="font-playfair text-xl font-semibold text-gold">HUBUNGI KAMI</h4>
                        <div class="space-y-3 font-inter text-cream/70 text-sm">
                            <a href="tel:+62081234567" class="flex items-center gap-3 hover:text-gold transition-colors duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>+62 081234567</span>
                            </a>
                            <a href="tel:+62085678945" class="flex items-center gap-3 hover:text-gold transition-colors duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>+62 0856789452</span>
                            </a>
                            <a href="mailto:auralite@gmail.com" class="flex items-center gap-3 hover:text-gold transition-colors duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>auralite@gmail.com</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gold/10">
            <div class="container mx-auto px-6 lg:px-20 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="font-inter text-cream/50 text-sm">
                        © 2025 Auralite. All rights reserved.
                    </p>
                    <div class="flex gap-6 font-inter text-cream/50 text-sm">
                        <a href="#" class="hover:text-gold transition-colors duration-300">Privacy Policy</a>
                        <a href="#" class="hover:text-gold transition-colors duration-300">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button id="scroll-top" class="fixed bottom-8 right-8 w-12 h-12 bg-gold rounded-full flex items-center justify-center text-maroon shadow-lg hover:shadow-gold/50 transition-all duration-300 opacity-0 pointer-events-none z-40">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <!-- JavaScript for Navbar Glassmorphism & Scroll Effects -->
    <script>
        // Navbar Glassmorphism on Scroll
        const navbar = document.getElementById('navbar');
        const scrollTopBtn = document.getElementById('scroll-top');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                navbar.classList.add('backdrop-blur-xl', 'bg-maroon/80', 'shadow-2xl', 'shadow-maroon/20');
            } else {
                navbar.classList.remove('backdrop-blur-xl', 'bg-maroon/80', 'shadow-2xl', 'shadow-maroon/20');
            }
            
            // Scroll to top button
            if (window.scrollY > 500) {
                scrollTopBtn.classList.remove('opacity-0', 'pointer-events-none');
                scrollTopBtn.classList.add('opacity-100');
            } else {
                scrollTopBtn.classList.add('opacity-0', 'pointer-events-none');
                scrollTopBtn.classList.remove('opacity-100');
            }
        });
        
        // Scroll to top functionality
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                // Add mobile menu functionality here
                alert('Mobile menu - to be implemented');
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>
