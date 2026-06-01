<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    public function create()
    {
        $pakets = Paket::all();
        return view('pesanan.create', compact('pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_paket' => 'required|exists:paket,id_paket',
            'tanggal_acara' => 'required|date',
            'lokasi_acara' => 'required|string',
            'deskripsi_tambahan' => 'nullable|string',
            'upacara_adat' => 'required|in:Ya,Tidak',
            'jumlah_tamu' => 'required|integer|min:1',
        ]);

        $paket = Paket::find($request->id_paket);

        Pesanan::create([
            'id_users' => Auth::id(),
            'id_paket' => $request->id_paket,
            'tanggal_acara' => $request->tanggal_acara,
            'lokasi_acara' => $request->lokasi_acara,
            'deskripsi_tambahan' => $request->deskripsi_tambahan,
            'upacara_adat' => $request->upacara_adat,
            'jumlah_tamu' => $request->jumlah_tamu,
            'status' => 'Pending',
            'total_harga' => $paket->harga,
            'tanggal_pemesanan' => now(),
        ]);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function index(Request $request)
    {
        $query = Pesanan::where('id_users', Auth::id())
            ->with('paket')
            ->orderBy('id_pesanan', 'desc');

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $pesanans = $query->get();

        return view('pesanan.index', compact('pesanans'));
    }

    public function showPembayaran($id)
    {
        $pesanan = Pesanan::where('id_pesanan', $id)
            ->where('id_users', Auth::id())
            ->with('paket')
            ->firstOrFail();

        return view('pesanan.pembayaran', compact('pesanan'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pesanan = Pesanan::where('id_pesanan', $id)
            ->where('id_users', Auth::id())
            ->firstOrFail();

        if ($request->hasFile('bukti_bayar')) {
            // Delete old file if exists
            if ($pesanan->bukti_bayar && Storage::disk('public')->exists('bukti/' . $pesanan->bukti_bayar)) {
                Storage::disk('public')->delete('bukti/' . $pesanan->bukti_bayar);
            }

            $file = $request->file('bukti_bayar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('bukti', $filename, 'public');

            $pesanan->update([
                'bukti_bayar' => $filename,
                'status' => 'Menunggu Verifikasi',
            ]);
        }

        return redirect()->route('pesanan.index')->with('success', 'Bukti pembayaran berhasil diupload!');
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::where('id_pesanan', $id)
            ->where('id_users', Auth::id())
            ->where('status', 'Pending')
            ->firstOrFail();

        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus!');
    }
}
