@extends('layouts.app')

@section('title', 'Layanan & Pricelist - AURALITE')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
@endpush

@section('content')
<section class="hero-collage">
    <div class="bg-layer"></div>
    <img src="{{ asset('images/service/bg11.png') }}" alt="Foto Orang" class="hero-people">
    <div class="hero-inner">
        <h1 class="hero-title">PRICE<br>LIST</h1>
    </div>
</section>

<section class="package-section">
    <div class="package-inner">
        <h2 class="package-title">PACKAGE PRICE LIST</h2>
        <p class="package-sub">Find What You Want</p>

        <div class="packages-inner">
            @forelse($pakets as $paket)
                <article class="card">
                    <div class="card-photo">
                        @if($paket->nama_paket == 'SUNDANESE AMETHYST')
                            <img src="{{ asset('images/service/card1.png') }}" alt="{{ $paket->nama_paket }}">
                        @elseif($paket->nama_paket == 'BALINESE ONYX')
                            <img src="{{ asset('images/service/card2.png') }}" alt="{{ $paket->nama_paket }}">
                        @elseif($paket->nama_paket == 'JAVANESE EMERALD')
                            <img src="{{ asset('images/service/card3.png') }}" alt="{{ $paket->nama_paket }}">
                        @else
                            <img src="{{ asset('images/service/card1.png') }}" alt="{{ $paket->nama_paket }}">
                        @endif
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">{{ strtoupper($paket->nama_paket) }}</h3>
                        <p class="card-desc">{{ $paket->deskripsi }}</p>
                        <p style="font-size: 22px; font-weight: bold; color: #d9b87b; margin: 10px 0;">
                            Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </p>
                        @auth
                            <a class="card-btn" href="{{ route('layanan.detail', $paket->id_paket) }}">Discover Now! →</a>
                        @else
                            <a class="card-btn" href="{{ route('login') }}" style="background: #666; border-color: #666;">Login untuk Pesan →</a>
                        @endauth
                    </div>
                </article>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                    <p style="font-size: 20px; color: #fff;">Belum ada paket tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
