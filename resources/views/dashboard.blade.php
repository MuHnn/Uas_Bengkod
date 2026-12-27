@extends('layouts.app')
@section('content')
<h1>Dashboard {{ ucfirst(auth()->user()->role) }}</h1>
<p>Selamat datang, {{ auth()->user()->nama }}.</p>

@if (auth()->user()->role === 'admin')
    <a class="btn" href="{{ route('admin', 'dokter') }}">Data Dokter</a>
    <a class="btn" href="{{ route('admin', 'pasien') }}">Data Pasien</a>
    <a class="btn" href="{{ route('admin', 'obat') }}">Data Obat</a>
@elseif (auth()->user()->role === 'pasien')
    <a class="btn" href="{{ route('riwayat.index') }}">Riwayat Pendaftaran</a>
@else
    <p>Gunakan menu Profile untuk mengganti password.</p>
@endif
@endsection