<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Layanan Wisata') }}
            </h2>
            <a href="{{ route('places.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-bold hover:bg-blue-700">
                + Tambah Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                <table class="min-w-full border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">Kategori</th>
                            <th class="border p-2">Harga/Jam</th>
                            <th class="border p-2">Lokasi</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($places as $place)
                            <tr>
                                <td class="border p-2">{{ $place->name }}</td>
                                <td class="border p-2">{{ $place->category->name ?? 'Tanpa Kategori' }}</td>
                                <td class="border p-2">Rp{{ number_format($place->price_per_hour, 0, ',', '.') }}</td>
                                <td class="border p-2">{{ $place->location }}</td>
                                <td class="border p-2 text-center">
                                    <div class="flex justify-center items-center gap-3">
                                        <a href="{{ route('places.show', $place->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                            Detail
                                        </a>

                                        <form action="{{ route('places.destroy', $place->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $place->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center p-4 text-gray-500">Belum ada tempat yang terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
