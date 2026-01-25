<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangList = [
            [
                'nama_barang' => 'Laptop HP',
                'stok' => 5,
                'deskripsi' => 'Laptop HP dengan spesifikasi standar untuk kebutuhan pekerjaan',
            ],
            [
                'nama_barang' => 'Proyektor',
                'stok' => 3,
                'deskripsi' => 'Proyektor untuk presentasi dan kegiatan kampus',
            ],
            [
                'nama_barang' => 'Speaker Wireless',
                'stok' => 10,
                'deskripsi' => 'Speaker Bluetooth untuk acara-acara mahasiswa',
            ],
            [
                'nama_barang' => 'Kamera DSLR',
                'stok' => 4,
                'deskripsi' => 'Kamera DSLR untuk dokumentasi kegiatan',
            ],
            [
                'nama_barang' => 'Microphone Profesional',
                'stok' => 6,
                'deskripsi' => 'Microphone untuk rekaman dan presentasi',
            ],
            [
                'nama_barang' => 'Tripod Kamera',
                'stok' => 8,
                'deskripsi' => 'Tripod stabil untuk fotografi dan videografi',
            ],
            [
                'nama_barang' => 'Lampu Studio',
                'stok' => 7,
                'deskripsi' => 'Lampu untuk keperluan fotografi dan rekaman video',
            ],
            [
                'nama_barang' => 'Monitor LED 24 inch',
                'stok' => 6,
                'deskripsi' => 'Monitor LED untuk kebutuhan presentasi dan editing',
            ],
            [
                'nama_barang' => 'Printer Brother',
                'stok' => 2,
                'deskripsi' => 'Printer untuk dokumen dan tugas-tugas akademik',
            ],
            [
                'nama_barang' => 'Hard Drive Eksternal 1TB',
                'stok' => 12,
                'deskripsi' => 'Hard drive untuk backup dan penyimpanan data',
            ],
        ];

        foreach ($barangList as $barang) {
            Barang::create($barang);
        }
    }
}
