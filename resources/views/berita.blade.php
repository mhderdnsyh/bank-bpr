@extends('layouts.app')

@section('title', 'Berita & Informasi - Bank BPR')

@section('content')
<div class="bg-bpr-blue text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold mb-3">Berita & Informasi Terkini</h1>
        <p class="text-blue-100 max-w-xl mx-auto text-base">Ikuti perkembangan kinerja, edukasi keuangan, dan pengumuman resmi Bank BPR.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($beritas as $item)
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col justify-between">
            <div>
                <div class="bg-gradient-to-r from-bpr-blue to-blue-900 h-44 p-6 flex flex-col justify-between text-white">
                    <span class="bg-amber-400 text-bpr-blue text-[10px] font-extrabold px-2.5 py-1 rounded-md uppercase w-max">Berita BPR</span>
                    <div>
                        <p class="text-xs text-blue-200"><i class="fa-regular fa-calendar mr-1"></i> {{ date('d F Y', strtotime($item->tanggal)) }}</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 leading-snug">{{ $item->judul }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $item->isi }}</p>
                </div>
            </div>
            <div class="p-6 pt-0">
                <div class="border-t border-gray-100 pt-4 flex justify-between items-center text-xs text-gray-500">
                    <span><i class="fa-solid fa-building-columns text-blue-600 mr-1"></i> Redaksi BPR</span>
                    <span class="text-blue-600 font-bold hover:underline cursor-pointer">Baca Selengkapnya</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
