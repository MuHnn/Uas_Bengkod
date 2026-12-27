@extends('layouts.app')
@section('content')
<h1>Riwayat Pendaftaran Poli</h1>
<table class="table">
    <tr>
        <th>Poli</th><th>Dokter</th><th>Jadwal</th><th>Tgl Daftar</th>
        <th>Antrian</th><th>Status</th><th>Aksi</th>
    </tr>
    @forelse ($riwayat as $r)
    <tr>
        <td>{{ $r->jadwal->dokter->poli->nama_poli }}</td>
        <td>{{ $r->jadwal->dokter->nama }}</td>
        <td>{{ $r->jadwal->hari }}, {{ $r->jadwal->jam_mulai }} - {{ $r->jadwal->jam_selesai }}</td>
        <td>{{ $r->created_at->format('d-m-Y') }}</td>
        <td>{{ $r->no_antrian }}</td>
        <td>{{ $r->periksa ? 'Sudah diperiksa' : 'Belum diperiksa' }}</td>
        <td>
            @if ($r->periksa)
                <a href="{{ route('riwayat.show', $r) }}">Detail</a>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="7">Belum ada pendaftaran.</td></tr>
    @endforelse
</table>
@endsection
