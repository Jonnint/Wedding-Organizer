@extends('layouts.app')

@section('title', 'Kontak Kami - AURALITE')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
@endpush

@section('content')
<div class="content">
    <div class="contact-card">
        <h1>Hubungi Kami</h1>
        <p class="desc">Ada kendala, pertanyaan, atau mau konsultasi? Langsung isi form di bawah, nanti tim kami bakal hubungi balik.</p>

        <form class="contact-form" action="#" method="POST">
            @csrf
            <div class="form-row">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama kamu" required>
            </div>

            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email aktif" required>
            </div>

            <div class="form-row">
                <label>Pesan</label>
                <textarea name="pesan" placeholder="Tulis pesan kamu di sini..." required></textarea>
            </div>

            <button class="btn-send" type="submit">Kirim Pesan</button>
        </form>

        <div class="contact-info">
            <h3>Kontak Alternatif</h3>
            <p><b>Email:</b> auralite@gmail.com</p>
            <p><b>WhatsApp:</b> +62 081234567</p>
            <p><b>Alamat:</b> PT. Auralite Nusantara (FICTIF), jalan Mawar No. 12A kel. Kec, Jakarta Selatan Provinsi DKI Jakarta, Kode Pos 12345</p>
        </div>
    </div>
</div>
@endsection
