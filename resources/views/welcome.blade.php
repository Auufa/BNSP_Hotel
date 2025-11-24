<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL TONY</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans bg-gray-50">

    <!-- NAVBAR -->
    <nav class="fixed w-full z-20 top-0 left-0 bg-black/60 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

            <!-- Logo -->
            <a href="#" class="text-white text-2xl font-bold">HOTEL TONY</a>

            <!-- Menu Desktop -->
            <ul class="hidden md:flex space-x-8 text-white font-medium">
    <li><a href="#" class="hover:text-yellow-400">Home</a></li>
    <li><a href="#about" class="hover:text-yellow-400">About</a></li>
    <li><a href="#rooms" class="hover:text-yellow-400">Rooms</a></li>
    <li><a href="#contact" class="hover:text-yellow-400">Contact</a></li>
    <li>
        <a href="{{ route('pemesanan.store') }}" class="hover:text-yellow-400 font-semibold px-4 py-2 bg-yellow-500 rounded-lg hover:bg-yellow-600">
            Table
        </a>
    </li>
</ul>


            <!-- Hamburger Button -->
            <button id="menuBtn" class="md:hidden text-white text-3xl">☰</button>
        </div>

        <!-- Menu Mobile -->
        <div id="mobileMenu" class="hidden md:hidden bg-black/70 text-white">
    <ul class="flex flex-col py-4 px-6 space-y-4 font-medium">
        <li><a href="#" class="hover:text-yellow-400">Home</a></li>
        <li><a href="#about" class="hover:text-yellow-400">About</a></li>
        <li><a href="#rooms" class="hover:text-yellow-400">Rooms</a></li>
        <li><a href="#contact" class="hover:text-yellow-400">Contact</a></li>
        <li>
            <a href="{{ route('pemesanan.store') }}" class="hover:text-yellow-400 font-semibold px-4 py-2 bg-yellow-500 rounded-lg hover:bg-yellow-600">
                Table
            </a>
        </li>
    </ul>
</div>

    </nav>

    <script>
        const menuBtn = document.getElementById("menuBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        menuBtn.addEventListener("click", () => mobileMenu.classList.toggle("hidden"));
    </script>

    <!-- HERO SECTION -->
    <section class="h-screen bg-cover bg-center relative"
        style="background-image: url('https://cdn.britannica.com/96/115096-050-5AFDAF5D/Bellagio-Hotel-Casino-Las-Vegas.jpg');">
        
        <div class="bg-black/60 absolute inset-0"></div>

        <div class="relative z-10 flex flex-col justify-center items-center h-full text-center text-white px-4">
            <h1 class="text-5xl md:text-6xl font-bold mb-4">Selamat Datang di HOTEL TONY</h1>
            <p class="text-lg md:text-xl mb-6 max-w-xl">
                Nikmati kenyamanan & layanan terbaik di pusat kota.
            </p>
            <a href="#rooms" class="px-6 py-3 bg-yellow-500 rounded-lg font-semibold hover:bg-yellow-600">
                Lihat Kamar
            </a>
        </div>
    </section>

    <section class="py-16 bg-white text-center" id="about">
    <h2 class="text-3xl font-bold mb-6">Tentang Kami</h2>
    <p class="max-w-2xl mx-auto text-gray-600">
        HOTEL BNSP adalah hotel modern dengan fasilitas terbaik, lokasi strategis, dan pelayanan ramah.
        Kami berkomitmen memberikan pengalaman menginap yang nyaman dan berkelas.
    </p>

    <!-- Video YouTube -->
    <div class="mt-10 flex justify-center">
        <iframe class="w-full max-w-3xl h-64 md:h-96 rounded-lg shadow-lg"
            src="https://www.youtube.com/embed/qKv7AR4IvVE"
            title="YouTube video"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
        </iframe>
    </div>
</section>


   <!-- ROOMS -->
<section class="py-16 bg-gray-100" id="rooms">
    <h2 class="text-center text-3xl font-bold mb-10">Tipe Kamar</h2>

    <div class="grid md:grid-cols-3 gap-8 px-6 md:px-20">

        <!-- Room 1 -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <img src="https://cdn-5e8d3114f911ca0ca0d2b972.closte.com/wp-content/uploads/2020/05/Standard-Room-2.jpg"
                 class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-semibold">Standard Room</h3>
                <p class="text-gray-600 mt-2">Cocok untuk perjalanan singkat & budget hemat.</p>
                <p class="font-bold mt-4 text-yellow-600">Rp 500.000 / malam</p>

                <a href="{{ route('pemesanan.create') }}"
                   class="mt-4 inline-block px-4 py-2 bg-yellow-500 text-white rounded-lg font-semibold hover:bg-yellow-600">
                    Pesan Sekarang
                </a>
            </div>
        </div>

        <!-- Room 2 -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <img src="https://padmahotelsemarang.com/images/rooms/deluxe-thumb.webp"
                 class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-semibold">Deluxe Room</h3>
                <p class="text-gray-600 mt-2">Lebih luas dengan fasilitas premium.</p>
                <p class="font-bold mt-4 text-yellow-600">Rp 800.000 / malam</p>

                <a href="{{ route('pemesanan.create') }}"
                   class="mt-4 inline-block px-4 py-2 bg-yellow-500 text-white rounded-lg font-semibold hover:bg-yellow-600">
                    Pesan Sekarang
                </a>
            </div>
        </div>

        <!-- Room 3 -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <img src="https://www.hoteltentrem.com/yogyakarta/wp-content/uploads/sites/2/2025/01/Executive-Suite-1.jpg"
                 class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-semibold">Executive Suite</h3>
                <p class="text-gray-600 mt-2">Kemewahan & kenyamanan dalam satu paket.</p>
                <p class="font-bold mt-4 text-yellow-600">Rp 1.200.000 / malam</p>

                <a href="{{ route('pemesanan.create') }}"
                   class="mt-4 inline-block px-4 py-2 bg-yellow-500 text-white rounded-lg font-semibold hover:bg-yellow-600">
                    Pesan Sekarang
                </a>
            </div>
        </div>

    </div>
</section>

    <!-- FOOTER -->
    <footer id="contact" class="bg-black text-center py-6 text-white">
        <p>&copy; {{ date('Y') }} HOTEL BNSP. All Rights Reserved.</p>
        <p class="text-gray-400 mt-1">No Telp: 0829281829 </p>
        <p class="text-gray-400 mt-1">Email: hotelbnsp@gmail.com</p>
    </footer>

</body>
</html>
