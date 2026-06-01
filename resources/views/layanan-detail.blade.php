@extends('layouts.app')

@section('title', $paket->nama_paket . ' - AURALITE')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Baskervville+SC&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/layanan-detail.css') }}">
@endpush

@section('content')
<div class="header-box">
    <h1>PAKET {{ strtoupper($paket->nama_paket) }}</h1>
</div>

<section class="content-wrapper">
    <div class="left-img">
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

    <div class="right-box">
        @if($paket->nama_paket == 'SUNDANESE AMETHYST')
            <h2>1. Dekorasi &amp; Properti</h2>
            <ul>
                <li>Pelaminan Sundanes premium (3–5 meter, elegan, detail ukir)</li>
                <li>Backdrop photobooth adat Sunda</li>
                <li>Standing flower + Handbouquet</li>
                <li>Pagar &amp; karpet estetis</li>
            </ul>

            <h2>2. Busana</h2>
            <ul>
                <li>1 pasang busana adat Sunda lengkap</li>
                <li>Aksesoris pengantin full set</li>
                <li>Makeup artist profesional</li>
            </ul>

            <h2>3. Upacara Adat</h2>
            <ul>
                <li>Prosesi lengkap: Siraman, Ngeyeuk Seureuh, Akad, Saweran</li>
                <li>Pemandu adat profesional</li>
            </ul>

        @elseif($paket->nama_paket == 'BALINESE ONYX')
            <h2>1. Upacara &amp; Prosesi</h2>
            <ul>
                <li>Mekala-kalaan / Ngekeb (upacara pra-nikah)</li>
                <li>Mesegehagung / Mejaya-jaya (penyucian diri sebelum akad)</li>
                <li>Pawiwahan (upacara inti pernikahan adat Bali)</li>
                <li>Ngidih / Memadik (prosesi lamaran dan pengambilan mempelai wanita)</li>
                <li>Mepamit (pamitan kepada keluarga perempuan)</li>
                <li>Mewidhi widana (upacara keagamaan setelah pawiwahan)</li>
            </ul>

            <h2>2. Busana &amp; Rias</h2>
            <ul>
                <li>Rias pengantin adat Bali (payas agung / payas madya)</li>
                <li>Busana adat pria &amp; wanita Bali</li>
                <li>Busana keluarga adat</li>
            </ul>

            <h2>3. Dekorasi &amp; Properti</h2>
            <ul>
                <li>Pelaminan / Bale adat Bali (dengan hiasan janur dan gebogan buah)</li>
                <li>Gamelan Bali, penari penyambutan (Pendet/Rejang)</li>
                <li>Sesajen &amp; canang sari</li>
            </ul>

        @elseif($paket->nama_paket == 'JAVANESE EMERALD')
            <h2>1. Upacara &amp; Prosesi</h2>
            <ul>
                <li>Siraman</li>
                <li>Midodareni (malam sebelum akad)</li>
                <li>Ijab/akad nikah</li>
                <li>Panggih (pertemuan pengantin):
                    <ul style="margin-top: 5px;">
                        <li>Balangan suruh</li>
                        <li>Wijikan (mencuci kaki suami)</li>
                        <li>Sindur binayang</li>
                        <li>Kacar-kucur (menyerahkan nafkah)</li>
                        <li>Dulangan (saling menyuapi)</li>
                        <li>Sungkeman</li>
                    </ul>
                </li>
                <li>Tukar cincin &amp; kirab manten</li>
            </ul>

            <h2>2. Busana &amp; Rias</h2>
            <ul>
                <li>Rias Paes Ageng atau Paes Solo Putri / Yogya Putri</li>
                <li>Beskap, blangkon, jarik batik, kebaya</li>
                <li>Busana keluarga adat Jawa</li>
            </ul>

            <h2>3. Dekorasi &amp; Properti</h2>
            <ul>
                <li>Pelaminan Joglo / Gebyok</li>
                <li>Janur kuning dan kembang setaman</li>
                <li>Musik gamelan Jawa, sinden</li>
            </ul>

        @else
            <p>{{ $paket->deskripsi }}</p>
        @endif
    </div>
</section>

<div class="price">Rp {{ number_format($paket->harga, 0, ',', '.') }}</div>

<p class="desc">Merasa cocok dengan paket ini? Konsultasi gratis sekarang!<br>
Promo menarik bagi Anda yang menghubungi Auralite Wedding hari ini juga!</p>

<div class="btn-wrap">
    @auth
        <button onclick="window.location.href='{{ route('pesanan.create', ['paket_id' => $paket->id_paket]) }}'">KONSULTASI SEKARANG</button>
    @else
        <button onclick="window.location.href='{{ route('login') }}'">LOGIN UNTUK KONSULTASI</button>
    @endauth
    <a href="{{ route('layanan') }}">Kembali ke Layanan</a>
</div>
@endsection
