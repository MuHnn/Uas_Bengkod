<?php

namespace App\Http\Controllers;

use App\Exports\TabelExport;
use App\Models\{User, Obat};
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function __invoke(string $jenis, string $format)
    {
        [$kolom, $baris] = match ($jenis) {
            'dokter' => [
                ['Nama', 'Email', 'No KTP', 'No HP', 'Alamat', 'Poli'],
                User::with('poli')->where('role', 'dokter')->get()->map(fn ($u) =>
                    [$u->nama, $u->email, $u->no_ktp, $u->no_hp, $u->alamat, $u->poli?->nama_poli])->all(),
            ],
            'pasien' => [
                ['No RM', 'Nama', 'Email', 'No KTP', 'No HP', 'Alamat'],
                User::where('role', 'pasien')->get()->map(fn ($u) =>
                    [$u->no_rm, $u->nama, $u->email, $u->no_ktp, $u->no_hp, $u->alamat])->all(),
            ],
            'obat' => [
                ['Nama Obat', 'Kemasan', 'Harga', 'Stok'],
                Obat::orderBy('nama_obat')->get()->map(fn ($o) =>
                    [$o->nama_obat, $o->kemasan, (int) $o->harga, (int) $o->stok])->all(),
            ],
        };

        if ($format === 'excel') {
            return Excel::download(new TabelExport($kolom, $baris), "data-$jenis.xlsx");
        }

        return Pdf::loadView('exports.tabel', compact('jenis', 'kolom', 'baris'))
            ->setPaper('a4', 'landscape')
            ->download("data-$jenis.pdf");
    }
}
