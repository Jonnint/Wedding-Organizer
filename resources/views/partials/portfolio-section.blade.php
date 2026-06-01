{{-- 3. PORTFOLIO GALLERY - Grid 2x2 Sederhana dan Rapi --}}
<section id="portfolio" class="py-28 md:py-36 bg-white relative overflow-hidden">
    <div class="container mx-auto px-6 lg:px-20">
        {{-- Header --}}
        <div class="max-w-3xl mx-auto text-center mb-16 scroll-reveal">
            <p class="text-xs md:text-sm tracking-[0.5em] uppercase text-gold mb-6 font-light">
                Portofolio Kami
            </p>
            <h2 class="font-playfair text-4xl md:text-6xl font-light text-maroon mb-8 leading-tight">
                Momen Pernikahan Berkesan
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-transparent via-gold to-transparent mx-auto mb-8"></div>
            <p class="text-base md:text-lg text-maroon/70 font-light leading-relaxed">
                Kumpulan dokumentasi pernikahan yang telah kami tangani dengan penuh dedikasi dan keindahan
            </p>
        </div>

        {{-- Grid 2x2 - 4 Gambar Rapi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">

            {{-- Gambar 1 - hero3f1 --}}
            <div class="group relative overflow-hidden scroll-reveal">
                <img src="{{ asset('images/hero3f1.png') }}" alt="Pernikahan Elegan 1"
                     class="w-full h-72 md:h-80 object-cover transition-transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-maroon/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                    <div class="w-12 h-0.5 bg-gold mb-2"></div>
                </div>
            </div>

            {{-- Gambar 2 - hero3f2 --}}
            <div class="group relative overflow-hidden scroll-reveal" style="animation-delay: 0.1s;">
                <img src="{{ asset('images/hero3f2.png') }}" alt="Pernikahan Elegan 2"
                     class="w-full h-72 md:h-80 object-cover transition-transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-maroon/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                    <div class="w-12 h-0.5 bg-gold mb-2"></div>
                </div>
            </div>

            {{-- Gambar 3 - hero3f3 --}}
            <div class="group relative overflow-hidden scroll-reveal" style="animation-delay: 0.2s;">
                <img src="{{ asset('images/hero3f3.png') }}" alt="Pernikahan Elegan 3"
                     class="w-full h-72 md:h-80 object-cover transition-transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-maroon/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                    <div class="w-12 h-0.5 bg-gold mb-2"></div>
                </div>
            </div>

            {{-- Gambar 4 - hero3f4 --}}
            <div class="group relative overflow-hidden scroll-reveal" style="animation-delay: 0.3s;">
                <img src="{{ asset('images/hero3f4.png') }}" alt="Pernikahan Elegan 4"
                     class="w-full h-72 md:h-80 object-cover transition-transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-maroon/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                    <div class="w-12 h-0.5 bg-gold mb-2"></div>
                </div>
            </div>

        </div>

        {{-- Tombol Lihat Semua --}}
        <div class="text-center mt-16 scroll-reveal">
            <a href="{{ route('layanan') }}"
               class="group inline-block relative px-14 py-5 border-2 border-gold text-gold text-sm tracking-[0.25em] uppercase font-medium overflow-hidden
                      transition-all duration-500 hover:text-white hover:scale-105">
                <span class="relative z-10">Lihat Semua Portofolio</span>
                <div class="absolute inset-0 bg-gold transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            </a>
        </div>
    </div>
</section>
