<x-app-layout>
    <div class="bg-sky-100 min-h-screen">
    {{-- HEADER --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Beranda') }}
        </h2>
    </x-slot>

    {{-- HERO SECTION --}}
    <section class="relative bg-sky-500 py-20 px-4">
        {{-- Container Utama --}}
        <div class="max-w-6xl mx-auto text-center">

            {{-- JUDUL --}}
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">
                Booking Segera Sebelum Tempat Kamu Diambil Orang Lain!
            </h1>
            <p class="text-blue-100 text-lg mb-8">
                Booking lapangan, ruang meeting, atau studio hanya dalam hitungan detik.
            </p>

            {{-- USER SECTION --}}
            <div class="mb-8 relative z-50 inline-block">
                @auth
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                    <div class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-full text-blue-700 bg-white shadow-lg">
                        <span>Halo, {{ Auth::user()->name }}! 👋</span>
                        <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="ml-4 text-xs font-bold text-red-500 hover:text-red-700 uppercase tracking-widest">
                            Logout
                        </button>
                    </div>
                @else
                    <div class="flex gap-4 justify-center">
                        <a href="{{ route('login') }}" class="px-6 py-3 bg-white text-blue-700 font-bold rounded-full shadow-lg hover:bg-gray-100 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-3 bg-blue-800 text-white font-bold rounded-full shadow-lg border border-blue-400 hover:bg-blue-900 transition">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>

            {{-- SEARCH BAR --}}
            <form action="{{ route('home') }}" method="GET" class="bg-white p-4 rounded-xl shadow-2xl max-w-4xl mx-auto flex flex-col md:flex-row gap-4 relative z-0">
                <div class="flex-1 text-left px-4 border-b md:border-b-0 md:border-r border-gray-100 pb-4 md:pb-0">
                    <label class="block text-xs text-gray-400 uppercase font-bold">Cari Nama</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tempat..." class="w-full focus:outline-none text-gray-700 font-medium border-none p-0 focus:ring-0">
                </div>

                <div class="flex-1 text-left px-4">
                    <label class="block text-xs text-gray-400 uppercase font-bold">Kategori</label>
                    <select name="category" class="w-full focus:outline-none text-gray-700 bg-transparent font-medium cursor-pointer border-none p-0 focus:ring-0">
                        <option value="">Semua Kategori</option>
                        {{-- Dropdown ini akan otomatis terisi jika Anda mengirim data categories dari HomeController --}}
                        @isset($categories)
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-bold transition shadow-lg shadow-orange-500/30">
                    Cari Sekarang
                </button>
            </form>
        </div>
    </section>

    {{-- DAFTAR LAPANGAN --}}
    <section class="max-w-6xl mx-auto py-16 px-4">
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Rekomendasi Tempat Terpopuler</h2>
            <p class="text-gray-500 font-medium">Menampilkan {{ $places->count() }} tempat</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($places as $place)
                <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition bg-white border border-gray-100 group flex flex-col h-full">
                    {{-- GAMBAR --}}
                    <div class="relative h-48 overflow-hidden shrink-0 bg-gray-100">
                        @if($place->image)
                            <img src="{{ asset('storage/' . $place->image) }}" alt="{{ $place->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-4 right-4 bg-white/90 px-3 py-1 rounded-full text-xs font-bold text-gray-700 shadow-sm">
                            ⭐ 4.8
                        </div>
                    </div>

                    {{-- KONTEN --}}
                    <div class="p-5 flex flex-col flex-grow">
                        <div>
                            <span class="text-blue-600 text-xs font-bold uppercase tracking-wider bg-blue-50 px-2 py-1 rounded">
                                {{ $place->category?->name ?? 'Umum' }}
                            </span>
                            <h3 class="text-xl font-bold mt-2 text-gray-900 leading-tight">{{ $place->name }}</h3>
                            <p class="text-gray-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4 flex-shrink-0 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="truncate">{{ Str::limit($place->location ?? 'Lokasi tidak tersedia', 35) }}</span>
                            </p>
                        </div>

                        {{-- FOOTER CARD (HARGA & TOMBOL) --}}
                        <div class="mt-auto pt-4 flex items-center justify-between border-t border-gray-100">
                            <div>
                                <span class="text-lg font-extrabold text-gray-900 block">
                                    Rp {{ number_format($place->price_per_hour, 0, ',', '.') }}
                                </span>
                                <small class="text-gray-500 font-medium">/jam</small>
                            </div>

                            <a href="{{ route('booking.create', $place->id) }}" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-md hover:shadow-blue-500/20">
                                Booking
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-3 text-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                    <div class="text-gray-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-gray-500 text-lg font-medium">Maaf, tempat yang kamu cari tidak ditemukan.</p>
                    <a href="{{ route('home') }}" class="text-blue-600 hover:underline mt-2 inline-block">Reset Pencarian</a>
                </div>
            @endforelse
        </div>
    </section>
</x-app-layout>
