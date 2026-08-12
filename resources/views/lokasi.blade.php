@extends('layouts.app')

@section('title', 'Lokasi Cabang - Bank BPR')

@section('content')
<div class="bg-bpr-blue text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold mb-3">Jaringan Kantor & Lokasi Cabang</h1>
        <p class="text-blue-100 max-w-xl mx-auto text-base">Kunjungi kantor cabang Bank BPR terdekat di kota Anda untuk layanan tatap muka yang ramah.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($lokasis as $item)
        <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm hover:shadow-xl transition flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center text-xl font-bold mb-6">
                    <i class="fa-solid fa-building-circle-check"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $item->nama_cabang }}</h3>
                <div class="flex items-start text-gray-600 text-sm mb-6 space-x-3">
                    <i class="fa-solid fa-location-dot text-red-500 text-base mt-1"></i>
                    <p class="leading-relaxed">{{ $item->alamat }}</p>
                </div>
            </div>

            @if($item->link_maps)
            <a href="{{ $item->link_maps }}" target="_blank" class="w-full border-2 border-bpr-blue text-bpr-blue font-bold py-3 rounded-xl hover:bg-bpr-blue hover:text-white transition text-center text-sm block">
                <i class="fa-solid fa-map-location-dot mr-2"></i> Buka Google Maps
            </a>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection
