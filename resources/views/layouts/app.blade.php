<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bank BPR - Solusi Keuangan Aman & Terpercaya')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        bpr: {
                            blue: '#0F2C59',
                            gold: '#DFA878',
                            light: '#F8F9FA',
                            accent: '#1E56A0',
                            card: '#FFFFFF'
                        }
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen font-sans">

    <!-- Top Announcement Bar -->
    <div class="bg-bpr-blue text-white text-xs py-2 px-4 border-b border-blue-900">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span><i class="fa-solid fa-shield-halved text-amber-400 mr-1"></i> Terdaftar & Diawasi oleh OJK</span>
                <span class="hidden md:inline"><i class="fa-solid fa-building-columns text-amber-400 mr-1"></i> Peserta Penjaminan LPS</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="tel:0211234567" class="hover:text-amber-300 transition"><i class="fa-solid fa-phone mr-1"></i> (021) 123-4567</a>
                <span class="hidden md:inline">|</span>
                <a href="mailto:info@bankbpr.co.id" class="hidden md:inline hover:text-amber-300 transition"><i class="fa-solid fa-envelope mr-1"></i> info@bankbpr.co.id</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo BPR -->
                <a href="{{ route('beranda') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-bpr-blue text-amber-400 rounded-xl flex items-center justify-center font-bold text-xl shadow-md">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold tracking-tight text-bpr-blue">BANK <span class="text-blue-600">BPR</span></span>
                        <p class="text-[10px] text-gray-500 font-semibold tracking-wider uppercase">Tumbuh Bersama Anda</p>
                    </div>
                </a>

                <!-- Desktop Navigation Menu -->
                <nav class="hidden md:flex space-x-8 font-semibold text-sm">
                    <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600' }} py-2 transition duration-150">Beranda</a>
                    <a href="{{ route('produk') }}" class="{{ request()->routeIs('produk') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600' }} py-2 transition duration-150">Produk & Layanan</a>
                    <a href="{{ route('berita') }}" class="{{ request()->routeIs('berita') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600' }} py-2 transition duration-150">Berita</a>
                    <a href="{{ route('lokasi') }}" class="{{ request()->routeIs('lokasi') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600' }} py-2 transition duration-150">Lokasi Cabang</a>
                    <a href="{{ route('laporan') }}" class="{{ request()->routeIs('laporan') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600' }} py-2 transition duration-150">Laporan Keuangan</a>
                </nav>

                <!-- CTA Button -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('produk') }}" class="bg-bpr-blue text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-md hover:bg-blue-900 hover:shadow-lg transition">
                        Ajukan Pinjaman
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 pt-2 pb-4 space-y-2 font-medium">
            <a href="{{ route('beranda') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Beranda</a>
            <a href="{{ route('produk') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Produk & Layanan</a>
            <a href="{{ route('berita') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Berita</a>
            <a href="{{ route('lokasi') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Lokasi Cabang</a>
            <a href="{{ route('laporan') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Laporan Keuangan</a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Component -->
    <footer class="bg-bpr-blue text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 bg-amber-400 text-bpr-blue rounded-lg flex items-center justify-center font-bold">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                        <span class="text-xl font-bold text-white tracking-wide">BANK BPR</span>
                    </div>
                    <p class="text-sm text-gray-400 mb-4 leading-relaxed">
                        Mitra keuangan terpercaya masyarakat Indonesia. Memberikan solusi simpanan & kredit dengan bunga kompetitif dan proses cepat.
                    </p>
                    <div class="flex space-x-3 text-lg">
                        <a href="#" class="w-8 h-8 bg-blue-900 rounded-full flex items-center justify-center hover:bg-amber-400 hover:text-bpr-blue transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-8 h-8 bg-blue-900 rounded-full flex items-center justify-center hover:bg-amber-400 hover:text-bpr-blue transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 bg-blue-900 rounded-full flex items-center justify-center hover:bg-amber-400 hover:text-bpr-blue transition"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>

                <div>
                    <h3 class="text-white font-bold text-base mb-4 border-b border-blue-900 pb-2">Produk Utama</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('produk', ['kategori' => 'Tabungan']) }}" class="hover:text-amber-300 transition">Tabungan BPR Utama</a></li>
                        <li><a href="{{ route('produk', ['kategori' => 'Deposito']) }}" class="hover:text-amber-300 transition">Deposito Berjangka</a></li>
                        <li><a href="{{ route('produk', ['kategori' => 'Kredit']) }}" class="hover:text-amber-300 transition">Kredit Usaha Mikro (KUM)</a></li>
                        <li><a href="{{ route('produk', ['kategori' => 'Kredit']) }}" class="hover:text-amber-300 transition">KPR BPR</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-bold text-base mb-4 border-b border-blue-900 pb-2">Navigasi Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('beranda') }}" class="hover:text-amber-300 transition">Beranda</a></li>
                        <li><a href="{{ route('berita') }}" class="hover:text-amber-300 transition">Berita & Informasi</a></li>
                        <li><a href="{{ route('lokasi') }}" class="hover:text-amber-300 transition">Lokasi Cabang</a></li>
                        <li><a href="{{ route('laporan') }}" class="hover:text-amber-300 transition">Laporan Keuangan</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-bold text-base mb-4 border-b border-blue-900 pb-2">Keamanan & Otoritas</h3>
                    <div class="bg-blue-950 p-4 rounded-xl space-y-3 text-xs border border-blue-900">
                        <div class="flex items-center space-x-3">
                            <i class="fa-solid fa-shield-halved text-amber-400 text-2xl"></i>
                            <div>
                                <p class="font-bold text-white">Diawasi Oleh OJK</p>
                                <p class="text-gray-400">Otoritas Jasa Keuangan</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3 pt-2 border-t border-blue-900">
                            <i class="fa-solid fa-building-columns text-amber-400 text-2xl"></i>
                            <div>
                                <p class="font-bold text-white">Dijamin LPS</p>
                                <p class="text-gray-400">Lembaga Penjamin Simpanan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-blue-900 text-center text-xs text-gray-500 flex flex-col md:flex-row justify-between items-center space-y-2 md:space-y-0">
                <p>&copy; {{ date('Y') }} PT Bank BPR. Seluruh Hak Cipta Dilindungi Undang-Undang.</p>
                <p>Website dikembangkan dengan Laravel & Tailwind CSS.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
