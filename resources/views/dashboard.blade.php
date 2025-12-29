<x-app-layout>
    <div class="bg-sky-100 min-h-screen">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- LOGIKA TAMPILAN: BEDAKAN ADMIN DAN USER --}}

                @if(auth()->user()->role === 'admin')
                    {{-- === TAMPILAN KHUSUS ADMIN === --}}

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold">📅 Daftar Pesanan Masuk</h3>

                        {{-- TOMBOL TAMBAH LAYANAN (DIPASANG LAGI) --}}
                        <a href="{{ route('places.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-bold hover:bg-blue-700">
                            + Tambah Layanan Baru
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border p-2 text-left">Pemesan</th>
                                    <th class="border p-2 text-left">Lapangan</th>
                                    <th class="border p-2 text-left">Tanggal</th>
                                    <th class="border p-2 text-left">Jam</th>
                                    <th class="border p-2 text-left">Status</th>
                                    <th class="border p-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Pastikan variabel $bookings dikirim dari Route --}}
                                @forelse($bookings ?? [] as $booking)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border p-2">{{ $booking->user->name ?? 'User Hapus' }}</td>
                                        <td class="border p-2">{{ $booking->place->name ?? 'Tempat Hapus' }}</td>
                                        <td class="border p-2">{{ $booking->date }}</td>
                                        <td class="border p-2">
                                            {{ $booking->start_time }} - {{ $booking->end_time }}
                                        </td>
                                        <td class="border p-2">
                                            @if($booking->status == 'pending')
                                                <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded text-xs">Menunggu</span>
                                            @elseif($booking->status == 'approved')
                                                <span class="bg-green-200 text-green-800 px-2 py-1 rounded text-xs">Diterima</span>
                                            @else
                                                <span class="bg-red-200 text-red-800 px-2 py-1 rounded text-xs">Ditolak</span>
                                            @endif
                                        </td>
                                        <td class="border p-2">
                                            <button class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center p-4 text-gray-500">
                                            Belum ada pesanan masuk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                @else
                    {{-- === TAMPILAN KHUSUS USER BIASA === --}}
                    <div class="text-center py-10">
                        <h3 class="text-2xl font-bold text-gray-700">Halo, {{ auth()->user()->name }}! 👋</h3>
                        <p class="text-gray-500 mt-2">Selamat datang di member area.</p>

                        <div class="mt-6">
                            <a href="{{ route('home') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700">
                                🔍 Cari Lapangan Sekarang
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
