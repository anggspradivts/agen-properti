<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="#" class="flex-shrink-0">
                    <span class="text-3xl font-extrabold text-indigo-600">Agen</span>
                    <span class="text-3xl font-light text-gray-800">Property</span>
                </a>

                <nav class="hidden md:flex space-x-8">
                    <a href="#home" class="text-lg font-medium text-gray-700 hover:text-indigo-600 transition duration-150">Beranda</a>
                    <a href="/properti" class="text-lg font-medium text-gray-700 hover:text-indigo-600 transition duration-150">Properti</a>
                    <a href="/layanan" class="text-lg font-medium text-gray-700 hover:text-indigo-600 transition duration-150">Layanan</a>
                    <a href="#about" class="text-lg font-medium text-gray-700 hover:text-indigo-600 transition duration-150">Tentang Kami</a>
                    <a href="#contact" class="text-lg font-medium text-gray-700 hover:text-indigo-600 transition duration-150">Kontak</a>
                </nav>

                <a href="#contact" class="hidden md:inline-flex items-center justify-center 
                                      px-4 py-2 border border-transparent text-base 
                                      font-medium rounded-md shadow-sm text-white 
                                      bg-indigo-600 hover:bg-indigo-700 transition duration-150">
                    Konsultasi Gratis
                </a>

            </div>
        </div>
    </header>
    <section class="relative h-screen flex items-center justify-center text-center">
        <div class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('URL_GAMBAR_PROPERTI_PREMIUM');">
        </div>
        <div class="absolute inset-0 bg-black opacity-50"></div>

        <div class="relative z-10 p-4 max-w-3xl">
            <h1 class="text-white text-5xl md:text-7xl font-extrabold mb-4 leading-tight">
                Temukan <span class="text-indigo-400">Rumah Impian</span> Anda
            </h1>
            <p class="text-white text-lg md:text-xl mb-8">
                Angen Property menyediakan properti terbaik dengan legalitas terjamin dan harga kompetitif.
            </p>
            <a href="#featured-listings"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-8 rounded-full 
                  transition duration-300 shadow-xl inline-block text-lg">
                Lihat Properti Unggulan
            </a>
        </div>
    </section>
    <footer class="bg-gray-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 border-b border-gray-700 pb-8">

                <div>
                    <a href="#" class="mb-4 inline-block">
                        <span class="text-3xl font-extrabold text-indigo-400">Angen</span>
                        <span class="text-3xl font-light">Property</span>
                    </a>
                    <p class="text-gray-400 text-sm mt-2">
                        Mewujudkan impian properti Anda dengan layanan terbaik.
                    </p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold mb-4 text-indigo-400">Navigasi</h3>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition duration-150">Beranda</a></li>
                        <li><a href="#listings" class="text-gray-400 hover:text-white transition duration-150">Properti</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition duration-150">Tentang Kami</a></li>
                        <li><a href="#faq" class="text-gray-400 hover:text-white transition duration-150">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-semibold mb-4 text-indigo-400">Layanan</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-150">Jual Properti</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-150">Beli Properti</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-150">Konsultasi Legal</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-150">Pencarian Lokasi</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-semibold mb-4 text-indigo-400">Hubungi Kami</h3>
                    <p class="text-gray-400">Jl. Contoh Properti No. 123, Jakarta</p>
                    <p class="text-gray-400 mt-2">Email: info@angenproperty.com</p>
                    <p class="text-gray-400">Telp: (021) 123-4567</p>

                    <div class="flex space-x-4 mt-4 text-2xl">
                        <a href="#" class="text-gray-400 hover:text-indigo-400 transition duration-150">[Fb Icon]</a>
                        <a href="#" class="text-gray-400 hover:text-indigo-400 transition duration-150">[Ig Icon]</a>
                        <a href="#" class="text-gray-400 hover:text-indigo-400 transition duration-150">[Tw Icon]</a>
                    </div>
                </div>
            </div>

            <div class="pt-8 text-center text-gray-500 text-sm">
                &copy; 2025 Angen Property. Hak Cipta Dilindungi Undang-Undang. Dibuat dengan Tailwind CSS.
            </div>
        </div>
    </footer>
</body>

</html>