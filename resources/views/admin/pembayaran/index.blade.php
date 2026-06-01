@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran - Admin')

@section('content')
<div class="container mx-auto px-4">
    <div class="bg-amber-200 rounded-2xl shadow-2xl p-8 border-2 border-primary">
        <h2 class="text-4xl font-playfair font-bold text-center text-primary mb-8">Verifikasi Pembayaran</h2>

        @if($pesanans->isEmpty())
            <div class="text-center py-12 bg-white rounded-lg">
                <p class="text-xl text-gray-600">Tidak ada pembayaran yang perlu diverifikasi.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($pesanans as $pesanan)
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 
                        @if($pesanan->status == 'Menunggu Verifikasi') border-blue-600
                        @elseif($pesanan->status == 'Approved') border-green-600
                        @elseif($pesanan->status == 'Rejected') border-red-600
                        @else border-gray-400
                        @endif">
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Info -->
                            <div class="md:col-span-2">
                                <h3 class="text-2xl font-bold text-primary mb-3">Pesanan #{{ $pesanan->id_pesanan }}</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600"><strong>Customer:</strong> {{ $pesanan->user->username }}</p>
                                        <p class="text-sm text-gray-600"><strong>Paket:</strong> {{ $pesanan->paket->nama_paket }}</p>
                                        <p class="text-sm text-gray-600"><strong>Tanggal Acara:</strong> {{ $pesanan->tanggal_acara->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600"><strong>Total:</strong> Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                                        <p class="text-sm text-gray-600">
                                            <strong>Status:</strong> 
                                            <span class="font-bold
                                                @if($pesanan->status == 'Menunggu Verifikasi') text-blue-600
                                                @elseif($pesanan->status == 'Approved') text-green-600
                                                @elseif($pesanan->status == 'Rejected') text-red-600
                                                @endif">
                                                {{ $pesanan->status }}
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                @if($pesanan->status == 'Menunggu Verifikasi')
                                    <div class="mt-4 flex gap-3">
                                        <form action="{{ route('admin.pembayaran.verifikasi', $pesanan->id_pesanan) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" 
                                                    onclick="return confirm('Approve pembayaran ini?')"
                                                    class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">
                                                ✓ Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.pembayaran.verifikasi', $pesanan->id_pesanan) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" 
                                                    onclick="return confirm('Reject pembayaran ini?')"
                                                    class="bg-red-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-red-700 transition">
                                                ✗ Reject
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            <!-- Bukti -->
                            <div class="text-center">
                                <p class="text-sm font-bold text-gray-700 mb-2">Bukti Pembayaran:</p>
                                <a href="{{ asset('storage/bukti/' . $pesanan->bukti_bayar) }}" target="_blank">
                                    <img src="{{ asset('storage/bukti/' . $pesanan->bukti_bayar) }}" 
                                         alt="Bukti" 
                                         class="w-full max-w-xs mx-auto rounded-lg shadow-md hover:scale-105 transition">
                                </a>
                                <a href="{{ asset('storage/bukti/' . $pesanan->bukti_bayar) }}" 
                                   target="_blank"
                                   class="inline-block mt-2 text-blue-600 font-bold hover:underline text-sm">
                                    Lihat Full Size
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
