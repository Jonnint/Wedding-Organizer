@extends('layouts.app')

@section('title', 'Buat Pesanan - AURALITE')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/form.css') }}">
@endpush

@section('content')
<div class="form-container">
    <div class="form-card">
        <h2>FORM PEMESANAN</h2>
        <p class="subtitle">Isi data pemesanan Anda</p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p style="margin: 5px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('pesanan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="id_paket">Pilih Paket</label>
                <select name="id_paket" id="id_paket" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($pakets as $paket)
                        <option value="{{ $paket->id_paket }}" data-harga="{{ $paket->harga }}">
                            {{ $paket->nama_paket }} - Rp{{ number_format($paket->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi_tambahan">Deskripsi Tambahan</label>
                <textarea name="deskripsi_tambahan" id="deskripsi_tambahan" rows="3"
                          placeholder="Tulis permintaan khusus, item mau ditambah/dihapus..."></textarea>
            </div>

            <div class="form-group">
                <label for="upacara_adat">Upacara Adat</label>
                <select name="upacara_adat" id="upacara_adat" required>
                    <option value="">-- Pilih --</option>
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah_tamu">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" id="jumlah_tamu" min="1" required
                       placeholder="Masukkan jumlah tamu...">
            </div>

            <div class="form-group">
                <label for="tanggal_acara">Tanggal Acara</label>
                <input type="date" name="tanggal_acara" id="tanggal_acara" required>
            </div>

            <div class="form-group">
                <label for="lokasi_acara">Lokasi Acara</label>
                <input type="text" name="lokasi_acara" id="lokasi_acara" required
                       placeholder="Masukkan lokasi acara...">
            </div>

            <div class="form-group">
                <label for="total_harga">Total Harga</label>
                <input type="text" id="total_harga" readonly>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-submit" style="flex: 1;">Kirim Pemesanan</button>
                <a href="{{ route('layanan') }}" class="btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('id_paket').addEventListener('change', function() {
        const harga = this.options[this.selectedIndex].getAttribute('data-harga');
        document.getElementById('total_harga').value = harga ? 'Rp' + parseInt(harga).toLocaleString('id-ID') : '';
    });
</script>
@endsection
