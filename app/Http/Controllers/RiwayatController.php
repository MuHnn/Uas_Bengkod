<?php

namespace App\Http\Controllers;

use App\Models\DaftarPoli;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::with('jadwal.dokter.poli', 'periksa')
            ->where('id_pasien', auth()->id())
            ->latest()
            ->get();

        return view('pasien.riwayat.index', compact('riwayat'));
    }

    public function show(DaftarPoli $daftar)
    {
        // Pasien tidak boleh membuka data pasien lain lewat URL
        abort_unless($daftar->id_pasien == auth()->id(), 403);
        abort_unless($daftar->periksa, 404);

        $daftar->load('jadwal.dokter.poli', 'periksa.detail.obat');

        return view('pasien.riwayat.show', compact('daftar'));
    }
}
