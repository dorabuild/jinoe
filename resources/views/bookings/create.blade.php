<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Booking Lapangan: {{ $place->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Info Lapangan --}}
                <div class="mb-6 border-b pb-4">
                    <h3 class="text-lg font-bold">{{ $place->name }}</h3>
                    <p class="text-gray-600">Harga: Rp {{ number_format($place->price_per_hour) }} / jam</p>
                    <p class="text-sm text-gray-500">{{ $place->location }}</p>
                </div>

                {{-- Form Input --}}
                <form action="{{ route('booking.store', $place->id) }}" method="POST">
                    @csrf

                    {{-- Tanggal Main --}}
                    <div class="mb-4">
                        <label class="block font-bold text-gray-700">Tanggal Main</label>
                        <input type="date" name="date" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    </div>

                    {{-- Jam Mulai --}}
                    <div class="mb-4">
                        <label class="block font-bold text-gray-700">Jam Mulai</label>
                        <select name="start_time" class="w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="08:00">08:00 Pagi</option>
                            <option value="09:00">09:00 Pagi</option>
                            <option value="10:00">10:00 Pagi</option>
                            <option value="16:00">16:00 Sore</option>
                            <option value="19:00">19:00 Malam</option>
                            <option value="20:00">20:00 Malam</option>
                        </select>
                    </div>

                    {{-- Durasi --}}
                    <div class="mb-6">
                        <label class="block font-bold text-gray-700">Durasi (Jam)</label>
                        <select name="duration" class="w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="1">1 Jam</option>
                            <option value="2">2 Jam</option>
                            <option value="3">3 Jam</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                        ✅ Ajukan Booking
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
