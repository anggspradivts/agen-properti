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
    <section id="services" class="py-30 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-extrabold text-gray-900 text-center mb-4">
                Layanan Properti Inovatif
            </h2>
            <p class="text-xl text-gray-600 text-center mb-12">
                Kami menggabungkan profesionalisme dengan teknologi untuk pengalaman properti terbaik.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <div class="bg-gray-100 p-8 rounded-xl shadow-lg border-t-4 border-t-green-500">
                    <div class="flex items-start">
                        <span class="text-5xl text-green-500 mr-4">🌐</span>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Virtual & 3D Property Tour</h3>
                            <p class="text-gray-600">Jelajahi setiap sudut villa tanpa harus datang. Teknologi VR kami memberikan tur yang imersif, detail, dan nyaman dari rumah Anda.</p>
                            <a href="#" class="text-green-600 font-semibold mt-3 inline-block hover:text-green-700">Coba Sekarang →</a>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-100 p-8 rounded-xl shadow-lg border-t-4 border-t-indigo-600">
                    <div class="flex items-start">
                        <span class="text-5xl text-indigo-600 mr-4">⏱</span>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Fast Loan & Konsultasi KPR Digital</h3>
                            <p class="text-gray-600">Dapatkan persetujuan pembiayaan lebih cepat. Kami adalah solusi one-stop untuk pengajuan KPR/KPA dengan suku bunga terbaik dari bank terpercaya.</p>
                            <a href="#contact" class="text-indigo-600 font-semibold mt-3 inline-block hover:text-indigo-700">Ajukan Pinjaman →</a>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-100 p-8 rounded-xl shadow-lg border-t-4 border-t-teal-500">
                    <div class="flex items-start">
                        <span class="text-5xl text-teal-500 mr-4">🍃</span>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Green Living & Smart Home Integration</h3>
                            <p class="text-gray-600">Temukan properti dengan fitur hemat energi, desain ramah lingkungan, dan sistem keamanan pintar yang terintegrasi penuh.</p>
                            <a href="#listings" class="text-teal-600 font-semibold mt-3 inline-block hover:text-teal-700">Lihat Properti Pintar →</a>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-100 p-8 rounded-xl shadow-lg border-t-4 border-t-red-500">
                    <div class="flex items-start">
                        <span class="text-5xl text-red-500 mr-4">⚖</span>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Transparansi Legalitas Digital</h3>
                            <p class="text-gray-600">Semua dokumen legal properti dapat diakses secara digital. Transaksi aman, terjamin, dan bebas risiko dengan dukungan penuh tim ahli hukum kami.</p>
                            <a href="#about" class="text-red-600 font-semibold mt-3 inline-block hover:text-red-700">Pelajari Lebih Lanjut →</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</body>

</html>