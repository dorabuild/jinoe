<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jinoe Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-blue-600 p-4 shadow-lg">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-white text-2xl font-bold italic">JINOE.</a>
            <div class="space-x-4 text-white">
                <a href="/" class="hover:underline">Home</a>
                <a href="#" class="hover:underline">My Bookings</a>
            </div>
        </div>
    </nav>

    <div class="mt-6">
        @yield('content')
    </div>

</body>
</html>
