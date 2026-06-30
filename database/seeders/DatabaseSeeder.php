<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignRequest;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi database dengan data awal
     */
    public function run(): void
    {
        // =============================================
        // 1. Buat akun Admin
        // =============================================
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@donasikita.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
            'phone'    => '081234567890',
        ]);

        // =============================================
        // 2. Buat beberapa akun User
        // =============================================
        $users = [];
        $userData = [
            ['name' => 'Budi Santoso',   'email' => 'budi@example.com'],
            ['name' => 'Siti Rahayu',    'email' => 'siti@example.com'],
            ['name' => 'Ahmad Fauzi',    'email' => 'ahmad@example.com'],
            ['name' => 'Dewi Lestari',   'email' => 'dewi@example.com'],
            ['name' => 'Rizky Pratama',  'email' => 'rizky@example.com'],
        ];

        foreach ($userData as $data) {
            $users[] = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password123'),
                'role'     => 'user',
                'phone'    => '08' . rand(10000000, 99999999),
            ]);
        }

        // =============================================
        // 3. Buat Campaign Aktif
        // =============================================
        $campaignsData = [
            [
                'title'       => 'Bantu Renovasi Sekolah Terpencil di Kalimantan',
                'description' => 'Sekolah SDN 05 Pedalaman di Kalimantan Tengah membutuhkan renovasi mendesak. Atap bocor, lantai rusak, dan dinding retak membahayakan keselamatan 120 siswa. Dengan bantuan Anda, kita bisa memberikan lingkungan belajar yang layak bagi generasi penerus bangsa.',
                'category'    => 'pendidikan',
                'target'      => 75000000,
                'collected'   => 45000000,
                'days'        => 60,
            ],
            [
                'title'       => 'Operasi Jantung untuk Anak Yatim 7 Tahun',
                'description' => 'Dito, 7 tahun, yatim piatu dari Surabaya membutuhkan operasi jantung koroner yang mendesak. Tanpa operasi, dokter memprediksi hidupnya hanya tersisa beberapa bulan. Orang tua angkatnya tidak mampu menanggung biaya. Mari ulurkan tangan kita.',
                'category'    => 'kesehatan',
                'target'      => 120000000,
                'collected'   => 67000000,
                'days'        => 30,
            ],
            [
                'title'       => 'Bantu Korban Banjir Bandang Sulawesi Selatan',
                'description' => 'Banjir bandang melanda Kabupaten Luwu Utara, menghancurkan ratusan rumah dan memaksa ribuan warga mengungsi. Saat ini mereka sangat membutuhkan makanan, air bersih, selimut, dan kebutuhan pokok lainnya. Setiap rupiah bantuan Anda sangat berarti.',
                'category'    => 'bencana',
                'target'      => 200000000,
                'collected'   => 134000000,
                'days'        => 14,
            ],
            [
                'title'       => 'Beasiswa Kuliah untuk 10 Siswa Berprestasi Tidak Mampu',
                'description' => 'Program beasiswa ini akan membiayai 10 siswa SMA lulusan terbaik dari keluarga tidak mampu untuk berkuliah di universitas negeri. Biaya mencakup SPP, biaya hidup, dan perlengkapan kuliah selama 4 tahun.',
                'category'    => 'pendidikan',
                'target'      => 150000000,
                'collected'   => 89000000,
                'days'        => 90,
            ],
            [
                'title'       => 'Pengadaan Air Bersih Desa Terpencil Nusa Tenggara',
                'description' => 'Warga Desa Fatuleu di NTT harus berjalan kaki 5 km untuk mendapatkan air bersih setiap harinya. Dana ini akan digunakan untuk membangun sumur bor dan sistem distribusi air bersih yang akan melayani 300 kepala keluarga.',
                'category'    => 'sosial',
                'target'      => 85000000,
                'collected'   => 23000000,
                'days'        => 45,
            ],
            [
                'title'       => 'Hijaukan Kembali Hutan Gundul Lereng Merapi',
                'description' => 'Lereng Gunung Merapi yang gundul akibat penebangan liar mengancam ekosistem dan meningkatkan risiko longsor. Program penanaman 10.000 bibit pohon ini membutuhkan dukungan Anda untuk mengembalikan fungsi hutan sebagai penyangga kehidupan.',
                'category'    => 'lingkungan',
                'target'      => 50000000,
                'collected'   => 31000000,
                'days'        => 75,
            ],
        ];

        $campaigns = [];
        foreach ($campaignsData as $data) {
            $campaigns[] = Campaign::create([
                'user_id'          => $admin->id,
                'title'            => $data['title'],
                'description'      => $data['description'],
                'category'         => $data['category'],
                'target_amount'    => $data['target'],
                'collected_amount' => $data['collected'],
                'start_date'       => now()->subDays(30),
                'end_date'         => now()->addDays($data['days']),
                'status'           => 'active',
                'is_featured'      => in_array($data['category'], ['pendidikan', 'kesehatan']),
            ]);
        }

        // =============================================
        // 4. Buat Donasi Contoh
        // =============================================
        $donationStatuses = ['verified', 'verified', 'verified', 'pending', 'rejected'];

        foreach ($campaigns as $campaign) {
            foreach ($users as $user) {
                if (rand(0, 1)) {
                    $status = $donationStatuses[array_rand($donationStatuses)];
                    Donation::create([
                        'user_id'        => $user->id,
                        'campaign_id'    => $campaign->id,
                        'amount'         => rand(1, 10) * 50000,
                        'payment_method' => ['transfer_bri', 'transfer_bca', 'gopay'][rand(0, 2)],
                        'status'         => $status,
                        'message'        => 'Semangat! Semoga bermanfaat.',
                        'payment_proof'  => null,
                        'created_at'     => now()->subDays(rand(1, 30)),
                    ]);
                }
            }
        }

        // =============================================
        // 5. Buat Request Campaign Contoh
        // =============================================
        CampaignRequest::create([
            'user_id'       => $users[0]->id,
            'title'         => 'Bantu Panti Asuhan Al-Ikhlas Membangun Asrama Baru',
            'description'   => 'Panti asuhan Al-Ikhlas saat ini menampung 45 anak yatim piatu. Bangunan asrama yang ada sudah berusia 30 tahun dan tidak lagi layak huni. Kami membutuhkan dana untuk membangun asrama baru yang lebih baik dan aman.',
            'category'      => 'sosial',
            'target_amount' => 300000000,
            'start_date'    => now()->addDays(7),
            'end_date'      => now()->addDays(97),
            'reason'        => 'Anak-anak panti sangat membutuhkan tempat tinggal yang layak. Bangunan saat ini sudah sangat tua dan berbahaya.',
            'status'        => 'pending',
        ]);

        CampaignRequest::create([
            'user_id'       => $users[1]->id,
            'title'         => 'Pengadaan Komputer untuk Perpustakaan Desa',
            'description'   => 'Perpustakaan desa kami belum memiliki fasilitas komputer sama sekali. Anak-anak desa kesulitan belajar teknologi. Dana akan digunakan untuk membeli 10 unit komputer beserta instalasi internetnya.',
            'category'      => 'pendidikan',
            'target_amount' => 50000000,
            'start_date'    => now()->addDays(3),
            'end_date'      => now()->addDays(63),
            'reason'        => 'Generasi muda desa berhak mendapatkan akses teknologi yang sama dengan anak-anak kota.',
            'status'        => 'pending',
        ]);

        $this->command->info('✅ Database berhasil diisi dengan data awal!');
        $this->command->info('📧 Admin: admin@donasikita.com | Password: password123');
        $this->command->info('📧 User: budi@example.com | Password: password123');
    }
}