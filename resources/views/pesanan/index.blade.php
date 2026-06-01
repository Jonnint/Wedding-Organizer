@extends('layouts.app')

@section('title', 'Pesanan Saya - AURALITE')

@section('content')
<div class="container mx-auto px-4 pt-[7rem] pb-8">
    <h2 class="text-4xl font-playfair font-bold text-center text-primary mb-8">Pesanan Saya</h2>

    <!-- Filter -->
    <form method="GET" class="mb-8 text-right">
        <select name="status" onchange="this.form.submit()" 
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary">
            <option value="">Semua Status</option>
            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Menunggu Pembayaran" {{ request('status') == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
            <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
    </form>

    @if($pesanans->isEmpty())
        <div class="text-center py-12">
            <p class="text-xl text-gray-600">Belum ada pesanan. <a href="{{ route('pesanan.create') }}" class="text-secondary font-bold hover:underline">Buat pesanan sekarang!</a></p>
        </div>
    @else
        <div class="space-y-6">
            @foreach($pesanans as $pesanan)
                <div class="bg-white border-l-4 border-primary rounded-lg shadow-lg p-6">
                    <h3 class="text-2xl font-bold text-primary mb-4">{{ $pesanan->paket->nama_paket }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-gray-600"><strong>Tanggal Acara:</strong> {{ $pesanan->tanggal_acara->format('d M Y') }}</p>
                            <p class="text-gray-600"><strong>Lokasi:</strong> {{ $pesanan->lokasi_acara }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600"><strong>Total Harga:</strong> Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                            <p class="text-gray-600">
                                <strong>Status:</strong> 
                                <span class="font-bold
                                    @if($pesanan->status == 'Pending') text-orange-600
                                    @elseif($pesanan->status == 'Menunggu Verifikasi') text-blue-600
                                    @elseif($pesanan->status == 'Approved') text-green-600
                                    @elseif($pesanan->status == 'Rejected') text-red-600
                                    @endif">
                                    {{ $pesanan->status }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($pesanan->bukti_bayar)
                        <div class="mb-4">
                            <strong>Bukti Pembayaran:</strong>
                            <a href="{{ asset('storage/bukti/' . $pesanan->bukti_bayar) }}" target="_blank" 
                               class="text-blue-600 font-bold hover:underline ml-2">
                                Lihat Bukti
                            </a>
                        </div>
                    @endif

                    <div class="flex space-x-3">
                        @if($pesanan->status == 'Pending')
                            <a href="{{ route('pesanan.pembayaran', $pesanan->id_pesanan) }}" 
                               class="bg-secondary text-primary px-6 py-2 rounded-full font-semibold hover:bg-yellow-500 transition">
                                Lanjutkan Pembayaran
                            </a>
                            <form action="{{ route('pesanan.destroy', $pesanan->id_pesanan) }}" method="POST" 
                                  onsubmit="return confirm('Yakin mau hapus pesanan?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-red-700 transition">
                                    Hapus Pesanan
                                </button>
                            </form>
                        @elseif($pesanan->status == 'Menunggu Verifikasi')
                            <p class="text-orange-600 font-bold">Bukti pembayaran sedang dicek admin, sabar ya...</p>
                        @elseif($pesanan->status == 'Rejected')
                            <div>
                                <p class="text-red-600 font-bold mb-2">Pembayaran ditolak! Upload ulang bukti.</p>
                                <a href="{{ route('pesanan.pembayaran', $pesanan->id_pesanan) }}" 
                                   class="bg-orange-500 text-white px-6 py-2 rounded-full font-semibold hover:bg-orange-600 transition">
                                    Upload Ulang Bukti
                                </a>
                            </div>
                        @elseif($pesanan->status == 'Approved')
                            <p class="text-green-600 font-bold">Pembayaran Approved. Pesanan masuk jadwal!</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
