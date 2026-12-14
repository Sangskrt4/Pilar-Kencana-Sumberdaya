<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TrainingModule;

class TrainingModuleSeeder extends Seeder
{
    public function run()
    {
        $modules = [
            // Divisi Produksi
            [
                'division' => 'Produksi',
                'order_number' => 1,
                'title' => 'Induksi K3 & APD Wajib Area Tambang',
                'duration' => '15 Menit',
                'summary' => 'Standar penggunaan helm proyek, kacamata pelindung, rompi reflektif, dan sepatu safety di seluruh site.',
                'content' => "Setiap karyawan PT Pilar Kencana Sumberdaya yang memasuki area operasional tambang wajib mengenakan Alat Pelindung Diri (APD) lengkap: helm proyek standar SNI, kacamata pelindung, rompi reflektif hi-vis, dan sepatu safety.\n\nSebelum memulai shift kerja, pastikan seluruh APD dalam kondisi layak pakai. Laporkan segera setiap kondisi tidak aman (unsafe condition) atau tindakan tidak aman (unsafe act) kepada pengawas HSE di lapangan.",
                'quiz_questions' => [
                    [
                        'question' => 'APD mana yang wajib digunakan saat memasuki area operasional tambang?',
                        'options' => [
                            'Helm proyek, kacamata pelindung, rompi reflektif, dan sepatu safety',
                            'Hanya baju seragam kerja tanpa pelindung kepala',
                            'Topi kain dan sandal kerja',
                        ],
                        'answer' => 0,
                    ],
                    [
                        'question' => 'Apa yang harus dilakukan jika menemukan kondisi tidak aman di area kerja?',
                        'options' => [
                            'Mengabaikannya agar pekerjaan cepat selesai',
                            'Segera melapor kepada pengawas HSE atau atasan lapangan',
                            'Menunggu sampai akhir bulan untuk melaporkan',
                        ],
                        'answer' => 1,
                    ],
                ],
            ],
            [
                'division' => 'Produksi',
                'order_number' => 2,
                'title' => 'Prosedur Tanggap Darurat & Evakuasi Site',
                'duration' => '15 Menit',
                'summary' => 'Langkah evakuasi saat keadaan darurat, titik kumpul (muster point), dan pelaporan insiden.',
                'content' => "Saat alarm darurat berbunyi atau terjadi insiden di area tambang, hentikan seluruh aktivitas kerja secara aman dan matikan mesin unit sesuai prosedur.\n\nSegera menuju titik kumpul (muster point) terdekat mengikuti jalur evakuasi resmi, lalu lakukan absensi kepada koordinator HSE agar seluruh personel terdata lengkap.",
                'quiz_questions' => [
                    [
                        'question' => 'Ke mana karyawan harus menuju saat alarm evakuasi berbunyi?',
                        'options' => [
                            'Langsung pulang ke rumah masing-masing',
                            'Menuju titik kumpul (muster point) terdekat mengikuti jalur evakuasi',
                            'Tetap berada di dekat alat berat yang menyala',
                        ],
                        'answer' => 1,
                    ],
                ],
            ],
            [
                'division' => 'Produksi',
                'order_number' => 3,
                'title' => 'SOP Pengoperasian Alat Berat & P2H Harian',
                'duration' => '20 Menit',
                'summary' => 'Pemeriksaan Perawatan Harian (P2H) sebelum operasi, blind spot unit, dan aturan jarak aman hauling.',
                'content' => "Operator alat berat dan driver dump truck wajib melaksanakan Pemeriksaan Perawatan Harian (P2H) sebelum menghidupkan unit. Pemeriksaan mencakup sistem rem, kemudi, lampu kerja, klakson, oli mesin, hidraulik, dan tekanan ban.\n\nSaat melintas di jalur hauling, patuhi batas kecepatan site, gunakan radio komunikasi di kanal operasional, dan jaga jarak aman minimal 40 meter dari unit di depan.",
                'quiz_questions' => [
                    [
                        'question' => 'Apa kewajiban utama operator sebelum mengoperasikan alat berat?',
                        'options' => [
                            'Langsung menjalankan unit tanpa pemeriksaan',
                            'Melakukan Pemeriksaan Perawatan Harian (P2H) secara lengkap',
                            'Mematikan radio komunikasi selama shift',
                        ],
                        'answer' => 1,
                    ],
                    [
                        'question' => 'Berapa jarak aman minimal antar unit saat melintas di jalur hauling?',
                        'options' => [
                            '5 meter',
                            '10 meter',
                            '40 meter',
                        ],
                        'answer' => 2,
                    ],
                ],
            ],

            // Divisi Human Resource
            [
                'division' => 'Human Resource',
                'order_number' => 1,
                'title' => 'Induksi K3 & Keselamatan Lingkungan Kantor/Site',
                'duration' => '15 Menit',
                'summary' => 'Standar keselamatan kerja, jalur evakuasi, dan tata tertib kunjungan area tambang.',
                'content' => "Seluruh karyawan Human Resource wajib memahami prosedur keselamatan dasar kantor dan aturan APD wajib saat melakukan kunjungan ke area operasional tambang.",
                'quiz_questions' => [
                    [
                        'question' => 'Apa yang wajib dipakai staf kantor saat berkunjung ke area tambang?',
                        'options' => [
                            'APD lengkap sesuai standar HSE site',
                            'Pakaian kantor biasa tanpa helm dan rompi',
                            'Tidak ada aturan khusus',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],
            [
                'division' => 'Human Resource',
                'order_number' => 2,
                'title' => 'Administrasi Karyawan & Kepatuhan Ketenagakerjaan',
                'duration' => '20 Menit',
                'summary' => 'Tata kelola data karyawan, kerahasiaan dokumen personalia, dan prosedur onboarding divisi.',
                'content' => "Tim Human Resource bertanggung jawab menjaga keakuratan data karyawan, kerahasiaan dokumen personalia (KTP, NIK, kontrak kerja, dan hasil evaluasi), serta memastikan seluruh karyawan baru menyelesaikan tahapan onboarding dan pelatihan wajib.",
                'quiz_questions' => [
                    [
                        'question' => 'Bagaimana prinsip pengelolaan dokumen personalia karyawan?',
                        'options' => [
                            'Dijaga kerahasiaannya dan diverifikasi secara akurat',
                            'Dibagikan secara bebas ke grup umum',
                            'Disimpan tanpa pencatatan status',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],

            // Divisi lainnya (Maintenance, HSE, Engineering, Eksplorasi, Supply Chain, Finance)
            [
                'division' => 'Maintenance',
                'order_number' => 1,
                'title' => 'Prosedur LOTO (Lock Out Tag Out) & K3 Workshop',
                'duration' => '20 Menit',
                'summary' => 'Isolasi energi sebelum perbaikan unit alat berat dan keselamatan kerja di workshop.',
                'content' => "Setiap mekanik wajib memasang gembok dan label LOTO sebelum melakukan perbaikan mesin atau sistem hidraulik agar unit tidak menyala secara tidak sengaja.",
                'quiz_questions' => [
                    [
                        'question' => 'Apa fungsi utama pemasangan LOTO sebelum perbaikan unit?',
                        'options' => [
                            'Mencegah unit menyala secara tidak sengaja saat sedang diperbaiki',
                            'Sebagai hiasan alat berat',
                            'Mempercepat proses bongkar pasang tanpa isolasi',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],
            [
                'division' => 'HSE',
                'order_number' => 1,
                'title' => 'Identifikasi Bahaya (IBPR) & Inspeksi K3 Tambang',
                'duration' => '20 Menit',
                'summary' => 'Metode penilaian risiko lapangan, pelaporan near-miss, dan audit kepatuhan APD.',
                'content' => "Safety Officer wajib melakukan inspeksi rutin area kerja, mencatat laporan near-miss, dan memastikan seluruh pekerjaan berisiko tinggi memiliki izin kerja (Permit to Work).",
                'quiz_questions' => [
                    [
                        'question' => 'Dokumen apa yang wajib ada sebelum pekerjaan berisiko tinggi dimulai?',
                        'options' => [
                            'Izin kerja (Permit to Work) dan penilaian risiko',
                            'Cukup persetujuan lisan tanpa catatan',
                            'Tidak perlu dokumen apa pun',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],
            [
                'division' => 'Engineering',
                'order_number' => 1,
                'title' => 'Keselamatan Kerja Kelistrikan & Survei Lapangan',
                'duration' => '20 Menit',
                'summary' => 'Prosedur kerja aman pada panel listrik, genset, dan pengukuran area tambang.',
                'content' => "Teknisi dan surveyor wajib memastikan area pengukuran aman dari lalu lintas alat berat serta memutus sumber arus sebelum menangani panel listrik.",
                'quiz_questions' => [
                    [
                        'question' => 'Apa langkah wajib sebelum melakukan perbaikan panel listrik?',
                        'options' => [
                            'Memutus sumber arus dan memastikan tidak ada tegangan',
                            'Langsung menyentuh kabel dengan tangan kosong',
                            'Menyalakan seluruh beban genset',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],
            [
                'division' => 'Eksplorasi',
                'order_number' => 1,
                'title' => 'Keselamatan Pemetaan Geologi & Area Pengeboran',
                'duration' => '20 Menit',
                'summary' => 'Prosedur kerja aman di lereng tambang dan sekitar rig eksplorasi.',
                'content' => "Geologist wajib melapor ke pengawas area sebelum memasuki pit atau lokasi pengeboran serta menjaga jarak aman dari tepi lereng aktif.",
                'quiz_questions' => [
                    [
                        'question' => 'Apa yang wajib dilakukan sebelum memasuki area pit atau pengeboran?',
                        'options' => [
                            'Melapor kepada pengawas area dan mengenakan APD lengkap',
                            'Masuk tanpa pemberitahuan',
                            'Melepas helm saat survei',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],
            [
                'division' => 'Supply Chain',
                'order_number' => 1,
                'title' => 'Keselamatan Gudang & Manajemen Material Tambang',
                'duration' => '15 Menit',
                'summary' => 'Penyimpanan suku cadang, bahan berbahaya (B3), dan pencatatan logistik.',
                'content' => "Staf logistik wajib menata material sesuai zona penyimpanan, melabeli bahan B3 dengan MSDS, dan mencatat setiap keluar masuk barang secara akurat.",
                'quiz_questions' => [
                    [
                        'question' => 'Dokumen apa yang wajib menyertai penyimpanan bahan berbahaya (B3)?',
                        'options' => [
                            'MSDS (Material Safety Data Sheet) dan label bahaya',
                            'Tidak perlu label apa pun',
                            'Cukup nota belanja biasa',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],
            [
                'division' => 'Finance',
                'order_number' => 1,
                'title' => 'Tata Kelola Keuangan & Kepatuhan Internal Perusahaan',
                'duration' => '15 Menit',
                'summary' => 'Verifikasi bukti transaksi, pengendalian internal, dan kerahasiaan data keuangan.',
                'content' => "Staf Finance wajib memverifikasi kelengkapan dokumen pendukung pada setiap transaksi dan menjaga kerahasiaan laporan keuangan perusahaan.",
                'quiz_questions' => [
                    [
                        'question' => 'Apa yang wajib dilakukan sebelum menyetujui pencatatan transaksi?',
                        'options' => [
                            'Memverifikasi kelengkapan dokumen dan bukti transaksi',
                            'Mencatat tanpa bukti pendukung',
                            'Mengabaikan prosedur persetujuan',
                        ],
                        'answer' => 0,
                    ],
                ],
            ],
        ];

        foreach ($modules as $mod) {
            TrainingModule::updateOrCreate(
                [
                    'division' => $mod['division'],
                    'order_number' => $mod['order_number'],
                ],
                $mod
            );
        }
    }
}
