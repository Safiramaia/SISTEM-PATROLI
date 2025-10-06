<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LokasiPatroliSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lokasi_patroli')->insert([
            [
                'cabang_id' => 1, 
                'nama_lokasi' => 'Halaman Depan',
                'deskripsi' => 'Area depan gedung utama, akses keluar masuk kendaraan.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1, 
                'nama_lokasi' => 'Ruang Lobby',
                'deskripsi' => 'Tempat penerimaan tamu dan titik awal pelayanan.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Kepala Cabang',
                'deskripsi' => 'Ruang pimpinan cabang, perlu pemeriksaan keamanan khusus.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Kerja',
                'deskripsi' => 'Ruang kerja staf operasional, pastikan kondisi aman dan rapi.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Kabid Dukbis',
                'deskripsi' => 'Ruang Kepala Bidang Dukungan Bisnis, pemeriksaan akses terbatas.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Dukbis',
                'deskripsi' => 'Area kerja bagian Dukungan Bisnis, pastikan dokumen dan aset aman.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Kabid Inpeksi dan Pengujian',
                'deskripsi' => 'Kantor Kepala Bidang Inspeksi dan Pengujian, akses khusus staf terkait.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1, 
                'nama_lokasi' => 'Ruang Rapat',
                'deskripsi' => 'Ruang untuk pertemuan internal maupun eksternal.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Administrasi Lab',
                'deskripsi' => 'Area administrasi laboratorium, pusat pencatatan dan dokumen lab.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Laboratorium Panas',
                'deskripsi' => 'Lab pengujian sampel dengan suhu tinggi, perlu keamanan ekstra.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Laboratorium Instrumen 1',
                'deskripsi' => 'Lab instrumen pertama untuk pengujian teknis.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Laboratorium Kalori',
                'deskripsi' => 'Lab untuk pengujian nilai kalori bahan sampel.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Halaman Belakang',
                'deskripsi' => 'Area parkir dan akses belakang gedung.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Server',
                'deskripsi' => 'Ruang penyimpanan server dan perangkat IT, akses terbatas.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Ruang Peralatan',
                'deskripsi' => 'Tempat penyimpanan peralatan kerja dan teknis.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cabang_id' => 1,
                'nama_lokasi' => 'Laboratorium Instrumen 2',
                'deskripsi' => 'Lab instrumen kedua untuk pengujian teknis lanjutan.',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
