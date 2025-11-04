<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    <section id="listings" class="py-30 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-extrabold text-gray-900 text-center mb-4">
                Pilihan Properti Rekomendasi
            </h2>
            <p class="text-xl text-gray-600 text-center mb-12">
                Lihat villa dan rumah premium yang paling dicari oleh pelanggan kami.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl cursor-pointer">
                    <div class="relative">
                        <img class="w-full h-72 object-cover"
                            src="{{ asset('img/properti_1.jpg') }}"
                            alt="Villa Eighty8 Private Residence">
                        <span class="absolute top-3 left-3 bg-white text-gray-800 text-sm font-semibold px-3 py-1 rounded-full shadow-md">
                            Pilihan tamu
                        </span>
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">Villa di Kerobokan Kelod</h3>
                        <p class="text-sm text-gray-500 mt-1 truncate">Villa Eighty8 Private Residence, Gym,...</p>

                        <div class="flex justify-between items-center mt-3">
                            <div class="flex items-center text-sm font-medium text-gray-800">
                                <span class="text-indigo-600 mr-1">★</span>
                                4,95 (55)
                            </div>
                            <a href="#" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">Lihat Detail</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl cursor-pointer">
                    <div class="relative">
                        <img class="w-full h-72 object-cover"
                            src="{{ asset('img/properti_2.jpg') }}"
                            alt="Villa 2BR yang damai">
                        <span class="absolute top-3 left-3 bg-white text-gray-800 text-sm font-semibold px-3 py-1 rounded-full shadow-md">
                            Pilihan tamu
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">Villa di Tibubeneng</h3>
                        <p class="text-sm text-gray-500 mt-1 truncate">Villa 2BR yang damai dengan...</p>
                        <div class="flex justify-between items-center mt-3">
                            <div class="flex items-center text-sm font-medium text-gray-800">
                                <span class="text-indigo-600 mr-1">★</span>
                                5 (8)
                            </div>
                            <a href="#" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">Lihat Detail</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl cursor-pointer">
                    <div class="relative">
                        <img class="w-full h-72 object-cover"
                            src="{{ asset('img/properti_2.jpg') }}"
                            alt="Villa 1 Kamar Tidur BARU">
                        <span class="absolute top-3 left-3 bg-white text-gray-800 text-sm font-semibold px-3 py-1 rounded-full shadow-md">
                            Pilihan tamu
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">Villa di Kerobokan Kelod</h3>
                        <p class="text-sm text-gray-500 mt-1 truncate">Villa 1 Kamar Tidur BARU @Seminyak...</p>
                        <div class="flex justify-between items-center mt-3">
                            <div class="flex items-center text-sm font-medium text-gray-800">
                                <span class="text-indigo-600 mr-1">★</span>
                                4,94 (70)
                            </div>
                            <a href="#" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">Lihat Detail</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl cursor-pointer">
                    <div class="relative">
                        <img class="w-full h-72 object-cover"
                            src="{{ asset('img/properti_2.jpg') }}"
                            alt="Bunga kolam renang">
                        <span class="absolute top-3 left-3 bg-white text-gray-800 text-sm font-semibold px-3 py-1 rounded-full shadow-md">
                            Pilihan tamu
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">Villa di Kuta</h3>
                        <p class="text-sm text-gray-500 mt-1 truncate">Bunga kolam renang - DayBed - Spa...</p>
                        <div class="flex justify-between items-center mt-3">
                            <div class="flex items-center text-sm font-medium text-gray-800">
                                <span class="text-indigo-600 mr-1">★</span>
                                5 (42)
                            </div>
                            <a href="#" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">Lihat Detail</a>
                        </div>
                    </div>
                </div>

            </div>

            <div class="text-center mt-12">
                <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-8 
                              rounded-full transition duration-300 shadow-xl inline-block text-lg">
                    Lihat Semua Properti Tersedia
                </a>
            </div>
        </div>
    </section>
</body>

</html>