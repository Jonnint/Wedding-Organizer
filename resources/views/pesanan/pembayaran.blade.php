@extends('layouts.app')

@section('title', 'Pembayaran - AURALITE')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-2xl p-8">
        <h2 class="text-4xl font-playfair font-bold text-center text-primary mb-8">PEMBAYARAN</h2>

        <div class="mb-8 p-6 bg-gray-50 rounded-lg">
            <h3 class="text-2xl font-bold text-primary mb-4">Detail Pesanan</h3>
            <p class="mb-2"><strong>Paket:</strong> {{ $pesanan->paket->nama_paket }}</p>
            <p class="mb-2"><strong>Tanggal Acara:</strong> {{ $pesanan->tanggal_acara->format('d M Y') }}</p>
            <p class="mb-2"><strong>Lokasi:</strong> {{ $pesanan->lokasi_acara }}</p>
            <p class="mb-2 text-2xl"><strong>Total:</strong> <span class="text-secondary">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span></p>
        </div>

        <div class="mb-8 p-6 bg-blue-50 rounded-lg">
            <h3 class="text-xl font-bold text-primary mb-4">Informasi Pembayaran</h3>
            <p class="mb-2"><strong>Bank:</strong> BCA</p>
            <p class="mb-2"><strong>No. Rekening:</strong> 1234567890</p>
            <p class="mb-4"><strong>Atas Nama:</strong> PT Auralite Nusantara</p>
            <div class="text-center">
                <img src="{{ asset('bukti/qris.png') }}" alt="QRIS" class="mx-auto max-w-xs">
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p class="text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('pesanan.upload-bukti', $pesanan->id_pesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="bukti_bayar" class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Pembayaran</label>
                <input type="file" name="bukti_bayar" id="bukti_bayar" accept="image/*" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary">
                <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG (Max: 2MB)</p>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="flex-1 bg-secondary text-primary font-bold py-3 rounded-lg hover:bg-yellow-500 transition">
                    Upload Bukti
                </button>
                <a href="{{ route('pesanan.index') }}" class="flex-1 bg-gray-500 text-white font-bold py-3 rounded-lg hover:bg-gray-600 transition text-center">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
