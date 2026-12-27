<?php
namespace Database\Seeders;
use App\Models\{User, Poli, JadwalPeriksa, DaftarPoli, Periksa, DetailPeriksa, Obat};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $akun = fn ($role, $nama, $lain = []) => User::create(['nama' => $nama, 'email' => "$role@poli.test", 'password' => 'password123', 'role' => $role] + $lain);
        $akun('admin', 'Admin');
        $dokter = $akun('dokter', 'dr. Budi', ['id_poli' => $poli->id, 'no_hp' => '081200000001']);
        $pasien = $akun('pasien', 'Siti', ['no_rm' => '202612-001', 'no_ktp' => '3170000000000001']);
        $jadwal = JadwalPeriksa::create(['id_dokter' => $dokter->id, 'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '11:00']);
        $obat = Obat::create(['nama_obat' => 'Paracetamol', 'kemasan' => 'Strip', 'harga' => 5000, 'stok' => 100]);
        $daftar = DaftarPoli::create(['id_pasien' => $pasien->id, 'id_jadwal' => $jadwal->id, 'keluhan' => 'Demam', 'no_antrian' => 1]);
        $periksa = Periksa::create(['id_daftar_poli' => $daftar->id, 'tgl_periksa' => now(), 'catatan' => 'Istirahat cukup', 'biaya_periksa' => 155000]);
        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat->id]);
    }
}
