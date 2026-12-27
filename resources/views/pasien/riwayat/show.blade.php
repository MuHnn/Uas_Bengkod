@extends('layouts.app')
@section('content')
<h1>Detail Pemeriksaan</h1>
<p>{{ $daftar->jadwal->dokter->poli->nama_poli }} - {{ $daftar->jadwal->dokter->nama }}</p>

<h3>Catatan Dokter</h3>
<p>{{ $daftar->periksa->catatan }}</p>

<h3>Daftar Obat</h3>
<ul>
    @forelse ($daftar->periksa->detail as $d)
        <li>{{ $d->obat->nama_obat }} ({{ $d->obat->kemasan }})</li>
    @empty
        <li>Tidak ada obat.</li>
    @endforelse
</ul>

<h3>Total Biaya: Rp {{ number_format($daftar->periksa->biaya_periksa, 0, ',', '.') }}</h3>
<a href="{{ route('riwayat.index') }}">Kembali</a>
@endsection
