@extends('layouts.app')

@section('title', 'Tentang Kami - AURALITE')

@push('styles')
    {{-- Google Fonts untuk Playfair Display & Montserrat --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Montserrat:wght@400;500;600&display=swap"
        rel="stylesheet">

    {{-- AOS (Animate On Scroll) CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
@endpush

@section('content')
    <main class="bg-[#120509] text-[#F5EEE6]">
        {{-- HERO SECTION --}}
        <section
            class="relative min-h-[80vh] flex items-center overflow-hidden bg-gradient-to-b from-[#2D0B13] via-black to-[#2D0B13]">
            {{-- Background slider --}}
            <div class="absolute inset-0 opacity-40" data-slider>
                <div
                    class="absolute inset-0 transition-opacity duration-1000 ease-out pointer-events-none"
                    data-slide="0">
                    <img src="{{ asset('images/Rectangle 16.png') }}" alt="Auralite Wedding"
                        class="w-full h-full object-cover">
                </div>
                <div
                    class="absolute inset-0 opacity-0 transition-opacity duration-1000 ease-out pointer-events-none"
                    data-slide="1">
                    <img src="{{ asset('images/Frame 1.png') }}" alt="Auralite Ceremony"
                        class="w-full h-full object-cover">
                </div>
                <div
                    class="absolute inset-0 opacity-0 transition-opacity duration-1000 ease-out pointer-events-none"
                    data-slide="2">
                    <img src="{{ asset('images/Rectangle 18.png') }}" alt="Auralite Reception"
                        class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-[#2D0B13]/80 to-black/70"></div>
            </div>

            <div class="relative z-10 w-full">
                <div class="max-w-6xl mx-auto px-6 lg:px-10 py-20">
                    <div class="grid gap-16 lg:grid-cols-[1.3fr_1fr] items-center">
                        <div class="space-y-8" data-aos="fade-right">
                            <p
                                class="tracking-[0.35em] uppercase text-xs md:text-sm text-[#D4AF37]/80 font-[Montserrat]">
                                The Auralite Wedding
                            </p>
                            <h1
                                class="text-4xl md:text-5xl lg:text-6xl leading-tight font-[Playfair_Display] text-[#F5EEE6]">
                                Luxury Wedding
                                <span class="block text-[#D4AF37]">Experience in Every Detail</span>
                            </h1>
                            <p class="max-w-xl text-sm md:text-base text-[#F5EEE6]/80 font-[Montserrat]">
                                Dari persiapan hingga hari bahagia, Auralite menghadirkan pengalaman
                                pernikahan yang modern, elegan, dan sarat sentuhan tradisi. Setiap detail
                                dirancang untuk memancarkan kemewahan yang hangat dan berkelas.
                            </p>
                            <div class="flex flex-wrap items-center gap-4 pt-4">
                                <a href="#profil"
                                    class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37] bg-[#D4AF37] px-8 py-3 text-sm font-[Montserrat] uppercase tracking-[0.18em] text-[#2D0B13] hover:bg-transparent hover:text-[#D4AF37] transition-colors duration-300"
                                    data-aos="fade-up" data-aos-delay="150">
                                    Explore Our Story
                                </a>
                                <div class="flex items-center gap-4 text-xs md:text-sm font-[Montserrat] text-[#F5EEE6]/70"
                                    data-aos="fade-up" data-aos-delay="250">
                                    <div class="h-px w-10 bg-[#D4AF37]/70"></div>
                                    <span>Curated for discerning couples</span>
                                </div>
                            </div>
                        </div>

                        <div class="lg:justify-self-end" data-aos="fade-left">
                            <div
                                class="relative rounded-[32px] border border-[#D4AF37]/50 bg-white/5 backdrop-blur-xl px-8 py-10 shadow-[0_24px_80px_rgba(0,0,0,0.75)]">
                                <div
                                    class="absolute -top-10 -right-4 h-24 w-24 rounded-full border border-[#D4AF37]/40 bg-gradient-to-b from-[#D4AF37]/50 to-transparent blur-[1px]">
                                </div>
                                <div class="relative space-y-6">
                                    <div class="flex justify-center">
                                        <div
                                            class="relative inline-flex h-32 w-32 items-center justify-center overflow-hidden rounded-full border border-[#D4AF37]/70 bg-[#120509] shadow-[0_0_0_1px_rgba(245,238,230,0.06)]">
                                            <img src="{{ asset('images/Rectangle 16.png') }}" alt="Founder"
                                                class="h-full w-full object-cover">
                                        </div>
                                    </div>
                                    <div class="space-y-1 text-center">
                                        <h2 class="text-xl font-semibold tracking-wide text-[#F5EEE6] font-[Playfair_Display]">
                                            Amelia Lisa
                                        </h2>
                                        <p class="text-xs uppercase tracking-[0.3em] text-[#D4AF37] font-[Montserrat]">
                                            Founder &amp; Creative Director
                                        </p>
                                    </div>
                                    <p class="text-xs md:text-sm leading-relaxed text-[#F5EEE6]/70 font-[Montserrat]">
                                        Berawal dari Sanggar Liza di tahun 1978, kini berevolusi menjadi
                                        Auralite – rumah bagi pernikahan modern dengan sentuhan tradisi
                                        yang tak lekang oleh waktu.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- PROFIL / OUR STORY --}}
        <section id="profil"
            class="relative py-20 md:py-24 lg:py-28 bg-[#120509]">
            <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-black/40 to-transparent"></div>
            <div class="max-w-6xl mx-auto px-6 lg:px-10 relative z-10">
                <div class="grid gap-16 lg:grid-cols-[1.3fr_1fr] items-start">
                    <div data-aos="fade-up">
                        <p
                            class="mb-4 text-xs md:text-sm font-[Montserrat] uppercase tracking-[0.35em] text-[#D4AF37]/80">
                            Our Story
                        </p>
                        <h2
                            class="mb-8 max-w-xl text-3xl md:text-4xl font-[Playfair_Display] text-[#F5EEE6] leading-snug">
                            Dari Sanggar Tradisional Menjadi
                            <span class="text-[#D4AF37]">Luxury Wedding House</span>
                        </h2>
                        <div class="space-y-5 text-sm md:text-base text-[#F5EEE6]/75 font-[Montserrat] leading-relaxed">
                            <p>
                                Pada awalnya dikenal sebagai Sanggar Liza, sebuah sanggar tata rias dan
                                tata busana tradisional yang didirikan oleh Ibu Liza pada tahun 1978.
                                Berawal dari salon kecantikan sederhana, Sanggar Liza tumbuh menjadi
                                rumah rias yang dipercaya banyak pengantin di Indonesia.
                            </p>
                            <p>
                                Seiring berjalannya waktu dan perubahan generasi, Sanggar Liza
                                berevolusi menjadi House of Liza hingga kini bertransformasi sebagai
                                <span class="text-[#D4AF37]">The Auralite Wedding</span> – sebuah
                                one stop wedding service yang menggabungkan kearifan lokal dengan
                                estetika modern yang berkelas.
                            </p>
                            <p>
                                Kini Auralite menghadirkan layanan yang lengkap mulai dari tata rias,
                                tata busana, fotografi, dekorasi, hingga pengelolaan upacara adat,
                                semuanya dikurasi dengan standard luxury untuk menciptakan momen
                                pernikahan yang abadi.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-6" data-aos="fade-left" data-aos-delay="150">
                        <div
                            class="rounded-3xl border border-[#D4AF37]/40 bg-white/5 p-6 md:p-7 backdrop-blur-xl shadow-[0_20px_80px_rgba(0,0,0,0.8)]">
                            <p class="mb-4 text-xs uppercase tracking-[0.32em] text-[#D4AF37] font-[Montserrat]">
                                One Stop Wedding Service
                            </p>
                            <ul class="space-y-3 text-xs md:text-sm text-[#F5EEE6]/75 font-[Montserrat]">
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 h-6 w-6 flex items-center justify-center rounded-full border border-[#D4AF37]/60 text-[10px] text-[#D4AF37]">
                                        01
                                    </span>
                                    <p>Make up &amp; hair-do untuk pengantin dan keluarga dengan standar
                                        premium.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 h-6 w-6 flex items-center justify-center rounded-full border border-[#D4AF37]/60 text-[10px] text-[#D4AF37]">
                                        02
                                    </span>
                                    <p>Tata busana tradisional dan modern yang dikurasi khusus untuk
                                        mencerminkan karakter pengantin.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 h-6 w-6 flex items-center justify-center rounded-full border border-[#D4AF37]/60 text-[10px] text-[#D4AF37]">
                                        03
                                    </span>
                                    <p>Photography dan videography yang menangkap setiap emosi dan detail
                                        keindahan acara.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-1 h-6 w-6 flex items-center justify-center rounded-full border border-[#D4AF37]/60 text-[10px] text-[#D4AF37]">
                                        04
                                    </span>
                                    <p>Pengelolaan upacara adat secara menyeluruh dengan pemahaman yang
                                        dalam terhadap budaya.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- VISION & MISSION --}}
        <section id="vision"
            class="relative py-20 md:py-24 lg:py-28 bg-gradient-to-b from-[#120509] via-[#2D0B13] to-[#120509]">
            <div class="max-w-6xl mx-auto px-6 lg:px-10">
                <div class="grid gap-14 lg:grid-cols-[1.05fr_1.25fr] items-center">
                    <div class="relative" data-aos="zoom-in-up">
                        <div
                            class="relative overflow-hidden rounded-[32px] border border-[#D4AF37]/40 bg-white/5 backdrop-blur-xl shadow-[0_28px_90px_rgba(0,0,0,0.85)]">
                            <img src="{{ asset('images/Frame 1.png') }}" alt="Auralite Vision"
                                class="h-full w-full object-cover">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-7 md:p-8">
                                <p
                                    class="inline-flex items-center gap-2 rounded-full bg-black/40 px-4 py-2 text-[10px] md:text-xs uppercase tracking-[0.3em] text-[#F5EEE6]/80 font-[Montserrat] backdrop-blur">
                                    Curated Wedding Moments
                                </p>
                                <p class="mt-3 text-sm text-[#F5EEE6]/80 font-[Montserrat] max-w-xs">
                                    Setiap sudut, cahaya, dan detail kami desain untuk mengabadikan kisah
                                    cinta Anda dengan cara yang paling elegan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8" data-aos="fade-left" data-aos-delay="150">
                        <div class="space-y-3">
                            <p
                                class="text-xs md:text-sm font-[Montserrat] uppercase tracking-[0.35em] text-[#D4AF37]/80">
                                Vision &amp; Mission
                            </p>
                            <h2
                                class="text-3xl md:text-4xl font-[Playfair_Display] text-[#F5EEE6] leading-snug max-w-xl">
                                Visi yang Menginspirasi,
                                <span class="text-[#D4AF37]">Misi yang Menguatkan</span>
                            </h2>
                        </div>

                        <div class="space-y-6">
                            <div
                                class="rounded-3xl border border-[#D4AF37]/40 bg-black/20 p-6 md:p-7 backdrop-blur-xl hover:border-[#D4AF37] hover:shadow-[0_0_35px_rgba(212,175,55,0.35)] transition-all duration-300">
                                <h3
                                    class="mb-3 text-xs md:text-sm font-[Montserrat] uppercase tracking-[0.32em] text-[#D4AF37]">
                                    Our Vision
                                </h3>
                                <p class="text-sm md:text-base text-[#F5EEE6]/80 font-[Montserrat] leading-relaxed">
                                    Menjadi penyedia jasa layanan lengkap pernikahan tradisional maupun
                                    modern yang menjadi kebanggaan Indonesia dan melayani seluruh
                                    pengantin di penjuru dunia.
                                </p>
                            </div>

                            <div
                                class="rounded-3xl border border-[#D4AF37]/40 bg-black/20 p-6 md:p-7 backdrop-blur-xl hover:border-[#D4AF37] hover:shadow-[0_0_35px_rgba(212,175,55,0.35)] transition-all duration-300">
                                <h3
                                    class="mb-3 text-xs md:text-sm font-[Montserrat] uppercase tracking-[0.32em] text-[#D4AF37]">
                                    Our Mission
                                </h3>
                                <p class="text-sm md:text-base text-[#F5EEE6]/80 font-[Montserrat] leading-relaxed">
                                    Menjadikan The Aurellie Wedding sebagai layanan pernikahan yang fokus
                                    pada 3P:
                                </p>
                                <ul class="mt-3 space-y-2 text-sm md:text-base text-[#F5EEE6]/80 font-[Montserrat]">
                                    <li class="flex gap-2">
                                        <span class="text-[#D4AF37]">•</span>
                                        <span><span class="font-semibold text-[#F5EEE6]">People</span> –
                                            tim profesional dengan kehangatan personal.</span>
                                    </li>
                                    <li class="flex gap-2">
                                        <span class="text-[#D4AF37]">•</span>
                                        <span><span class="font-semibold text-[#F5EEE6]">Product</span> –
                                            layanan dan paket pernikahan yang dikurasi dengan standar
                                            luxury.</span>
                                    </li>
                                    <li class="flex gap-2">
                                        <span class="text-[#D4AF37]">•</span>
                                        <span><span class="font-semibold text-[#F5EEE6]">Partnership</span>
                                            – kolaborasi dengan vendor terbaik untuk pengalaman pernikahan
                                            yang seamless.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- WHY CHOOSE US (KENAPA MEMILIH KAMI) --}}
        <section
            class="relative py-20 md:py-24 lg:py-28 bg-[#120509]">
            <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-black/40 to-transparent"></div>
            <div class="max-w-6xl mx-auto px-6 lg:px-10 relative z-10">
                <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                    <div data-aos="fade-right">
                        <p
                            class="text-xs md:text-sm font-[Montserrat] uppercase tracking-[0.35em] text-[#D4AF37]/80">
                            Kenapa Memilih Kami
                        </p>
                        <h2
                            class="mt-3 text-3xl md:text-4xl font-[Playfair_Display] text-[#F5EEE6] leading-snug max-w-xl">
                            Mengkurasi Setiap Detail
                            <span class="text-[#D4AF37]">Untuk Hari Terindah Anda</span>
                        </h2>
                    </div>
                    <p class="max-w-md text-sm md:text-base text-[#F5EEE6]/70 font-[Montserrat]" data-aos="fade-left"
                        data-aos-delay="120">
                        Kami percaya bahwa kemewahan sejati terlihat dari sentuhan kecil yang konsisten.
                        Dari pemilihan kain hingga tata cahaya, setiap elemen kami rancang dengan cermat.
                    </p>
                </div>

                <div class="mt-14 grid gap-8 md:grid-cols-3">
                    {{-- Card 1 --}}
                    <article
                        class="group relative rounded-3xl border border-[#D4AF37]/25 bg-white/5/60 p-7 md:p-8 backdrop-blur-xl shadow-[0_18px_70px_rgba(0,0,0,0.85)] hover:-translate-y-2 hover:border-[#D4AF37] hover:shadow-[0_0_40px_rgba(212,175,55,0.35)] transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="80">
                        <div
                            class="mb-6 inline-flex items-center justify-center rounded-full border border-[#D4AF37]/50 bg-black/40 px-4 py-2 text-[10px] uppercase tracking-[0.3em] text-[#D4AF37] font-[Montserrat]">
                            Curated Experience
                        </div>
                        <h3 class="mb-3 text-lg font-semibold text-[#F5EEE6] font-[Playfair_Display]">
                            Personalized Luxury Journey
                        </h3>
                        <p class="text-sm text-[#F5EEE6]/75 font-[Montserrat] leading-relaxed">
                            Setiap pasangan mendapatkan konsultasi eksklusif untuk merancang konsep
                            pernikahan yang merefleksikan cerita cinta mereka secara personal dan elegan.
                        </p>
                    </article>

                    {{-- Card 2 --}}
                    <article
                        class="group relative rounded-3xl border border-[#D4AF37]/25 bg-white/5/60 p-7 md:p-8 backdrop-blur-xl shadow-[0_18px_70px_rgba(0,0,0,0.85)] hover:-translate-y-2 hover:border-[#D4AF37] hover:shadow-[0_0_40px_rgba(212,175,55,0.35)] transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="160">
                        <div
                            class="mb-6 inline-flex items-center justify-center rounded-full border border-[#D4AF37]/50 bg-black/40 px-4 py-2 text-[10px] uppercase tracking-[0.3em] text-[#D4AF37] font-[Montserrat]">
                            Heritage &amp; Modernity
                        </div>
                        <h3 class="mb-3 text-lg font-semibold text-[#F5EEE6] font-[Playfair_Display]">
                            Tradisi yang Diangkat Secara Modern
                        </h3>
                        <p class="text-sm text-[#F5EEE6]/75 font-[Montserrat] leading-relaxed">
                            Kami menggabungkan kekayaan budaya Nusantara dengan sentuhan desain kontemporer,
                            menghadirkan pernikahan yang hangat, anggun, dan tetap relevan.
                        </p>
                    </article>

                    {{-- Card 3 --}}
                    <article
                        class="group relative rounded-3xl border border-[#D4AF37]/25 bg-white/5/60 p-7 md:p-8 backdrop-blur-xl shadow-[0_18px_70px_rgba(0,0,0,0.85)] hover:-translate-y-2 hover:border-[#D4AF37] hover:shadow-[0_0_40px_rgba(212,175,55,0.35)] transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="240">
                        <div
                            class="mb-6 inline-flex items-center justify-center rounded-full border border-[#D4AF37]/50 bg-black/40 px-4 py-2 text-[10px] uppercase tracking-[0.3em] text-[#D4AF37] font-[Montserrat]">
                            Seamless Orchestration
                        </div>
                        <h3 class="mb-3 text-lg font-semibold text-[#F5EEE6] font-[Playfair_Display]">
                            Tim yang Selalu Satu Langkah Di Depan
                        </h3>
                        <p class="text-sm text-[#F5EEE6]/75 font-[Montserrat] leading-relaxed">
                            Tim kami bekerja secara terstruktur, tenang, dan sigap di balik layar agar Anda
                            dapat menikmati setiap momen tanpa khawatir.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- MEET THE MANAGEMENT / TEAM --}}
        <section
            class="relative overflow-hidden bg-gradient-to-b from-[#120509] via-[#2D0B13] to-[#120509] py-20 md:py-24 lg:py-28">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(212,175,55,0.12),_transparent_60%)]">
            </div>

            <div class="relative max-w-6xl mx-auto px-6 lg:px-10 z-10">
                <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                    <div data-aos="fade-right">
                        <p
                            class="text-xs md:text-sm font-[Montserrat] uppercase tracking-[0.35em] text-[#D4AF37]/80">
                            Meet The Management
                        </p>
                        <h2
                            class="mt-3 text-3xl md:text-4xl font-[Playfair_Display] text-[#F5EEE6] leading-snug max-w-xl">
                            Tim di Balik
                            <span class="text-[#D4AF37]">Setiap Perayaan yang Sempurna</span>
                        </h2>
                    </div>
                    <p class="max-w-md text-sm md:text-base text-[#F5EEE6]/70 font-[Montserrat]" data-aos="fade-left"
                        data-aos-delay="120">
                        Dipimpin oleh sosok visioner dengan pengalaman puluhan tahun, tim Auralite
                        berkomitmen menghadirkan layanan yang hangat, profesional, dan sangat personal.
                    </p>
                </div>

                <div class="mt-14 grid gap-8 md:grid-cols-3 lg:gap-10">
                    {{-- Card 1 --}}
                    <article
                        class="group relative rounded-3xl border border-[#D4AF37]/35 bg-white/5 p-5 md:p-6 backdrop-blur-xl shadow-[0_24px_80px_rgba(0,0,0,0.9)] hover:-translate-y-2 hover:border-[#D4AF37] hover:shadow-[0_0_40px_rgba(212,175,55,0.35)] transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="80">
                        <div class="relative overflow-hidden rounded-2xl mb-5 aspect-[4/3]">
                            <img src="{{ asset('images/Rectangle 18.png') }}" alt="Management Team"
                                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80">
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-[#F5EEE6] font-[Playfair_Display]">
                            Executive Management
                        </h3>
                        <p class="mt-2 text-xs uppercase tracking-[0.28em] text-[#D4AF37] font-[Montserrat]">
                            Strategy &amp; Creative Direction
                        </p>
                        <p class="mt-3 text-sm text-[#F5EEE6]/75 font-[Montserrat] leading-relaxed">
                            Mengorkestrasi setiap departemen agar bergerak harmonis, memastikan setiap
                            pernikahan berjalan mulus dari konsep hingga eksekusi.
                        </p>
                    </article>

                    {{-- Card 2 --}}
                    <article
                        class="group relative rounded-3xl border border-[#D4AF37]/35 bg-white/5 p-5 md:p-6 backdrop-blur-xl shadow-[0_24px_80px_rgba(0,0,0,0.9)] hover:-translate-y-2 hover:border-[#D4AF37] hover:shadow-[0_0_40px_rgba(212,175,55,0.35)] transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="160">
                        <div class="relative overflow-hidden rounded-2xl mb-5 aspect-[4/3]">
                            <img src="{{ asset('images/Rectangle 16.png') }}" alt="Creative Team"
                                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80">
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-[#F5EEE6] font-[Playfair_Display]">
                            Creative &amp; Styling
                        </h3>
                        <p class="mt-2 text-xs uppercase tracking-[0.28em] text-[#D4AF37] font-[Montserrat]">
                            Beauty, Fashion &amp; Atmosphere
                        </p>
                        <p class="mt-3 text-sm text-[#F5EEE6]/75 font-[Montserrat] leading-relaxed">
                            Tim yang memastikan tampilan, nuansa, dan atmosfer acara selaras dengan
                            kepribadian pasangan dan visi besar pernikahan.
                        </p>
                    </article>

                    {{-- Card 3 --}}
                    <article
                        class="group relative rounded-3xl border border-[#D4AF37]/35 bg-white/5 p-5 md:p-6 backdrop-blur-xl shadow-[0_24px_80px_rgba(0,0,0,0.9)] hover:-translate-y-2 hover:border-[#D4AF37] hover:shadow-[0_0_40px_rgba(212,175,55,0.35)] transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="240">
                        <div class="relative overflow-hidden rounded-2xl mb-5 aspect-[4/3]">
                            <img src="{{ asset('images/Frame 1.png') }}" alt="Operation Team"
                                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80">
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-[#F5EEE6] font-[Playfair_Display]">
                            Operations &amp; Ceremony
                        </h3>
                        <p class="mt-2 text-xs uppercase tracking-[0.28em] text-[#D4AF37] font-[Montserrat]">
                            Ritual, Flow &amp; Precision
                        </p>
                        <p class="mt-3 text-sm text-[#F5EEE6]/75 font-[Montserrat] leading-relaxed">
                            Menjaga kelancaran rangkaian acara adat hingga resepsi, memastikan setiap
                            momen berjalan tepat waktu dan penuh makna.
                        </p>
                    </article>
                </div>
            </div>
        </section>

    </main>
@endsection

@push('scripts')
    {{-- AOS JS + konfigurasi animasi + slider hero sederhana --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Konfigurasi AOS (staggered fade-in)
            AOS.init({
                duration: 900,
                easing: 'ease-out-cubic',
                once: false,
                offset: 80,
                delay: 80,
            });

            // Hero background slider sederhana
            const slider = document.querySelector('[data-slider]');
            if (!slider) return;

            const slides = Array.from(slider.querySelectorAll('[data-slide]'));
            if (slides.length <= 1) return;

            let currentIndex = 0;

            const showSlide = (index) => {
                slides.forEach((slide, i) => {
                    if (i === index) {
                        slide.classList.remove('opacity-0');
                        slide.classList.add('opacity-100');
                    } else {
                        slide.classList.remove('opacity-100');
                        slide.classList.add('opacity-0');
                    }
                });
            };

            showSlide(currentIndex);

            setInterval(() => {
                currentIndex = (currentIndex + 1) % slides.length;
                showSlide(currentIndex);
            }, 6000);
        });
    </script>
@endpush
