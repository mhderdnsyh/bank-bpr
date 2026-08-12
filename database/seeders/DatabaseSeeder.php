<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Produk;
use App\Models\Berita;
use App\Models\Lokasi;
use App\Models\Laporan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Produk::create([
            'nama_produk' => 'Tabungan BPR Utama',
            'kategori' => 'Tabungan',
            'deskripsi' => 'Tabungan harian dengan suku bunga tinggi, tanpa biaya administrasi bulanan, dan dijamin oleh LPS.'
        ]);

        Produk::create([
            'nama_produk' => 'Deposito Berjangka Sejahtera',
            'kategori' => 'Deposito',
            'deskripsi' => 'Simpanan berjangka aman dengan pilihan tenor 1, 3, 6, hingga 12 bulan dengan bunga sangat kompetitif.'
        ]);

        Produk::create([
            'nama_produk' => 'Kredit Usaha Mikro (KUM)',
            'kategori' => 'Kredit',
            'deskripsi' => 'Fasilitas pinjaman modal kerja & investasi untuk pengembangan usaha mikro, kecil, dan menengah.'
        ]);

        Produk::create([
            'nama_produk' => 'Kredit Pemilikan Rumah (KPR)',
            'kategori' => 'Kredit',
            'deskripsi' => 'Solusi pembiayaan pembelian rumah atau renovasi dengan proses cepat dan cicilan terjangkau.'
        ]);

        Berita::create([
            'judul' => 'Bank BPR Gelar Edukasi Keuangan Bagi Pelaku UMKM',
            'isi' => 'Dalam rangka mendukung literasi keuangan nasional, Bank BPR menyelenggarakan seminar edukasi manajemen keuangan untuk 100 pelaku UMKM.',
            'tanggal' => '2026-08-01'
        ]);

        Berita::create([
            'judul' => 'Kinerja Positif BPR Kuartal II 2026 Mencapai Target',
            'isi' => 'Bank BPR berhasil mencatatkan pertumbuhan aset sebesar 15% dan penyaluran kredit yang sehat sepanjang semester pertama tahun 2026.',
            'tanggal' => '2026-07-15'
        ]);

        Lokasi::create([
            'nama_cabang' => 'Kantor Pusat Jakarta',
            'alamat' => 'Jl. Jend. Sudirman No. 45, Jakarta Pusat',
            'link_maps' => 'https://maps.google.com'
        ]);

        Lokasi::create([
            'nama_cabang' => 'Kantor Cabang Bandung',
            'alamat' => 'Jl. Asia Afrika No. 128, Bandung',
            'link_maps' => 'https://maps.google.com'
        ]);

        Lokasi::create([
            'nama_cabang' => 'Kantor Cabang Surabaya',
            'alamat' => 'Jl. Pemuda No. 88, Surabaya',
            'link_maps' => 'https://maps.google.com'
        ]);

        Laporan::create([
            'nama_laporan' => 'Laporan Keuangan Publikasi Triwulan II 2026',
            'tahun' => 2026,
            'file_path' => null
        ]);

        Laporan::create([
            'nama_laporan' => 'Laporan Audit Tahunan & Tata Kelola 2025',
            'tahun' => 2025,
            'file_path' => null
        ]);
    }
}
