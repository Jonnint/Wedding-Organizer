@extends('layouts.admin')

@section('title', 'Detail Pesanan - Admin')

@section('content')
<div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto bg-amber-200 rounded-2xl shadow-2xl p-8 border-2 border-primary">
        <h2 class="text-4xl font-playfair font-bold text-center text-primary mb-8">Detail Pesanan #{{ $pesanan->id_pesanan }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg p-6">
                <h3 class="text-xl font-bold text-primary mb-4">Informasi Customer</h3>
                <p class="mb-2"><strong>Nama:</strong> {{ $pesanan->user->username }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $pesanan->user->email }}</p>
                <p class="mb-2"><strong>No. Telp:</strong> {{ $pesanan->user->no_telp ?? '-' }}</p>
            </div>

            <div class="bg-white rounded-lg p-6">
                <h3 class="text-xl font-bold text-primary mb-4">Informasi Paket</h3>
                <p class="mb-2"><strong>Paket:</strong> {{ $pesanan->paket->nama_paket }}</p>
                <p class="mb-2"><strong>Harga:</strong> Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                <p class="mb-2">
                    <strong>Status:</strong> 
                    <span class="font-bold
                        @if($pesanan->status == 'Pending') text-orange-600
                        @elseif($pesanan->status == 'Approved') text-green-600
                        @elseif($pesanan->status == 'Rejected') text-red-600
                        @else text-blue-600
                        @endif">
                        {{ $pesanan->status }}
                    </span>
                </p>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-primary mb-4">Detail Acara</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="mb-2"><strong>Tanggal Acara:</strong> {{ $pesanan->tanggal_acara->format('d M Y') }}</p>
                    <p class="mb-2"><strong>Lokasi:</strong> {{ $pesanan->lokasi_acara }}</p>
                    <p class="mb-2"><strong>Upacara Adat:</strong> {{ $pesanan->upacara_adat }}</p>
                </div>
                <div>
                    <p class="mb-2"><strong>Jumlah Tamu:</strong> {{ $pesanan->jumlah_tamu }} orang</p>
                    <p class="mb-2"><strong>Tanggal Pemesanan:</strong> {{ $pesanan->tanggal_pemesanan->format('d M Y H:i') }}</p>
                </div>
            </div>
            @if($pesanan->deskripsi_tambahan)
                <div class="mt-4 pt-4 border-t">
                    <p class="mb-2"><strong>Deskripsi Tambahan:</strong></p>
                    <p class="text-gray-700">{{ $pesanan->deskripsi_tambahan }}</p>
                </div>
            @endif
        </div>

        @if($pesanan->bukti_bayar)
            <div class="bg-white rounded-lg p-6 mb-8">
                <h3 class="text-xl font-bold text-primary mb-4">Bukti Pembayaran</h3>
                <div class="text-center">
                    <img src="{{ asset('storage/bukti/' . $pesanan->bukti_bayar) }}" 
                         alt="Bukti Pembayaran" 
                         class="max-w-md mx-auto rounded-lg shadow-lg">
                    <a href="{{ asset('storage/bukti/' . $pesanan->bukti_bayar) }}" 
                       target="_blank"
                       class="inline-block mt-4 text-blue-600 font-bold hover:underline">
                        Lihat Full Size
                    </a>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-lg p-6">
            <h3 class="text-xl font-bold text-primary mb-4">Update Status</h3>
            <form action="{{ route('admin.pesanan.update-status', $pesanan->id_pesanan) }}" method="POST" class="flex gap-4">
                @csrf
                <select name="status" required
                        class="flex-1 px-4 py-3 border-2 border-primary rounded-lg bg-amber-50 font-semibold">
                    <option value="Pending" {{ $pesanan->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Menunggu Pembayaran" {{ $pesanan->status == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="Menunggu Verifikasi" {{ $pesanan->status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="Approved" {{ $pesanan->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Rejected" {{ $pesanan->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit" class="bg-secondary text-primary px-8 py-3 rounded-lg font-bold hover:bg-yellow-500 transition">
                    Update Status
                </button>
            </form>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('admin.pesanan.index') }}" 
               class="inline-block bg-gray-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-gray-600 transition">
                Kembali ke Daftar Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
