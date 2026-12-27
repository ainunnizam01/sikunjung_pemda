<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\Kegiatan;
use App\Models\Kunjungan;
use App\Models\Pemohon;
use App\Models\SettingKunjungan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $userKaryawan = User::updateOrCreate(
            ['email' => 'karyawan@pemda.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
            ]
        );

        $karyawan = Karyawan::updateOrCreate(
            ['user_id' => $userKaryawan->id],
            [
                'nip' => '198501012010011001',
                'jabatan' => 'Kepala Bidang Layanan',
                'bidang' => 'Pelayanan Publik',
                'no_hp' => '081234567890',
            ]
        );

        SettingKunjungan::firstOrCreate(
            ['karyawan_id' => $karyawan->id, 'hari' => 'Senin'],
            [
                'jam_mulai' => '08:00',
                'jam_selesai' => '12:00',
                'kuota' => 5,
                'is_aktif' => true,
            ]
        );

        $userPemohon = User::updateOrCreate(
            ['email' => 'pemohon@pemda.test'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'role' => 'pemohon',
            ]
        );

        $pemohon = Pemohon::updateOrCreate(
            ['user_id' => $userPemohon->id],
            [
                'instansi' => 'Universitas Nurul Jadid',
                'no_hp' => '082345678901',
                'alamat' => 'Probolinggo, Jawa Timur',
            ]
        );

        Kunjungan::firstOrCreate(
            [
                'pemohon_id' => $pemohon->id,
                'karyawan_id' => $karyawan->id,
                'tanggal_kunjungan' => now()->addDays(2)->toDateString(),
            ],
            [
                'jam_kunjungan' => '09:00',
                'keperluan' => 'Koordinasi Kerja Praktik Mahasiswa',
                'catatan' => 'Membawa surat pengantar resmi',
                'status' => 'menunggu',
            ]
        );

        Kegiatan::firstOrCreate(
            ['karyawan_id' => $karyawan->id, 'judul' => 'Rapat Evaluasi Pelayanan'],
            [
                'tanggal' => now()->addDays(3)->toDateString(),
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'lokasi' => 'Ruang Rapat Utama',
                'deskripsi' => 'Evaluasi bulanan layanan kunjungan instansi.',
            ]
        );
    }
}