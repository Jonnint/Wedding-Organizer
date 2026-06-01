@extends('layouts.admin')

@section('title', 'Data Pesanan - Admin')

@section('content')
<div class="container mx-auto px-4">
    <div class="bg-amber-200 rounded-2xl shadow-2xl p-8 border-2 border-primary">
        <h2 class="text-4xl font-playfair font-bold text-center text-primary mb-8">Data Pesanan</h2>

        <form method="GET" class="mb-6">
            <select name="status" onchange="this.form.submit()" 
                    class="px-4 py-2 border-2 border-primary rounded-lg bg-amber-50 font-semibold">
                <option value="">Semua Status</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Menunggu Pembayaran" {{ request('status') == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full bg-white rounded-xl overflow-hidden shadow-lg">
                <thead class="bg-primary text-amber-100">
                    <tr>
                        <th class="px-4 py-4 text-left">ID</th>
                        <th class="px-4 py-4 text-left">User</th>
                        <th class="px-4 py-4 text-left">Paket</th>
                        <th class="px-4 py-4 text-left">Tanggal</th>
                        <th class="px-4 py-4 text-left">Lokasi</th>
                        <th class="px-4 py-4 text-left">Status</th>
                        <th class="px-4 py-4 text-left">Total</th>
                        <th class="px-4 py-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanans as $pesanan)
                        <tr class="border-b-2 border-amber-200 hover:bg-amber-50">
                            <td class="px-4 py-3">{{ $pesanan->id_pesanan }}</td>
                            <td class="px-4 py-3">{{ $pesanan->user->username }}</td>
                            <td class="px-4 py-3">{{ $pesanan->paket->nama_paket }}</td>
                            <td class="px-4 py-3">{{ $pesanan->tanggal_acara->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $pesanan->lokasi_acara }}</td>
                            <td class="px-4 py-3">
                                <span class="font-bold
                                    @if($pesanan->status == 'Pending') text-orange-600
                                    @elseif($pesanan->status == 'Approved') text-green-600
                                    @elseif($pesanan->status == 'Rejected') text-red-600
                                    @else text-blue-600
                                    @endif">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.pesanan.show', $pesanan->id_pesanan) }}" 
                                   class="text-primary font-bold hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
