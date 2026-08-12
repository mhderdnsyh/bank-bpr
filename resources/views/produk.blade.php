@extends('layouts.app')

@section('title', 'Produk & Layanan - Bank BPR')

@section('content')
<div class="bg-bpr-blue text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold mb-3">Produk & Layanan Perbankan</h1>
        <p class="text-blue-100 max-w-xl mx-auto text-base">Pilih solusi keuangan terbaik untuk simpanan dan pembiayaan usaha Anda.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Category Filter Badges -->
    <div class="flex flex-wrap justify-center gap-3 mb-12">
        <a href="{{ route('produk') }}" class="px-5 py-2.5 rounded-full text-sm font-bold transition {{ !$kategori ? 'bg-bpr-blue text-white shadow-md' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-100' }}">
            Semua Produk
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('produk', ['kategori' => $cat]) }}" class="px-5 py-2.5 rounded-full text-sm font-bold transition {{ $kategori == $cat ? 'bg-bpr-blue text-white shadow-md' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-100' }}">
            {{ $cat }}
        </a>
        @endforeach
    </div>

    <!-- Product Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($produks as $item)
        <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-xl transition flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-6">
                    <span class="bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-lg uppercase tracking-wider">{{ $item->kategori }}</span>
                    <div class="w-12 h-12 bg-blue-100/50 rounded-2xl flex items-center justify-center text-bpr-blue text-xl font-bold">
                        @if($item->kategori == 'Tabungan')
                            <i class="fa-solid fa-vault"></i>
                        @elseif($item->kategori == 'Deposito')
                            <i class="fa-solid fa-chart-line"></i>
                        @else
                            <i class="fa-solid fa-coins"></i>
                        @endif
                    </div>
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $item->nama_produk }}</h3>
                <p class="text-gray-600 text-sm leading-relaxed mb-6">{{ $item->deskripsi }}</p>

                <div class="space-y-2 border-t border-gray-100 pt-4 mb-6">
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="fa-solid fa-circle-check text-emerald-500 mr-2"></i> Dijamin oleh LPS
                    </div>
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="fa-solid fa-circle-check text-emerald-500 mr-2"></i> Proses mudah & cepat
                    </div>
                </div>
            </div>

            <a href="https://wa.me/628123456789?text=Halo%20Bank%20BPR,%20saya%20tertarik%20dengan%20{{ urlencode($item->nama_produk) }}" target="_blank" class="w-full bg-bpr-blue text-white font-bold py-3.5 rounded-xl shadow-md hover:bg-blue-900 transition text-center text-sm block">
                <i class="fa-brands fa-whatsapp text-emerald-400 mr-2"></i> Konsultasi Produk
            </a>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fa-solid fa-folder-open text-gray-300 text-5xl mb-4"></i>
            <p class="text-gray-500 font-semibold">Tidak ada produk dalam kategori ini.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
