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
            'name'              => 'Admin Desa Benayah',
            'email'             => 'admin@sidbenayah.desa.id',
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
                'alamat'          => 'Jl. Benayah Indah No. 5',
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
            'name'              => 'Budi Santoso',
            'email'             => 'warga@sidbenayah.desa.id',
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
                'konten'       => 'Desa Benayah mengadakan musyawarah desa yang membahas rencana penggunaan dana desa tahun 2025. Musyawarah dihadiri oleh seluruh perangkat desa, BPD, tokoh masyarakat, dan perwakilan warga dari setiap dusun. Dalam musyawarah tersebut, disepakati beberapa program prioritas antara lain pembangunan jalan rabat beton di Dusun II, pembangunan posyandu baru, dan pengadaan alat pertanian untuk kelompok tani desa.',
                'published_at' => now()->subDays(2),
            ],
            [
                'judul'        => 'Pengumuman: Pemutakhiran Data Kependudukan 2025',
                'konten'       => 'Pemerintah Desa Benayah memberitahukan kepada seluruh warga bahwa akan diadakan kegiatan pemutakhiran data kependudukan. Seluruh warga dimohon untuk hadir dan membawa dokumen kependudukan seperti KTP, KK, dan akta kelahiran. Kegiatan akan dilaksanakan di Balai Desa Benayah mulai tanggal 1 hingga 15 Juli 2025.',
                'published_at' => now()->subDays(5),
            ],
            [
                'judul'        => 'Desa Benayah Raih Predikat Desa Terbaik di Kabupaten Siak',
                'konten'       => 'Pemerintah Kabupaten Siak memberikan penghargaan kepada Desa Benayah atas prestasi yang dicapai dalam berbagai bidang pembangunan dan pelayanan masyarakat. Penghargaan ini diraih berkat kerja keras seluruh aparatur desa dan partisipasi aktif masyarakat dalam setiap program pembangunan desa.',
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

        echo "\n✅  Seeder selesai! Akun demo:\n";
        echo "   Admin  : admin@sidbenayah.desa.id / password\n";
        echo "   Warga  : warga@sidbenayah.desa.id / password\n\n";
    }
}
