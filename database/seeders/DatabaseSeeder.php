<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\KartuKeluarga;
use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin User ────────────────────────────────────────────
        $admin = User::create([
            'name'              => 'Admin Desa Dosan',
            'email'             => 'admin@dosan.desa.id',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        // ─── Sample KK & Warga ────────────────────────────────────
        $kkData = [
            [
                'no_kk'           => '1404060101234567',
                'kepala_keluarga' => 'Budi Santoso',
                'alamat'          => 'Jl. Siak No. 12',
                'rt'              => '001',
                'rw'              => '001',
                'dusun'           => 'Dusun I Seberang',
            ],
            [
                'no_kk'           => '1404060201234567',
                'kepala_keluarga' => 'Ahmad Fauzi',
                'alamat'          => 'Jl. Dosan Indah No. 5',
                'rt'              => '002',
                'rw'              => '001',
                'dusun'           => 'Dusun II Tengah',
            ],
            [
                'no_kk'           => '1404060301234567',
                'kepala_keluarga' => 'Siti Rahayu',
                'alamat'          => 'Jl. Pusako Jaya No. 8',
                'rt'              => '001',
                'rw'              => '002',
                'dusun'           => 'Dusun III Hilir',
            ],
        ];

        $wargaData = [
            // KK 1
            [
                'nik'               => '1404060101900001',
                'nama_lengkap'      => 'Budi Santoso',
                'tempat_lahir'      => 'Siak',
                'tanggal_lahir'     => '1990-05-15',
                'jenis_kelamin'     => 'Laki-laki',
                'agama'             => 'Islam',
                'pendidikan'        => 'SMA/Sederajat',
                'pekerjaan'         => 'Petani',
                'status_perkawinan' => 'Kawin',
            ],
            [
                'nik'               => '1404060101950002',
                'nama_lengkap'      => 'Dewi Santoso',
                'tempat_lahir'      => 'Pekanbaru',
                'tanggal_lahir'     => '1995-08-20',
                'jenis_kelamin'     => 'Perempuan',
                'agama'             => 'Islam',
                'pendidikan'        => 'SMA/Sederajat',
                'pekerjaan'         => 'Ibu Rumah Tangga',
                'status_perkawinan' => 'Kawin',
            ],
            // KK 2
            [
                'nik'               => '1404060201880003',
                'nama_lengkap'      => 'Ahmad Fauzi',
                'tempat_lahir'      => 'Siak',
                'tanggal_lahir'     => '1988-03-10',
                'jenis_kelamin'     => 'Laki-laki',
                'agama'             => 'Islam',
                'pendidikan'        => 'Sarjana',
                'pekerjaan'         => 'PNS',
                'status_perkawinan' => 'Kawin',
            ],
            // KK 3
            [
                'nik'               => '1404060301750004',
                'nama_lengkap'      => 'Siti Rahayu',
                'tempat_lahir'      => 'Kampar',
                'tanggal_lahir'     => '1975-12-25',
                'jenis_kelamin'     => 'Perempuan',
                'agama'             => 'Islam',
                'pendidikan'        => 'SD/Sederajat',
                'pekerjaan'         => 'Pedagang',
                'status_perkawinan' => 'Cerai Mati',
            ],
        ];

        $kks = [];
        foreach ($kkData as $data) {
            $kks[] = KartuKeluarga::create($data);
        }

        $kkMap = [0, 0, 1, 2]; // which KK index each warga belongs to
        $wargas = [];
        foreach ($wargaData as $i => $data) {
            $data['kartu_keluarga_id'] = $kks[$kkMap[$i]]->id;
            $wargas[] = Warga::create($data);
        }

        // ─── Warga User Account ───────────────────────────────────
        $wargaUser = User::create([
            'name'              => 'Warga Desa Dosan',
            'email'             => 'warga@dosan.desa.id',
            'password'          => Hash::make('password'),
            'role'              => 'warga',
            'email_verified_at' => now(),
        ]);
        // Link the warga account to data
        $wargas[0]->update(['user_id' => $wargaUser->id]);

        // ─── Sample Berita ────────────────────────────────────────
        $beritaData = [
            [
                'judul'        => 'Musyawarah Desa Bahas Penggunaan Dana Desa 2025',
                'konten'       => 'Desa Dosan mengadakan musyawarah desa yang membahas rencana penggunaan dana desa tahun 2025. Musyawarah dihadiri oleh seluruh perangkat desa, BPD, tokoh masyarakat, dan perwakilan warga dari setiap dusun. Dalam musyawarah tersebut, disepakati beberapa program prioritas antara lain pembangunan jalan rabat beton di Dusun II, pembangunan posyandu baru, dan pengadaan alat pertanian untuk kelompok tani desa.',
                'published_at' => now()->subDays(2),
            ],
            [
                'judul'        => 'Pengumuman: Pemutakhiran Data Kependudukan 2025',
                'konten'       => 'Pemerintah Desa Dosan memberitahukan kepada seluruh warga bahwa akan diadakan kegiatan pemutakhiran data kependudukan. Seluruh warga dimohon untuk hadir dan membawa dokumen kependudukan seperti KTP, KK, dan akta kelahiran. Kegiatan akan dilaksanakan di Balai Desa Dosan mulai tanggal 1 hingga 15 Juli 2025.',
                'published_at' => now()->subDays(5),
            ],
            [
                'judul'        => 'Desa Dosan Raih Predikat Desa Terbaik di Kabupaten Siak',
                'konten'       => 'Pemerintah Kabupaten Siak memberikan penghargaan kepada Desa Dosan atas prestasi yang dicapai dalam berbagai bidang pembangunan dan pelayanan masyarakat. Penghargaan ini diraih berkat kerja keras seluruh aparatur desa dan partisipasi aktif masyarakat dalam setiap program pembangunan desa.',
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($beritaData as $data) {
            Berita::create(array_merge($data, ['user_id' => $admin->id]));
        }

        // ─── Sample Pengajuan Surat ────────────────────────────────
        PengajuanSurat::create([
            'warga_id'    => $wargas[0]->id,
            'jenis_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'keperluan'   => 'Untuk keperluan beasiswa pendidikan anak pertama yang sedang menempuh pendidikan di SMA Negeri Pusako.',
            'status'      => 'Menunggu',
        ]);

        PengajuanSurat::create([
            'warga_id'         => $wargas[0]->id,
            'jenis_surat'      => 'Surat Keterangan Domisili',
            'keperluan'        => 'Untuk keperluan pembuatan rekening bank.',
            'status'           => 'Selesai',
            'keterangan_admin' => 'Surat telah ditandatangani. Silakan ambil di kantor desa.',
        ]);

        // ─── Desa Settings Seeder ─────────────────────────────────
        \App\Models\DesaSetting::setMany([
            'nama_desa'       => 'Desa Dosan',
            'kecamatan'       => 'Pusako',
            'kabupaten'       => 'Siak',
            'provinsi'        => 'Riau',
            'kode_desa'       => '14.08.14.2003',
            'luas_wilayah'    => '±11.250 Ha',
            'jumlah_dusun'    => '3 Dusun',
            'jumlah_penduduk' => '635 Orang (168 KK)',
            'telepon'         => '(0761) 123-456',
            'email'           => 'desadosan@siak.go.id',
            'alamat_kantor'   => 'Jl. Utama Desa Dosan, Kec. Pusako, Kab. Siak, Riau',
            'sejarah'         => "Desa Dosan tidak diketahui pasti kapan berdirinya, namun diperkirakan sudah ada sejak masa Kerajaan Siak Sri Indrapura atau kolonial Belanda, bermula dari perantau suku Mandau yang berladang di tepian sungai dan menamainya Sungai Dusun.\n\nNama desa kemudian berubah menjadi Tanjung Medan setelah kedatangan perantau Kampar pimpinan Buyung Hitam, lalu ditetapkan menjadi Desa Dosan saat terbentuknya Kabupaten Siak untuk melestarikan nama sungai bersejarah (Sei Dosan).\n\nSecara administratif, desa ini berada di Kecamatan Pusako, Kabupaten Siak, dengan luas sekitar 11.250 Ha dan penduduk sekitar 635 orang (168 KK) yang mayoritas beretnis Melayu, baik penduduk asli maupun perantau dari suku Mandau dan Kampar, yang masih menjalankan adat istiadat Melayu terutama dalam prosesi pernikahan.\n\nKearifan lokal masyarakat Dosan juga tercermin dalam pengelolaan hutan dan alam, seperti larangan menebang pohon yang sudah dililit akar, ritual 'menyemah' sebelum membuka lahan, serta keberadaan 'Hutan Tali Tanjung' yang dianggap sakral sebagai pelindung dari angin. Saat ini terdapat hutan lindung seluas 400 ha di sekitar Danau Naga Sakti yang dikelola berdasarkan Peraturan Desa No.VI/Perdes/VII/2011, lengkap dengan legenda asal-usul danau berupa kisah seekor ular jelmaan manusia.",
            'visi'            => '"Terwujudnya Desa Dosan yang Maju, Mandiri, Sejahtera, dan Berkeadilan Berlandaskan Nilai-Nilai Agama dan Budaya Melayu serta Pelestarian Lingkungan Hidup"',
            'misi'            => [
                'Meningkatkan kualitas pelayanan pemerintahan yang bersih, transparan, dan akuntabel.',
                'Meningkatkan perekonomian masyarakat melalui pengembangan potensi desa dan kelestarian alam.',
                'Membangun dan meningkatkan infrastruktur desa yang merata dan berkualitas.',
                'Meningkatkan kualitas sumber daya manusia melalui pendidikan dan kesehatan.',
                'Melestarikan nilai-nilai adat istiadat, budaya Melayu, serta kearifan lokal pengelolaan hutan dan Danau Naga Sakti.',
            ]
        ]);

        // ─── Struktur Organisasi Seeder ─────────────────────────────
        $struktur = [
            ['nama' => 'ZAMRI, S. Ag', 'jabatan' => 'Penghulu (Kepala Desa)', 'urutan' => 1],
            ['nama' => 'SYUFNO SUSILO. M', 'jabatan' => 'Kerani (Sekretaris Desa)', 'urutan' => 2],
            ['nama' => 'YUSMIDAR', 'jabatan' => 'Juru Tulis I', 'urutan' => 3],
            ['nama' => 'JUFRIZAL', 'jabatan' => 'Juru Tulis II', 'urutan' => 4],
            ['nama' => 'M. ANIZAR', 'jabatan' => 'Juru Tulis III', 'urutan' => 5],
            ['nama' => 'NUR AFNI, S. I. P', 'jabatan' => 'Kaur Keuangan', 'urutan' => 6],
            ['nama' => 'IRWAN SALEH, NST', 'jabatan' => 'Kaur Perencanaan', 'urutan' => 7],
            ['nama' => 'FITRAH', 'jabatan' => 'Kepala Dusun 01', 'urutan' => 8],
            ['nama' => 'BURHAN', 'jabatan' => 'Ketua RK 01', 'urutan' => 9],
            ['nama' => 'AFRIZON AZUAR', 'jabatan' => 'Ketua RT 01', 'urutan' => 10],
            ['nama' => 'DAHARI SIREGAR', 'jabatan' => 'Ketua RT 02', 'urutan' => 11],
            ['nama' => 'SUBRANTAS S', 'jabatan' => 'Kepala Dusun 02', 'urutan' => 12],
            ['nama' => 'ASRIL', 'jabatan' => 'Ketua RK 02', 'urutan' => 13],
            ['nama' => 'HERMAWAN', 'jabatan' => 'Ketua RT 03', 'urutan' => 14],
            ['nama' => 'NASR HERU S', 'jabatan' => 'Ketua RT 04', 'urutan' => 15],
            ['nama' => 'SAMSUL BAHRI, S. Sos', 'jabatan' => 'Kepala Dusun 03', 'urutan' => 16],
            ['nama' => 'SAMSUL BAHRI K', 'jabatan' => 'Ketua RK 03', 'urutan' => 17],
            ['nama' => 'GUNANTA', 'jabatan' => 'Ketua RT 05', 'urutan' => 18],
            ['nama' => 'SADIKIN', 'jabatan' => 'Ketua RT 06', 'urutan' => 19],
        ];

        foreach ($struktur as $st) {
            \App\Models\StrukturOrganisasi::updateOrCreate(
                ['nama' => $st['nama'], 'jabatan' => $st['jabatan']],
                $st
            );
        }

        echo "\n✅  Seeder selesai! Akun demo:\n";
        echo "   Admin  : admin@dosan.desa.id / password\n";
        echo "   Warga  : warga@dosan.desa.id / password\n\n";
    }
}
