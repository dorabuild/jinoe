<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-bold mb-4">Daftar Booking Masuk</h3>

                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-4 py-2">Nama Pemesan</th>
                                <th class="border px-4 py-2">Lapangan</th>
                                <th class="border px-4 py-2">Tanggal</th>
                                <th class="border px-4 py-2">Status</th>
                                <th class="border px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr>
                                <td class="border px-4 py-2">{{ $booking->user->name }}</td>
                                <td class="border px-4 py-2">{{ $booking->place->name }}</td>
                                <td class="border px-4 py-2">{{ $booking->date }} ({{ $booking->start_time }} - {{ $booking->end_time }})</td>
                                <td class="border px-4 py-2">
                                    <span class="px-2 py-1 rounded text-white {{ $booking->status == 'approved' ? 'bg-green-500' : ($booking->status == 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td class="border px-4 py-2">
                                    @if($booking->status == 'pending')
                                    <form action="{{ route('admin.booking.update', ['id' => $booking->id, 'status' => 'approved']) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">✔ Terima</button>
                                    </form>
                                    <form action="{{ route('admin.booking.update', ['id' => $booking->id, 'status' => 'rejected']) }}" method="POST" class="inline ml-1">
                                        @csrf
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">✖ Tolak</button>
                                    </form>
                                    @else
                                    <span class="text-gray-500 text-sm">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
