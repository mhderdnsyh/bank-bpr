@extends('layouts.app')

@section('title', 'Bank BPR - Solusi Keuangan Aman & Terpercaya')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-bpr-blue via-blue-900 to-indigo-900 text-white py-20 lg:py-28 overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center space-x-2 bg-blue-800/80 border border-blue-700/50 rounded-full px-4 py-1.5 text-xs text-amber-300 font-semibold tracking-wide shadow-sm">
                    <i class="fa-solid fa-star"></i>
                    <span>Bank Perekonomian Rakyat Terpercaya</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                    Solusi Keuangan <br>
                    <span class="text-amber-400">Aman & Terpercaya</span>
                </h1>
                <p class="text-lg text-blue-100 max-w-xl leading-relaxed">
                    Wujudkan impian finansial Anda bersama Bank BPR. Kami siap membantu pertumbuhan usaha mikro, kecil, dan simpanan keluarga Anda dengan aman.
                </p>
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-4">
                    <a href="{{ route('produk') }}" class="bg-amber-400 text-bpr-blue font-bold px-8 py-4 rounded-xl shadow-lg hover:bg-amber-300 hover:shadow-xl transition text-center text-base">
                        Jelajahi Produk
                    </a>
                    <a href="{{ route('lokasi') }}" class="border border-white/30 bg-white/10 backdrop-blur-md text-white font-semibold px-8 py-4 rounded-xl hover:bg-white/20 transition text-center text-base">
                        <i class="fa-solid fa-location-dot mr-2"></i> Temukan Cabang
                    </a>
                </div>
            </div>
            
            <div class="relative hidden lg:block">
                <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-8 shadow-2xl relative">
                    <div class="bg-white text-gray-800 rounded-2xl p-6 shadow-md mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Simulasi Deposito</span>
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full">Bunga s/d 6.25%</span>
                        </div>
                        <p class="text-2xl font-extrabold text-bpr-blue">Rp 50.000.000</p>
                        <p class="text-xs text-gray-500 mt-1">Estimasi hasil simpanan aman terjamin LPS</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="bg-blue-950/60 p-4 rounded-xl border border-white/10">
                            <i class="fa-solid fa-user-shield text-amber-400 text-2xl mb-2"></i>
                            <p class="text-xs text-blue-200">Keamanan Terjamin</p>
                            <p class="text-sm font-bold text-white mt-1">100% LPS</p>
                        </div>
                        <div class="bg-blue-950/60 p-4 rounded-xl border border-white/10">
                            <i class="fa-solid fa-bolt text-amber-400 text-2xl mb-2"></i>
                            <p class="text-xs text-blue-200">Proses Pinjaman</p>
                            <p class="text-sm font-bold text-white mt-1">Cepat & Mudah</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Key Features / Advantages -->
<div class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-12 h-12 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center text-xl font-bold flex-shrink-0">
                    <i class="fa-solid fa-shield-virus"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base mb-1">Aman & Terjamin</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Terdaftar dan diawasi OJK serta peserta penjaminan LPS.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-xl flex items-center justify-center text-xl font-bold flex-shrink-0">
                    <i class="fa-solid fa-percent"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base mb-1">Bunga Kompetitif</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Imbal hasil tabungan & deposito lebih tinggi dibanding bank umum.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-xl flex items-center justify-center text-xl font-bold flex-shrink-0">
                    <i class="fa-solid fa-hands-holding-circle"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base mb-1">Dukungan UMKM</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Pembiayaan modal usaha dengan syarat ringan & fleksibel.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-50 transition">
                <div class="w-12 h-12 bg-indigo-100 text-indigo-700 rounded-xl flex items-center justify-center text-xl font-bold flex-shrink-0">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base mb-1">Pelayanan Cepat</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Proses pengajuan dan pencairan dana kredit cepat tanpa ribet.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Produk Unggulan Section -->
<div class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-extrabold uppercase tracking-widest text-blue-600 bg-blue-100 px-3 py-1 rounded-full">Layanan Terbaik</span>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-3">Produk & Layanan Unggulan</h2>
            <p class="text-gray-500 text-sm mt-2">Pilihan solusi keuangan yang disesuaikan dengan kebutuhan masa depan Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($produk as $item)
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition border border-gray-100 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-6">
                        <span class="bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-lg uppercase tracking-wider">{{ $item->kategori }}</span>
                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
                            @if($item->kategori == 'Tabungan')
                                <i class="fa-solid fa-wallet text-blue-600"></i>
                            @elseif($item->kategori == 'Deposito')
                                <i class="fa-solid fa-piggy-bank text-amber-600"></i>
                            @else
                                <i class="fa-solid fa-hand-holding-dollar text-emerald-600"></i>
                            @endif
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $item->nama_produk }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">{{ $item->deskripsi }}</p>
                </div>
                <a href="{{ route('produk') }}" class="w-full bg-gray-50 hover:bg-bpr-blue hover:text-white text-gray-700 font-bold py-3 rounded-xl transition text-center text-sm inline-block">
                    Selengkapnya <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Berita Terbaru Section -->
<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-blue-600 bg-blue-100 px-3 py-1 rounded-full">Kabar BPR</span>
                <h2 class="text-3xl font-extrabold text-gray-900 mt-3">Berita & Informasi Terbaru</h2>
            </div>
            <a href="{{ route('berita') }}" class="mt-4 md:mt-0 text-blue-600 font-bold text-sm hover:underline flex items-center">
                Lihat Semua Berita <i class="fa-solid fa-chevron-right text-xs ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($berita as $item)
            <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 hover:shadow-md transition">
                <div class="bg-bpr-blue h-40 p-6 flex flex-col justify-end text-white relative">
                    <span class="bg-amber-400 text-bpr-blue text-[10px] font-extrabold px-2.5 py-1 rounded-md uppercase w-max mb-2">Informasi</span>
                    <p class="text-xs text-blue-200"><i class="fa-regular fa-calendar mr-1"></i> {{ date('d M Y', strtotime($item->tanggal)) }}</p>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-gray-900 text-lg mb-2 line-clamp-2">{{ $item->judul }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-3 mb-4">{{ $item->isi }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
