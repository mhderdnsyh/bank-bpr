@extends('layouts.app')

@section('title', 'Laporan Keuangan - Bank BPR')

@section('content')
<div class="bg-bpr-blue text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold mb-3">Laporan Keuangan & Transparansi</h1>
        <p class="text-blue-100 max-w-xl mx-auto text-base">Komitmen transparansi publik dan tata kelola perusahaan yang baik (Good Corporate Governance).</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
            <h2 class="font-bold text-gray-900 text-lg">Publikasi Laporan Keuangan</h2>
            <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-3 py-1 rounded-full"><i class="fa-solid fa-lock mr-1"></i> Terverifikasi OJK</span>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach($laporans as $item)
            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-blue-50/30 transition">
                <div class="flex items-center space-x-4 mb-4 sm:mb-0">
                    <div class="w-12 h-12 bg-red-100 text-red-600 rounded-xl flex items-center justify-center text-xl font-bold flex-shrink-0">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base mb-1">{{ $item->nama_laporan }}</h3>
                        <p class="text-xs text-gray-500">Tahun Buku: <span class="font-semibold text-gray-700">{{ $item->tahun }}</span></p>
                    </div>
                </div>

                <a href="#" class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 hover:bg-bpr-blue hover:text-white text-gray-700 rounded-xl text-xs font-bold transition">
                    <i class="fa-solid fa-download mr-2"></i> Unduh Laporan (PDF)
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
