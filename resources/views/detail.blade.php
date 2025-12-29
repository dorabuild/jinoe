<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - {{ $place->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">

    <div class="max-w-2xl mx-auto px-4">

        <a href="{{ url('/') }}" class="text-blue-600 hover:text-blue-800 font-semibold mb-4 inline-block">&larr; Kembali ke Home</a>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">

            <div class="bg-blue-600 p-6 text-white">
                <h1 class="text-3xl font-bold">{{ $place->name }}</h1>
                <p class="mt-2 opacity-90 text-sm">📍 {{ $place->location }}</p>
                <div class="mt-4 inline-block bg-white text-blue-600 px-3 py-1 rounded-full text-sm font-bold shadow-sm">
                    Rp {{ number_format($place->price_per_hour) }} / jam
                </div>
            </div>

            <div class="p-8">
                <div class="mb-8 border-b pb-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-2">Deskripsi</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $place->description }}</p>
                </div>

                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    📅 Form Booking
                </h2>

                @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r shadow-sm" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
                @endif

                <form action="{{ route('booking.store', $place->id) }}" method="POST">
                    @csrf

                    <input type="hidden" name="place_id" value="{{ $place->id }}">

                    <div class="mb-5">
                        <label for="date" class="block text-gray-700 font-medium mb-2">Tanggal Main</label>
                        <input type="date" name="date" id="date" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="start_time" class="block text-gray-700 font-medium mb-2">Jam Mulai</label>
                            <input type="time" name="start_time" id="start_time" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        </div>
                        <div>
                            <label for="end_time" class="block text-gray-700 font-medium mb-2">Jam Selesai</label>
                            <input type="time" name="end_time" id="end_time" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                        Booking Sekarang 🚀
                    </button>
                </form>
                </div>
        </div>
    </div>

</body>
</html>
