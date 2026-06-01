@extends('layouts.admin')

@section('title', 'Data Customer - Admin')

@section('content')
<div class="container mx-auto px-4">
    <div class="bg-amber-200 rounded-2xl shadow-2xl p-8 border-2 border-primary">
        <h2 class="text-4xl font-playfair font-bold text-center text-primary mb-8">Data Customer</h2>

        <div class="overflow-x-auto">
            <table class="w-full bg-white rounded-xl overflow-hidden shadow-lg">
                <thead class="bg-primary text-amber-100">
                    <tr>
                        <th class="px-4 py-4 text-left">ID</th>
                        <th class="px-4 py-4 text-left">Username</th>
                        <th class="px-4 py-4 text-left">Email</th>
                        <th class="px-4 py-4 text-left">No. Telepon</th>
                        <th class="px-4 py-4 text-left">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr class="border-b-2 border-amber-200 hover:bg-amber-50">
                            <td class="px-4 py-3">{{ $customer->id }}</td>
                            <td class="px-4 py-3">{{ $customer->username }}</td>
                            <td class="px-4 py-3">{{ $customer->email }}</td>
                            <td class="px-4 py-3">{{ $customer->no_telp ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $customer->created_at ? $customer->created_at->format('d M Y H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500 font-semibold">
                                Belum ada data customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
