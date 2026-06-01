<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['user', 'paket'])
            ->whereNotNull('bukti_bayar')
            ->orderBy('id_pesanan', 'desc')
            ->get();

        return view('admin.pembayaran.index', compact('pesanans'));
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        if ($request->action === 'approve') {
            $pesanan->update(['status' => 'Approved']);
            $message = 'Pembayaran berhasil diverifikasi!';
        } else {
            $pesanan->update(['status' => 'Rejected']);
            $message = 'Pembayaran ditolak!';
        }

        return redirect()->back()->with('success', $message);
    }
}
