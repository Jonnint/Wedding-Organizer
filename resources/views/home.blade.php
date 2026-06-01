@extends('layouts.app')

@section('title', 'AURALITE - Beranda')

@section('content')
<main class="bg-white font-sans overflow-x-hidden">

    {{-- 1. HERO SECTION - Luxury Cinematic with Parallax --}}
    <section id="hero" class="relative h-screen flex items-center justify-center overflow-hidden">
        {{-- Background image with parallax effect --}}
        <div class="absolute inset-0 hero-parallax">
            <img src="{{ asset('images/hero11.png') }}" alt="Auralite Wedding"
                 class="w-full h-full object-cover scale-110">
            <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/40 to-black/70"></div>
        </div>

        {{-- Animated overlay pattern --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(212,175,55,0.1),transparent_50%)] animate-pulse"></div>
        </div>

        {{-- Content --}}
        <div class="relative z-10 container mx-auto px-6 lg:px-20 text-center">
            <div class="max-w-5xl mx-auto space-y-10">
                <p class="text-xs md:text-sm tracking-[0.5em] uppercase text-gold font-light opacity-0 animate-fade-in-down">
                    Wedding Organizer Profesional
                </p>

                <h1 class="font-playfair text-5xl md:text-7xl lg:text-8xl font-light text-white leading-[1.1] opacity-0 animate-fade-in-up-slow">
                    Wujudkan <span class="italic font-normal">Pernikahan</span>
                    <span class="block mt-4 text-gold font-normal animate-shimmer bg-gradient-to-r from-gold via-yellow-300 to-gold bg-[length:200%_auto] bg-clip-text text-transparent">Impian Anda</span>
                </h1>

                <p class="max-w-2xl mx-auto text-base md:text-xl text-white/90 font-light leading-relaxed opacity-0 animate-fade-in-up-delay">
                    Kami membantu merancang dan mengelola acara pernikahan yang elegan, nyaman, dan tak terlupakan.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6 pt-6 opacity-0 animate-fade-in-up-delay-2">
                    <a href="{{ route('kontak') }}"
                       class="group relative px-12 py-5 bg-gold text-white text-sm tracking-[0.25em] uppercase font-medium overflow-hidden
                              transition-all duration-500 hover:shadow-2xl hover:shadow-gold/40 hover:scale-105">
                        <span class="relative z-10">Hubungi Kami</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-gold via-yellow-400 to-gold bg-[length:200%_auto] animate-shimmer opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </a>
                    <a href="#services"
                       class="px-12 py-5 border-2 border-white/50 text-white text-sm tracking-[0.25em] uppercase font-light backdrop-blur-sm
                              hover:bg-white hover:text-maroon hover:border-white transition-all duration-500 hover:scale-105">
                        Lihat Layanan
                    </a>
                </div>
            </div>
        </div>

        {{-- Scroll indicator with animation --}}
        <div class="absolute bottom-12 left-1/2 -translate-x-1/2 opacity-0 animate-fade-in-up-delay-3">
            <div class="flex flex-col items-center gap-3 text-white/70 hover:text-gold transition-colors duration-300 cursor-pointer">
                <span class="text-[10px] tracking-[0.4em] uppercase font-light">Scroll</span>
                <div class="w-6 h-10 border-2 border-current rounded-full flex items-start justify-center p-2 animate-bounce">
                    <div class="w-1.5 h-1.5 bg-current rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SERVICES SECTION - Luxury Cards with Hover Effects --}}
    <section id="services" class="py-28 md:py-36 bg-gradient-to-b from-cream to-white relative overflow-hidden">
        {{-- Decorative elements --}}
        <div class="absolute top-0 left-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>
        
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            {{-- Header --}}
            <div class="max-w-3xl mx-auto text-center mb-24 scroll-reveal">
                <p class="text-xs md:text-sm tracking-[0.5em] uppercase text-gold mb-6 font-light">
                    Layanan Kami
                </p>
                <h2 class="font-playfair text-4xl md:text-6xl font-light text-maroon mb-8 leading-tight">
                    Layanan Pernikahan Lengkap
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-transparent via-gold to-transparent mx-auto mb-8"></div>
                <p class="text-base md:text-lg text-maroon/70 font-light leading-relaxed">
                    Kami menghadirkan layanan pernikahan yang dirancang sesuai impian dan kebutuhan pasangan
                </p>
            </div>

            {{-- Service Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
                {{-- Card 1 - Wedding Planning --}}
                <div class="group relative bg-white p-12 hover:shadow-2xl hover:shadow-gold/10 transition-all duration-700 border-t-4 border-gold overflow-hidden scroll-reveal">
                    <div class="absolute inset-0 bg-gradient-to-br from-gold/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10">
                        <div class="mb-8 transform group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500">
                            <svg class="w-14 h-14 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <h3 class="font-playfair text-2xl md:text-3xl font-normal text-maroon mb-6 group-hover:text-gold transition-colors duration-500">
                            Perencanaan Pernikahan
                        </h3>
                        <div class="space-y-4 text-sm text-maroon/70 leading-relaxed">
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Perencanaan acara pernikahan secara menyeluruh mulai dari konsep hingga pelaksanaan.</span>
                            </p>
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Penyusunan anggaran yang terarah dan sesuai kebutuhan pasangan.</span>
                            </p>
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Pendampingan selama proses persiapan hingga hari pernikahan berlangsung.</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Card 2 - Wedding Vendors --}}
                <div class="group relative bg-white p-12 hover:shadow-2xl hover:shadow-gold/10 transition-all duration-700 border-t-4 border-gold overflow-hidden scroll-reveal" style="animation-delay: 0.2s;">
                    <div class="absolute inset-0 bg-gradient-to-br from-gold/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10">
                        <div class="mb-8 transform group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500">
                            <svg class="w-14 h-14 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-playfair text-2xl md:text-3xl font-normal text-maroon mb-6 group-hover:text-gold transition-colors duration-500">
                            Vendor Pernikahan
                        </h3>
                        <div class="space-y-4 text-sm text-maroon/70 leading-relaxed">
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Membantu memilih vendor terbaik sesuai kebutuhan dan anggaran.</span>
                            </p>
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Rekomendasi vendor profesional yang berpengalaman.</span>
                            </p>
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Memudahkan koordinasi antara pasangan dan vendor yang dipilih.</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Card 3 - Wedding Venues --}}
                <div class="group relative bg-white p-12 hover:shadow-2xl hover:shadow-gold/10 transition-all duration-700 border-t-4 border-gold overflow-hidden scroll-reveal" style="animation-delay: 0.4s;">
                    <div class="absolute inset-0 bg-gradient-to-br from-gold/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10">
                        <div class="mb-8 transform group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500">
                            <svg class="w-14 h-14 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h3 class="font-playfair text-2xl md:text-3xl font-normal text-maroon mb-6 group-hover:text-gold transition-colors duration-500">
                            Lokasi Pernikahan
                        </h3>
                        <div class="space-y-4 text-sm text-maroon/70 leading-relaxed">
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Pilihan lokasi pernikahan yang elegan dan nyaman.</span>
                            </p>
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Membantu menyesuaikan venue dengan konsep acara.</span>
                            </p>
                            <p class="flex items-start gap-3">
                                <span class="text-gold mt-1">•</span>
                                <span>Tersedia berbagai pilihan lokasi sesuai kebutuhan dan kapasitas tamu.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.portfolio-section')

    {{-- 4. ABOUT / WHY CHOOSE US - Split Layout with Parallax --}}
    <section id="about" class="py-28 md:py-36 bg-gradient-to-b from-cream to-white relative overflow-hidden">
        {{-- Decorative elements --}}
        <div class="absolute top-1/2 left-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl -translate-x-1/2"></div>
        
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <div class="grid md:grid-cols-2 gap-16 lg:gap-24 items-center">
                {{-- Left - Image with Frame Effect --}}
                <div class="relative scroll-reveal">
                    <div class="relative overflow-hidden group">
                        <img src="{{ asset('images/hero2f1.png') }}" alt="About Auralite"
                             class="w-full h-[600px] object-cover transition-transform duration-1000 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-maroon/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    </div>
                    {{-- Decorative Frame --}}
                    <div class="absolute inset-0 border-4 border-gold -translate-x-8 -translate-y-8 -z-10 transition-transform duration-700 group-hover:-translate-x-6 group-hover:-translate-y-6"></div>
                    {{-- Floating Badge --}}
                    <div class="absolute -bottom-8 -right-8 bg-gold text-white p-8 shadow-2xl">
                        <p class="font-playfair text-5xl font-bold mb-1">40+</p>
                        <p class="text-xs tracking-[0.2em] uppercase">Mitra</p>
                    </div>
                </div>

                {{-- Right - Content --}}
                <div class="space-y-8 scroll-reveal" style="animation-delay: 0.2s;">
                    <div>
                        <p class="text-xs md:text-sm tracking-[0.5em] uppercase text-gold mb-6 font-light">
                            Tentang Kami
                        </p>
                        <h2 class="font-playfair text-4xl md:text-6xl font-light text-maroon mb-8 leading-tight">
                            Wujudkan Pernikahan
                            <span class="block text-gold mt-2">Impian Anda</span>
                        </h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-gold to-transparent mb-8"></div>
                    </div>

                    <div class="space-y-6 text-maroon/70 leading-relaxed text-base">
                        <p>
                            Auralite adalah Wedding Organizer yang membantu mewujudkan pernikahan yang elegan, terencana, dan berkesan. Kami berkomitmen memberikan pelayanan terbaik mulai dari tahap perencanaan hingga pelaksanaan acara.
                        </p>
                        <p>
                            Dengan pengalaman dalam menangani berbagai konsep pernikahan, kami membantu pasangan menemukan venue, vendor, serta konsep acara yang sesuai dengan kebutuhan dan impian mereka.
                        </p>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-2 gap-8 pt-8 border-t border-gold/20">
                        <div class="group">
                            <p class="font-playfair text-6xl text-gold mb-3 transition-transform duration-500 group-hover:scale-110">250+</p>
                            <p class="text-sm tracking-[0.2em] uppercase text-maroon/70">Acara Pernikahan</p>
                        </div>
                        <div class="group">
                            <p class="font-playfair text-6xl text-gold mb-3 transition-transform duration-500 group-hover:scale-110">40+</p>
                            <p class="text-sm tracking-[0.2em] uppercase text-maroon/70">Mitra Profesional</p>
                        </div>
                    </div>

                    <div class="pt-6">
                        <a href="{{ route('about') }}"
                           class="group inline-block relative px-12 py-5 bg-gold text-white text-sm tracking-[0.25em] uppercase font-medium overflow-hidden
                                  transition-all duration-500 hover:shadow-2xl hover:shadow-gold/40 hover:scale-105">
                            <span class="relative z-10">Pelajari Lebih Lanjut</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-gold-dark via-gold to-gold-dark bg-[length:200%_auto] animate-shimmer opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. TESTIMONIALS - Luxury Carousel Style --}}
    <section id="testimonials" class="py-28 md:py-36 bg-white relative overflow-hidden">
        {{-- Decorative Quote Background --}}
        <div class="absolute top-20 left-10 text-gold/5 pointer-events-none">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/>
            </svg>
        </div>
        <div class="absolute bottom-20 right-10 text-gold/5 pointer-events-none rotate-180">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/>
            </svg>
        </div>
        
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            {{-- Header --}}
            <div class="max-w-3xl mx-auto text-center mb-24 scroll-reveal">
                <p class="text-xs md:text-sm tracking-[0.5em] uppercase text-gold mb-6 font-light">
                    Client Reviews
                </p>
                <h2 class="font-playfair text-4xl md:text-6xl font-light text-maroon mb-8 leading-tight">
                    What Our Clients Are Saying
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-transparent via-gold to-transparent mx-auto"></div>
            </div>

            {{-- Testimonial Card --}}
            <div class="max-w-5xl mx-auto scroll-reveal">
                <div class="relative bg-gradient-to-br from-cream to-white p-12 md:p-20 shadow-2xl shadow-gold/10 overflow-hidden">
                    {{-- Decorative Corner Elements --}}
                    <div class="absolute top-0 left-0 w-20 h-20 border-t-4 border-l-4 border-gold"></div>
                    <div class="absolute bottom-0 right-0 w-20 h-20 border-b-4 border-r-4 border-gold"></div>
                    
                    {{-- Quote Icon --}}
                    <div class="absolute top-10 left-10 text-gold/20">
                        <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/>
                        </svg>
                    </div>

                    <div class="relative z-10">
                        {{-- Stars --}}
                        <div class="flex justify-center gap-2 text-gold mb-8">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        
                        <p class="text-xl md:text-2xl text-maroon/80 font-light leading-relaxed mb-10 italic text-center max-w-3xl mx-auto">
                            "Dari sesi konsultasi pertama sampai resepsi selesai, tim Auralite selalu satu langkah di depan. 
                            Semua detail adat, busana, hingga dekorasi terasa sangat kami banget — mewah tapi tetap hangat. 
                            Kami dan keluarga benar-benar bisa menikmati hari itu tanpa rasa khawatir."
                        </p>

                        <div class="flex flex-col md:flex-row items-center justify-center gap-6 border-t border-gold/20 pt-8">
                            <div class="text-center md:text-left">
                                <p class="font-playfair text-2xl text-gold mb-2">Nadia & Reza</p>
                                <p class="text-sm tracking-[0.2em] uppercase text-maroon/60">Jakarta, 2025</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. CTA SECTION - Luxury with Parallax --}}
    <section id="cta" class="relative py-36 md:py-48 overflow-hidden">
        {{-- Background Image with Parallax --}}
        <div class="absolute inset-0 cta-parallax">
            <img src="{{ asset('images/hero1.png') }}" alt="Contact Us"
                 class="w-full h-full object-cover scale-110">
            <div class="absolute inset-0 bg-gradient-to-r from-maroon/95 via-maroon/90 to-maroon/95"></div>
        </div>

        {{-- Animated Overlay Pattern --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(212,175,55,0.2),transparent_70%)] animate-pulse"></div>
        </div>

        {{-- Content --}}
        <div class="relative z-10 container mx-auto px-6 lg:px-20">
            <div class="max-w-4xl mx-auto text-center text-white scroll-reveal">
                <p class="text-xs md:text-sm tracking-[0.5em] uppercase text-gold mb-8 font-light">
                    Siap Memulai?
                </p>
                <h2 class="font-playfair text-5xl md:text-6xl lg:text-7xl font-light mb-10 leading-tight">
                    Siap Mewujudkan
                    <span class="block text-gold mt-4 animate-shimmer bg-gradient-to-r from-gold via-yellow-300 to-gold bg-[length:200%_auto] bg-clip-text text-transparent">Pernikahan Impian Anda?</span>
                </h2>
                <div class="w-32 h-1 bg-gradient-to-r from-transparent via-gold to-transparent mx-auto mb-10"></div>
                <p class="text-base md:text-xl text-white/80 font-light leading-relaxed mb-14 max-w-2xl mx-auto">
                    Kami siap membantu merencanakan hari spesial Anda dengan konsep yang elegan, terorganisir, dan berkesan.
                </p>
                <a href="{{ route('kontak') }}"
                   class="group inline-block relative px-14 py-6 bg-gold text-white text-sm tracking-[0.3em] uppercase font-medium overflow-hidden
                          transition-all duration-500 hover:shadow-2xl hover:shadow-gold/50 hover:scale-105">
                    <span class="relative z-10">Konsultasi Sekarang</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-gold via-yellow-400 to-gold bg-[length:200%_auto] animate-shimmer opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </a>
            </div>
        </div>

        {{-- Decorative Bottom Wave --}}
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="w-full h-24 text-white" preserveAspectRatio="none" viewBox="0 0 1440 74" fill="currentColor">
                <path d="M0,32L80,37.3C160,43,320,53,480,56C640,59,800,53,960,45.3C1120,37,1280,27,1360,21.3L1440,16L1440,74L1360,74C1280,74,1120,74,960,74C800,74,640,74,480,74C320,74,160,74,80,74L0,74Z"></path>
            </svg>
        </div>
    </section>

</main>

@push('scripts')
<script>
    // Parallax Effect on Scroll
    document.addEventListener('DOMContentLoaded', function() {
        const heroParallax = document.querySelector('.hero-parallax');
        const ctaParallax = document.querySelector('.cta-parallax');
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            if (heroParallax) {
                const heroOffset = scrolled * 0.5;
                heroParallax.style.transform = `translateY(${heroOffset}px)`;
            }
            
            if (ctaParallax) {
                const ctaSection = document.getElementById('cta');
                if (ctaSection) {
                    const ctaSectionTop = ctaSection.offsetTop;
                    const ctaOffset = (scrolled - ctaSectionTop) * 0.3;
                    ctaParallax.style.transform = `translateY(${ctaOffset}px)`;
                }
            }
        });
        
        // Intersection Observer for Scroll Reveal
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    entry.target.style.transition = 'opacity 0.8s ease-out, transform 0.8s ease-out';
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.scroll-reveal').forEach(el => {
            observer.observe(el);
        });
    });
</script>
@endpush
@endsection
