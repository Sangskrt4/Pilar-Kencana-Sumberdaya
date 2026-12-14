<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TrainingModule;

class TrainingModuleSeeder extends Seeder
{
    public function run()
    {
        $modules = [
            [
                'division' => null,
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
                'division' => null,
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
            [
                'division' => 'Human Resource',
                'order_number' => 3,
                'title' => 'Administrasi Karyawan & Kepatuhan Ketenagakerjaan',
                'duration' => '20 Menit',
                'summary' => 'Tata kelola data karyawan, kerahasiaan dokumen personalia, dan prosedur onboarding divisi.',
                'content' => "Tim Human Resource bertanggung jawab menjaga keakuratan data karyawan, kerahasiaan dokumen personalia (KTP, NIK, kontrak kerja, dan hasil evaluasi), serta memastikan seluruh karyawan baru menyelesaikan tahapan onboarding dan pelatihan wajib.\n\nSetiap perubahan status kandidat di portal HRD harus melalui verifikasi dokumen dan persetujuan resmi.",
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
