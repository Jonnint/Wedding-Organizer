<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPesanan = Pesanan::count();
        $totalCustomer = User::where('role', 'user')->count();
        $pendingPesanan = Pesanan::where('status', 'Pending')->count();
        $approvedPesanan = Pesanan::where('status', 'Approved')->count();
        
        // Get recent orders with user and package info
        $recentOrders = Pesanan::with(['user', 'paket'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPesanan', 
            'totalCustomer', 
            'pendingPesanan', 
            'approvedPesanan',
            'recentOrders'
        ));
    }
}
