@extends('layouts.admin')

@section('title', 'Dashboard Admin - AURALITE')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview of your wedding business')

@section('content')
<div class="space-y-6">
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Total Pesanan --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+12%</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Total Pesanan</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $totalPesanan }}</p>
            <p class="text-xs text-gray-500 mt-2">All time orders</p>
        </div>

        {{-- Total Customer --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+8%</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Total Customer</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $totalCustomer }}</p>
            <p class="text-xs text-gray-500 mt-2">Registered users</p>
        </div>

        {{-- Pending Orders --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">Pending</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Pending Orders</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $pendingPesanan }}</p>
            <p class="text-xs text-gray-500 mt-2">Awaiting approval</p>
        </div>

        {{-- Approved Orders --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">Active</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Approved Orders</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $approvedPesanan }}</p>
            <p class="text-xs text-gray-500 mt-2">Confirmed bookings</p>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Orders Chart --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Orders Overview</h3>
                    <p class="text-sm text-gray-500">Monthly orders statistics</p>
                </div>
                <select class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold">
                    <option>Last 6 months</option>
                    <option>Last year</option>
                </select>
            </div>
            <div class="relative h-64">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>

        {{-- Revenue Chart --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Revenue Trend</h3>
                    <p class="text-sm text-gray-500">Monthly revenue analysis</p>
                </div>
                <select class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold">
                    <option>Last 6 months</option>
                    <option>Last year</option>
                </select>
            </div>
            <div class="relative h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Package Distribution & Recent Orders --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Package Distribution --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Package Distribution</h3>
            <div class="relative h-48 flex items-center justify-center">
                <canvas id="packageChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-gold rounded-full"></div>
                        <span class="text-sm text-gray-600">Premium</span>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">45%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-maroon rounded-full"></div>
                        <span class="text-sm text-gray-600">Standard</span>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">35%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-gray-400 rounded-full"></div>
                        <span class="text-sm text-gray-600">Basic</span>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">20%</span>
                </div>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
                <a href="{{ route('admin.pesanan.index') }}" class="text-sm text-gold hover:text-gold-dark font-medium">View All →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wider py-3">Customer</th>
                            <th class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wider py-3">Package</th>
                            <th class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wider py-3">Date</th>
                            <th class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wider py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentOrders ?? [] as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gold/20 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-semibold text-gold">{{ substr($order->user->name ?? 'U', 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $order->user->name ?? 'Unknown' }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4">
                                <p class="text-sm font-medium text-gray-900">{{ $order->paket->nama_paket ?? '-' }}</p>
                            </td>
                            <td class="py-4">
                                <p class="text-sm text-gray-600">{{ $order->tanggal_acara ?? '-' }}</p>
                            </td>
                            <td class="py-4">
                                @if($order->status == 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                @elseif($order->status == 'approved')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Approved</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">No recent orders</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Destroy existing charts if they exist
    if (window.ordersChartInstance) window.ordersChartInstance.destroy();
    if (window.revenueChartInstance) window.revenueChartInstance.destroy();
    if (window.packageChartInstance) window.packageChartInstance.destroy();

    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart');
    if (ordersCtx) {
        window.ordersChartInstance = new Chart(ordersCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Orders',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#D4AF37',
                    backgroundColor: 'rgba(212, 175, 55, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#D4AF37',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            stepSize: 10
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        window.revenueChartInstance = new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue (Juta)',
                    data: [45, 52, 48, 65, 58, 75],
                    backgroundColor: '#4A0E0E',
                    borderRadius: 8,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            stepSize: 20
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Package Distribution Chart
    const packageCtx = document.getElementById('packageChart');
    if (packageCtx) {
        window.packageChartInstance = new Chart(packageCtx, {
            type: 'doughnut',
            data: {
                labels: ['Premium', 'Standard', 'Basic'],
                datasets: [{
                    data: [45, 35, 20],
                    backgroundColor: ['#D4AF37', '#4A0E0E', '#9CA3AF'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 1,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '70%'
            }
        });
    }
</script>
@endpush
@endsection
